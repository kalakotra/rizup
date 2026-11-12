<?php

namespace app\CronJob;

use app\DynamicsAPIClient\DynamicsAPIClient;

class ImportEventsController extends \PageController
{
    private static $allowed_actions = [
		'index'
	];

    public function index()
    {
        // delete all termins older than three months

        $threeMonthsAgo = date('Y-m-d H:i:s', strtotime("now -3 month"));
        $oldTermins = \SeminarTermin::get()->filter('Start:LessThan', $threeMonthsAgo);
        foreach ($oldTermins as $termin) {
            $termin->delete();
        }

        // Kommandozeilen-Argumente parsen
        $options = getopt('', ['save::', 'env:', 'json:']);
        
        $save = isset($options['save']) ? ($options['save'] ?: '_') : null;
        $env = $options['env'] ?? 'test';
        $jsonCount = isset($options['json']) ? (int)$options['json'] : 0;

        echo "🚀 Microsoft Dynamics 365 Event API<br />";
        echo str_repeat('=', 50) . "<br />";

        echo "⏰ Start: " . date('Y-m-d H:i:s') . "<br />";

        try {
            // API-Client initialisieren
            $client = new DynamicsAPIClient($env);

            echo "⏰ Connected: " . date('Y-m-d H:i:s') . "<br />";
            
            // Events abrufen
            $eventData = $client->getEvents();
            $events = $eventData['value'] ?? [];

            $syncTerminCount = 0;
            
            foreach ($events as $event) {
                //SeminarTermin

                // Hier können Sie die Logik zum Importieren der Events in Ihr System implementieren
                //echo "<pre>" . $event['msevtmgt_readableeventid'] . "</pre>";
                
                $seminarTermin = $this->getOrCreateSeminarTermin($event['msevtmgt_readableeventid']);
                $seminarTermin->DynamicsEventID = $event['msevtmgt_eventid'] ?? '';
                $seminarTermin->DynamicsEventFormID = $event['_msevtmgt_marketingformid_value'] ?? '';
                
                $seminarTermin->TerminTitle = $event['msevtmgt_name'] ?? '';
                $seminarTermin->TerminType = $this->getTerminTypeByCode($event['msevtmgt_eventformat'] ?? '');
                $seminarTermin->Start = $this->formatDateTime($event['msevtmgt_eventstartdate'] ?? '');
                $seminarTermin->Stop = $this->formatDateTime($event['msevtmgt_eventenddate'] ?? '');

                if (!empty($event['msevtmgt_building'])) {
                    $building = $event['msevtmgt_building'];
                    $seminarTermin->TerminOrtName = $building['msevtmgt_name'];
                    $seminarTermin->TerminOrt = $building['msevtmgt_city'];
                    $seminarTermin->TerminStrasse = $building['msevtmgt_addressline1'];
                    $seminarTermin->TerminPLZ = $building['msevtmgt_postalcode'];
                }

                if (isset($event['go_eventtypeid'])) {
                    $seminarTermin->SeminarTitle = $event['go_eventtypeid']['go_name'];
                    $seminarTermin->DynamicsEventTypeID = $event['go_eventtypeid']['go_eventtypeid'];
                    $seminarPage = $this->findSeminarPageByEventTypeID($event['go_eventtypeid']['go_eventtypeid'], $event['go_eventtypeid']['go_name']);
                }

                if ($seminarPage) {
                    $seminarTermin->SeminarPageID = $seminarPage->ID;
                }

                $seminarTermin->write();
                $syncTerminCount++;
                //echo "✅ Termin '{$seminarTermin->TerminTitle}' (ID: {$seminarTermin->ID}) importiert.<br />";

                // add contact person if available; match by Dynamics Contact ID, if not found match by email and update Dynamics Contact ID
                if (isset($event['go_contactpersonid'])) {
                    $contactData = $event['go_contactpersonid'];
                    $contactPerson = \AnsprechPartner::get()->filter('systemuserid', $contactData['systemuserid'])->first();
                    if (!$contactPerson) {
                        // convert to email lower case for matching
                        $contactData['internalemailaddress'] = strtolower($contactData['internalemailaddress']);
                        $contactPerson = \AnsprechPartner::get()->filter('Email', $contactData['internalemailaddress'])->first();
                        if ($contactPerson) {
                            $contactPerson->systemuserid = $contactData['systemuserid'];
                            $contactPerson->write();
                        }
                    }
                    if ($contactPerson) {
                        // link contact person to seminar termin
                        $seminarTermin->AnsprechPartnerID = $contactPerson->ID;
                        $seminarTermin->write();
                        //echo "   ✅ Kontaktperson '{$contactPerson->Name} {$contactPerson->Surname}' (ID: {$contactPerson->ID}) zu Termin hinzugefügt.<br />";
                    } else {
                        echo "   ⚠️ Kontaktperson mit Dynamics ID '{$contactData['systemuserid']}' oder E-Mail '{$contactData['internalemailaddress']}' nicht gefunden.<br />";
                    }
                }
            }

            echo "⏰ Finished: " . date('Y-m-d H:i:s') . "<br />";

            echo "✅ Import erfolgreich abgeschlossen<br />";
            echo "   📅 Insgesamt {$syncTerminCount} Termine synchronisiert.<br />";
            
        } catch (\Exception $e) {
            echo "<br />❌ Fehler beim Ausführen des Imports: " . $e->getMessage() . "<br />";
            // save to log file
            $logFile = '../import_events.log';
            file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $e->getMessage() . "\n", FILE_APPEND); 
        }
    }

    public function formatDateTime(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return false;
        }

        try {
            $date = new \DateTime(str_replace(['Z', 'T'], ['', ' '], $dateStr));
            // return date for database
            return $date->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return false;
        }
    }

    public function getOrCreateSeminarTermin($readableID) {
        $seminarTermin = \SeminarTermin::get()->filter('DynamicsReadableID', $readableID)->first();
        if (!$seminarTermin) {
            $seminarTermin = \SeminarTermin::create();
            $seminarTermin->DynamicsReadableID = $readableID;
        }
        return $seminarTermin;
    }

    // find SeminarPage by Dynamics Event Type ID (can not be zero), if not found find by Seminar Title (utf-8) and add Dynamics Event Type ID
    public function findSeminarPageByEventTypeID($eventTypeID, $seminarTitle) {
        if ($eventTypeID == 0) {
            return null;
        }
        $seminarPage = \SeminarPage::get()->filter('DynamicsEventTypeID', $eventTypeID)->first();
        if (!$seminarPage) {
            // try to find by seminar title (partial match) and update Dynamics Event Type ID
            // seminar title can be in Title or MenuTitle
            // remove special characters and blank space from seminar title for matching & lover case
            $seminarTitle = preg_replace('/[^\p{L}\p{N}]/u', '', $seminarTitle);
            $seminarTitle = strtolower($seminarTitle);
            $seminarPage = \SeminarPage::get()->filterByCallback(function($page) use ($seminarTitle) {
                $cleanTitle = preg_replace('/[^\p{L}\p{N}]/u', '', $page->Title);
                $cleanTitle = strtolower($cleanTitle);
                $cleanMenuTitle = preg_replace('/[^\p{L}\p{N}]/u', '', $page->MenuTitle);
                $cleanMenuTitle = strtolower($cleanMenuTitle);
                return (stripos($cleanTitle, $seminarTitle) !== false) || (stripos($cleanMenuTitle, $seminarTitle) !== false);
            })->first();
            if ($seminarPage) {
                $seminarPage->DynamicsEventTypeID = $eventTypeID;
                $seminarPage->write();
            }
        }
        return $seminarPage;
    }

    public function getTerminTypeByCode($code) {
        $mapping = [
            '100000002' => 'Veranstaltung',
            '100000004' => 'Workshop',
            // Weitere Zuordnungen hier hinzufügen
        ];

        return $mapping[$code] ?? 'Unbekannt';
    }
}