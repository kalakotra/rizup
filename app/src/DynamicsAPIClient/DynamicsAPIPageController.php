<?php

namespace {

use app\DynamicsAPIClient\DynamicsAPIClient;

    class DynamicsAPIPageController extends PageController {

        private static $allowed_actions = [
            // Define allowed actions here
        ];

        public function init() {
            parent::init();
            // Custom initialization code here
            exit($this->main($argv = []));
        }

        public function main(array $argv): int
        {
            // Kommandozeilen-Argumente parsen
            $options = getopt('', ['save::', 'env:', 'json:']);
            
            $save = isset($options['save']) ? ($options['save'] ?: '_') : null;
            $env = $options['env'] ?? 'test';
            $jsonCount = isset($options['json']) ? (int)$options['json'] : 0;

            echo "🚀 Microsoft Dynamics 365 Event API Demo<br />";
            echo str_repeat('=', 50) . "<br />";

            try {
                // API-Client initialisieren
                $client = new DynamicsAPIClient($env);
                
                // Events abrufen
                $eventData = $client->getEvents();
                $events = $eventData['value'] ?? [];
                //echo '<pre>';
                //print_r($eventData);
                //echo '</pre>';

                // Statistiken erstellen
                $statistics = $client->analyzeEvents($events);
                
                // Ergebnisse ausgeben
                $this->printStatistics($statistics);
                $this->printFirstEvent($events, $jsonCount);
                echo "<br />💡 Insgesamt wurden " . count($events) . " Events abgerufen<br />";

                if ($save !== null) {
                    if ($save === '_') {
                        $dt = date('Ymd');
                        $fn = "D365_{$env}_{$dt}.json";
                    } else {
                        $fn = $save;
                    }
                    saveJson($events, $fn);
                }

                echo "✅ Demo erfolgreich abgeschlossen<br />";
                return 0;
                
            } catch (Exception $e) {
                echo "<br />❌ Fehler beim Ausführen des Demos: " . $e->getMessage() . "<br />";
                return 1;
            }
        }

        
        /**
         * Formatiert ISO-Datum für die Ausgabe
         */
        function formatDateTime(?string $dateStr): string
        {
            if (empty($dateStr)) {
                return 'Nicht gesetzt';
            }

            try {
                $dt = new DateTime(str_replace('Z', '', $dateStr));
                return $dt->format('d.m.Y H:i');
            } catch (Exception $e) {
                return $dateStr;
            }
        }

        /**
         * Gibt Statistiken formatiert aus
         */
        function printStatistics(array $stats): void
        {
            echo "<br />" . str_repeat('=', 60) . "<br />";
            echo "📊 STATISTIKEN<br />";
            echo str_repeat('=', 60) . "<br />";
            
            echo "Gesamtanzahl Events: {$stats['total_events']}<br />";
            echo "On-Site Events: {$stats['on_site']}<br />";
            echo "Online Events: {$stats['is_online_only']}<br />";
            
            echo "Events mit End-Datum: {$stats['events_with_end_date']}<br />";
            echo "Events ohne End-Datum: {$stats['events_without_end_date']}<br />";
            echo "Zukünftige Events: {$stats['upcoming_events']}<br />";
            echo "Vergangene Events: {$stats['past_events']}<br />";
            
            $onlinePerc = ceil($stats['is_online_only'] * 100 / $stats['total_events']);
            echo "<br /> Anteil ONLINE (streaming): {$onlinePerc}%<br />";
            
            echo "<br />🏙️ Events nach Städten:<br />";
            ksort($stats['cities']);
            foreach ($stats['cities'] as $city => $count) {
                echo "  • $city: $count<br />";
            }
            
            echo "<br />🏷️ Events nach Typen:<br />";
            ksort($stats['event_types']);
            foreach ($stats['event_types'] as $eventType => $count) {
                echo "  • $eventType: $count<br />";
            }

            echo "<br />🏷️ Events nach Typecodes:<br />";
            $evtCodes = [
                '100000002' => 'Veranstaltung',
                '100000004' => 'Seminar'
            ];
            ksort($stats['event_typecode_counts']);
            foreach ($stats['event_typecode_counts'] as $eventTypecode => $count) {
                $nm = $evtCodes[$eventTypecode] ?? 'Unknown';
                echo "  • $eventTypecode - $nm: $count<br />";
            }
        }

        /**
         * Gibt den ersten Event-Eintrag formatiert aus
         */
        function printFirstEvent(array $events, int $printJson = 0): void
        {
            if (empty($events)) {
                echo "<br />❌ Keine Events gefunden<br />";
                return;
            }

            if ($printJson > 0) {
                echo "<br />🔧 Vollständige JSON-Daten ($printJson Einträge):<br />";
                $preview = array_slice($events, 0, $printJson);
                echo json_encode($preview, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "<br />";
                return;
            }

            $firstEvent = $events[0];
            
            echo "<br />" . str_repeat('=', 60) . "<br />";
            echo "🎯 ERSTER EVENT-EINTRAG<br />";
            echo str_repeat('=', 60) . "<br />";
            
            echo "Event-ID: " . ($firstEvent['msevtmgt_eventid'] ?? 'N/A') . "<br />";
            echo "Lesbare Event-ID: " . ($firstEvent['msevtmgt_readableeventid'] ?? 'N/A') . "<br />";
            echo "Name: " . ($firstEvent['msevtmgt_name'] ?? 'N/A') . "<br />";
            echo "Event-Typ: " . ($firstEvent['msevtmgt_eventtype'] ?? 'N/A') . "<br />";
            echo "Publish-Status: " . ($firstEvent['msevtmgt_publishstatus'] ?? 'N/A') . "<br />";
            
            echo "Start-Datum: " . $this->formatDateTime($firstEvent['msevtmgt_eventstartdate'] ?? null) . "<br />";
            echo "End-Datum: " . $this->formatDateTime($firstEvent['msevtmgt_eventenddate'] ?? null) . "<br />";

            if (!empty($firstEvent['go_eventtypeid'])) {
                echo "<br />🏷️ Event-Typ Details:<br />";
                echo "  • Typ-ID: " . ($firstEvent['go_eventtypeid']['go_eventtypeid'] ?? 'N/A') . "<br />";
                echo "  • Typ-Name: " . ($firstEvent['go_eventtypeid']['go_name'] ?? 'N/A') . "<br />";
            }
            
            if (!empty($firstEvent['msevtmgt_building'])) {
                $building = $firstEvent['msevtmgt_building'];
                echo "<br />🏢 Veranstaltungsort:<br />";
                echo "  • Gebäude-ID: " . ($building['msevtmgt_buildingid'] ?? 'N/A') . "<br />";
                echo "  • Name: " . ($building['msevtmgt_name'] ?? 'N/A') . "<br />";
                echo "  • Adresse: " . ($building['msevtmgt_addressline1'] ?? 'N/A') . "<br />";
                echo "  • PLZ: " . ($building['msevtmgt_postalcode'] ?? 'N/A') . "<br />";
                echo "  • Stadt: " . ($building['msevtmgt_city'] ?? 'N/A') . "<br />";
            }
        }

        /**
         * Speichert JSON-Daten in einer Datei
         */
        function saveJson(array $events, string $dateiname, ?string $ordner = null): bool
        {
            try {
                if ($ordner) {
                    if (!is_dir($ordner)) {
                        mkdir($ordner, 0755, true);
                    }
                    $dateipath = $ordner . DIRECTORY_SEPARATOR . $dateiname;
                } else {
                    $dateipath = $dateiname;
                }
                
                $json = json_encode($events, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                if ($json === false) {
                    echo "✗ Fehler: Daten sind nicht JSON-serialisierbar<br />";
                    return false;
                }
                
                if (file_put_contents($dateipath, $json) === false) {
                    echo "✗ Fehler: Konnte nicht in Datei schreiben<br />";
                    return false;
                }
                
                echo "✓ JSON erfolgreich gespeichert: $dateipath<br />";
                return true;
                
            } catch (Exception $e) {
                echo "✗ Unerwarteter Fehler: " . $e->getMessage() . "<br />";
                return false;
            }
        }
    }
}