<?php

namespace app\DynamicsAPIClient;

use DateTime;
use DateTimeZone;
use SilverStripe\Core\Environment;

class DynamicsAPIClient
{
    private string $baseUrl;
    private string $clientId;
    private string $clientSecret;
    private string $tenantId;
    private ?string $accessToken = null;
    private string $authUrl;
    

    /// api urls are set in .env file
    private array $apiUrls = [
        'dev' => 'https://rizup-dev.api.crm4.dynamics.com',
        'test' => 'https://rizup-test.api.crm4.dynamics.com',
        'prod' => 'https://rizup.api.crm4.dynamics.com'
    ];

    public function __construct(string $env = 'test')
    {
        $this->baseUrl = Environment::getEnv('D365_API_URL') ?: '';

        $this->clientId = Environment::getEnv('D365_CLIENT_ID') ?: '';
        $this->clientSecret = Environment::getEnv('D365_CLIENT_SECRET') ?: '';
        $this->tenantId = Environment::getEnv('D365_TENANT_ID') ?: '';

        // Validierung der Konfiguration
        if (empty($this->clientId)) {
            $this->LogErrors("Konfiguration 'D365_CLIENT_ID' nicht gefunden in .env");
            throw new \Exception("Konfiguration 'D365_CLIENT_ID' nicht gefunden in .env");
        }
        if (empty($this->clientSecret)) {
            $this->LogErrors("Konfiguration 'D365_CLIENT_SECRET' nicht gefunden in .env");
            throw new \Exception("Konfiguration 'D365_CLIENT_SECRET' nicht gefunden in .env");
        }
        if (empty($this->tenantId)) {
            $this->LogErrors("Konfiguration 'D365_TENANT_ID' nicht gefunden in .env");
            throw new \Exception("Konfiguration 'D365_TENANT_ID' nicht gefunden in .env");
        }

        $this->authUrl = "https://login.microsoftonline.com/{$this->tenantId}/oauth2/v2.0/token";
    }

    /**
     * OAuth2 Client Credentials Flow für die Authentifizierung
     */
    public function getAccessToken(): string
    {
        echo "🔐 Authentifizierung läuft...\n";

        $tokenData = [
            'grant_type' => 'client_credentials',
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'scope' => $this->baseUrl . '/.default'
        ];

        $ch = curl_init($this->authUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($tokenData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            $this->LogErrors("Authentifizierung fehlgeschlagen: $error");
            throw new Exception("❌ Authentifizierung fehlgeschlagen: $error");
        }
        
        curl_close($ch);

        if ($httpCode !== 200) {
            $this->LogErrors("Authentifizierung fehlgeschlagen. HTTP Code: $httpCode\nResponse: $response");
            throw new Exception("❌ Authentifizierung fehlgeschlagen. HTTP Code: $httpCode\nResponse: $response");
        }

        $tokenInfo = json_decode($response, true);
        if (!isset($tokenInfo['access_token'])) {
            $this->LogErrors("Kein Access Token in der Antwort gefunden");
            throw new Exception("❌ Kein Access Token in der Antwort gefunden");
        }

        $this->accessToken = $tokenInfo['access_token'];
        echo "✅ Authentifizierung erfolgreich\n";
        
        return $this->accessToken;
    }

    /**
     * Ruft Eventdaten von der Dynamics 365 API ab
     */
    public function getEvents(): array
    {
        if (empty($this->accessToken)) {
            $this->getAccessToken();
        }

        $endpoint = '/api/data/v9.2/msevtmgt_events';

        // Zeitzone definieren
        $tz = new DateTimeZone('Europe/Vienna');

        // Aktuelles Datum in der lokalen Zeitzone
        $todayLocal = new DateTime('now', $tz);
        $todayLocal->setTime(0, 0, 0); // Beginn des Tages (00:00)

        // ISO 8601-Format mit Offset, z. B. 2025-11-05T00:00:00+01:00
        $isoStart = $todayLocal->format('c');

        // Filter erweitern
        $filter_events = "(statecode eq 0 and msevtmgt_publishstatus eq 100000003) and (go_eventtypeid/go_eventtypeid ne null)";
        $filter_events .= " and (msevtmgt_eventstartdate ge '$isoStart')";
        
        /*$params = [
            '$select' => 'msevtmgt_eventid,msevtmgt_readableeventid,msevtmgt_name,msevtmgt_eventtype,msevtmgt_publishstatus,msevtmgt_eventstartdate,msevtmgt_eventenddate,go_websitetopics,msevtmgt_eventformat,msevtmgt_streamingenabled',
            '$expand' => 'go_eventtypeid($select=go_name),msevtmgt_building($select=msevtmgt_buildingid,msevtmgt_name,msevtmgt_addressline1,msevtmgt_addressline2,msevtmgt_postalcode,msevtmgt_city)',
            '$filter' => $filter_events
        ];*/

        $params = [
            '$select' => 'msevtmgt_eventid,msevtmgt_readableeventid,msevtmgt_name,msevtmgt_eventtype,msevtmgt_publishstatus,msevtmgt_eventstartdate,msevtmgt_eventenddate,go_websitetopics,msevtmgt_eventformat,msevtmgt_streamingenabled,_msevtmgt_marketingformid_value',
            '$expand' => 'go_eventtypeid($select=go_name),msevtmgt_building($select=go_countrycode,go_politcaldistrictcode,msevtmgt_addressline1,msevtmgt_addressline2,msevtmgt_buildingid,msevtmgt_city,msevtmgt_description,msevtmgt_email,msevtmgt_estimatedcapacity,msevtmgt_name,msevtmgt_postalcode,msevtmgt_telephone1,msevtmgt_website),go_contactpersonid($select=address1_telephone1,firstname,lastname,internalemailaddress,mobilephone,title)',
            '$filter' => '(statecode eq 0 and msevtmgt_publishstatus eq 100000003) and (go_eventtypeid/go_eventtypeid ne null)',
            '$orderby' => 'msevtmgt_eventstartdate desc'
        ];

        $url = $this->baseUrl . $endpoint . '?' . http_build_query($params);
        
        echo "📡 API-Aufruf läuft...\n";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->accessToken,
            'Accept: application/json',
            'Content-Type: application/json',
            'OData-MaxVersion: 4.0',
            'Prefer: odata.include-annotations="OData.Community.Display.V1.FormattedValue"'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            $this->LogErrors("API-Aufruf fehlgeschlagen: $error");
            throw new Exception("❌ API-Aufruf fehlgeschlagen: $error");
        }
        
        curl_close($ch);

        if ($httpCode !== 200) {
            $this->LogErrors("API-Aufruf fehlgeschlagen. HTTP Code: $httpCode Response: $response");
            throw new Exception("❌ API-Aufruf fehlgeschlagen. HTTP Code: $httpCode\nResponse: $response");
        }

        $data = json_decode($response, true);
        echo "✅ API-Aufruf erfolgreich\n";
        
        return $data;
    }

    /**
     * Analysiert die Event-Daten und erstellt Statistiken
     */
    public function analyzeEvents(array $events): array
    {
        $totalCount = count($events);
        
        $stats = [
            'total_events' => $totalCount,
            'events_with_end_date' => 0,
            'events_without_end_date' => 0,
            'event_types' => [],
            'cities' => [],
            'publish_status_counts' => [],
            'event_typecode_counts' => [],
            'upcoming_events' => 0,
            'past_events' => 0,
            'on_site' => 0,
            'is_online_only' => 0
        ];

        $currentDate = new DateTime();

        foreach ($events as $event) {
            // End-Datum Statistik
            if (!empty($event['msevtmgt_eventenddate'])) {
                $stats['events_with_end_date']++;
            } else {
                $stats['events_without_end_date']++;
            }

            // Event-Typ Statistik
            $eventTypeName = $event['go_eventtypeid']['go_name'] ?? 'UNKNOWN';
            if (!isset($stats['event_types'][$eventTypeName])) {
                $stats['event_types'][$eventTypeName] = 0;
            }
            $stats['event_types'][$eventTypeName]++;

            // Stadt Statistik
            $city = 'UNBEKANNT';
            if (!empty($event['msevtmgt_building'])) {
                $city = $event['msevtmgt_building']['msevtmgt_city'] ?? 'MISSING';
            }
            if (!isset($stats['cities'][$city])) {
                $stats['cities'][$city] = 0;
            }
            $stats['cities'][$city]++;

            // Publish Status
            $publishStatus = $event['msevtmgt_publishstatus'] ?? 0;
            if (!isset($stats['publish_status_counts'][$publishStatus])) {
                $stats['publish_status_counts'][$publishStatus] = 0;
            }
            $stats['publish_status_counts'][$publishStatus]++;

            // Eventtype Code
            $eventtypeCode = $event['msevtmgt_eventtype'] ?? 0;
            if (!isset($stats['event_typecode_counts'][$eventtypeCode])) {
                $stats['event_typecode_counts'][$eventtypeCode] = 0;
            }
            $stats['event_typecode_counts'][$eventtypeCode]++;

            // Zeitliche Einordnung
            if (!empty($event['msevtmgt_eventstartdate'])) {
                try {
                    $startDate = new DateTime(str_replace('Z', '', $event['msevtmgt_eventstartdate']));
                    if ($startDate > $currentDate) {
                        $stats['upcoming_events']++;
                    } else {
                        $stats['past_events']++;
                    }
                } catch (Exception $e) {
                    $this->LogErrors("Datum konnte nicht geparst werden: " . $e->getMessage());
                    // Datum konnte nicht geparst werden
                }
            }

            // On Site / "Am Standort"?
            if (isset($event['msevtmgt_eventformat']) && $event['msevtmgt_eventformat'] === 100000001) {
                $stats['on_site']++;
            }

            // Online Event?
            if (!empty($event['msevtmgt_streamingenabled']) && $event['msevtmgt_streamingenabled'] === true) {
                $stats['is_online_only']++;
            }
        }

        return $stats;
    }

    public function LogErrors(string $message): void
    {
        $logFile = '../import_events.log';
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $message . "\n", FILE_APPEND); 
    }
}

?>