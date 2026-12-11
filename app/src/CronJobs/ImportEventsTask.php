<?php

use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Input\InputInterface;
use app\DynamicsAPIClient\DynamicsAPIClient;

class ImportEventsTask extends BuildTask {
    
    protected string $title = 'Import Events Task';
    
    protected static string $description = 'Import Events API data from Dynamics 365';

    protected static string $commandName = 'ImportEventsTask';

    protected function execute(InputInterface $input, PolyOutput $output): int {
        // delete all termins older than three months

        $threeMonthsAgo = date('Y-m-d H:i:s', strtotime("now -3 month"));
        $oldTermins = SeminarTermin::get()->filter('Start:LessThan', $threeMonthsAgo);
        foreach ($oldTermins as $termin) {
            $termin->delete();
        }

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
            
            foreach ($events as $event) {

                //SeminarTermin

                // Hier können Sie die Logik zum Importieren der Events in Ihr System implementieren
                //echo "<pre>" . print_r($event, true) . "</pre>";
                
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
                    $seminarPage = $this->findSeminarPageByEventTypeID($event['go_eventtypeid']['go_eventtypeid'], $event['go_eventtypeid']['go_name']);
                }

                if ($seminarPage) {
                    $seminarTermin->SeminarPageID = $seminarPage->ID;
                }

                $seminarTermin->write();
                echo "✅ Termin '{$seminarTermin->TerminTitle}' (ID: {$seminarTermin->ID}) importiert.<br />";
            }

            echo "✅ Demo erfolgreich abgeschlossen<br />";
            return 0;
            
        } catch (Exception $e) {
            echo "<br />❌ Fehler beim Ausführen des Demos: " . $e->getMessage() . "<br />";

            // save to log file
            $logFile = '../import_events.log';
            file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $e->getMessage() . "\n", FILE_APPEND);

            return 1;
        }
    }

    public function formatDateTime(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return false;
        }

        try {
            $date = new DateTime(str_replace(['Z', 'T'], ['', ' '], $dateStr));
            // return date for database
            return $date->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return false;
        }
    }

    public function getOrCreateSeminarTermin($readableID) {
        $seminarTermin = SeminarTermin::get()->filter('DynamicsReadableID', $readableID)->first();
        if (!$seminarTermin) {
            $seminarTermin = SeminarTermin::create();
            $seminarTermin->DynamicsReadableID = $readableID;
        }
        return $seminarTermin;
    }

    // find SeminarPage by Dynamics Event Type ID (can not be zero), if not found find by Seminar Title (utf-8) and add Dynamics Event Type ID
    public function findSeminarPageByEventTypeID($eventTypeID, $seminarTitle) {
        if ($eventTypeID == 0) {
            return null;
        }
        $seminarPage = SeminarPage::get()->filter('DynamicsEventTypeID', $eventTypeID)->first();
        if (!$seminarPage) {
            $seminarPage = SeminarPage::get()->filterAny([
                                'Title:PartialMatch' => $seminarTitle,
                                'MenuTitle:PartialMatch' => $seminarTitle
                            ])->first();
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
            //'2' => 'Webinar',
            '100000004' => 'Workshop',
            // Weitere Zuordnungen hier hinzufügen
        ];

        return $mapping[$code] ?? 'Unbekannt';
    }

    public function run_old($request) {
        //read from public folder
        //$filename = "/var/ftp-crm/data/veranstaltung.csv";
        $filename = "/var/ftp-crm/data/veranstaltung.csv";
        
        if (file_exists($filename)) {
            $delimiter = "\t";
            $header = NULL;
            $data = [];

            $myEmailText = "";

            if (($handle = fopen($filename, 'r')) !== FALSE) {
                while (($row = fgetcsv($handle, 0, $delimiter)) !== FALSE) {
                    
                    if (!$header) {
                        $header = $row;
                    } elseif (array_key_exists(1, $row)) {
                        //echo "<br />-->".$row[0]."<-- <br />";
                        //echo $row[1]."<br />";
                        //echo $row[2]."<br />";
                        //echo $row[3]."<br /><br />";
                        //array_key_exists(1, $row)
                        $errorImport = "";
                        $myTermin = SeminarTermin::get()->filter("ImportID", $row[0]);
                        if ($myTermin->exists()) {
                            $myTermin = $myTermin->First();

                            $myEmailText .= "<h1>Termin Update (OLD DATA):</h1>";

                            $myEmailText .= "<p>TerminID: ".$myTermin->ID."</p>";
                            $myEmailText .= "<p>ImportID: ".$myTermin->ImportID."</p>";
                            $myEmailText .= "<p>TerminType: ".$myTermin->TerminType."</p>";
                            $myEmailText .= "<p>TerminTitle: ".$myTermin->TerminTitle."</p>";
                            $myEmailText .= "<p>TerminStatus: ".$myTermin->TerminStatus."</p>";
                            $myEmailText .= "<p>SeminarTitle: ".$myTermin->SeminarTitle."</p>";

                            $myEmailText .= "<p>SeminarPage: ".$myTermin->SeminarPageID."</p>";

                            /* remove old Themes */
                            $myTermin->SeminarTheme()->removeAll();

                        } else {
                            $myTermin = SeminarTermin::create();

                            $myEmailText .= "<h1>Termin Created</h1>";
                        }
                        $myTermin->ImportID =  $row[0];
                        $myTermin->TerminType =  $row[1];
                        if ($myTermin->TerminTitle == "") {
                            $myTermin->TerminTitle =  $row[2];
                        }
                        $myTermin->TerminStatus =  $row[3];
                        $myTermin->SeminarTitle = $row[4];
                        $myTermin->write();
                        if ($myTermin->SeminarPageID == 0) {
                            $mySemPage = SeminarPage::get()->filterAny([
                                'Title:PartialMatch' => $row[2],
                                'MenuTitle:PartialMatch' => $row[2]
                            ]);

                            if ($mySemPage->exists()) {
                                $myTermin->SeminarPageID = $mySemPage->First()->ID;
                            } 
                        }
                        $myTermin->Datum = date("Y-m-d", strtotime($row[5]) );
                        $myTermin->Start =  $row[6];
                        $myTermin->Stop =  $row[8];
                        $myTermin->DatumBis = date("Y-m-d", strtotime($row[7]));
                        $myTermin->Semester =  $row[9];
                        $myTermin->Ausgebucht = $row[10] != "N";
                        $myTermin->AnzeigeAb = date("Y-m-d", strtotime($row[16]));
                        $myTermin->MaxTeilnehmer = $row[17];
                        $myTermin->AngemeldetePersonen = $row[18];
                        $myTermin->OffenePlaetze = $row[19];
                        /* anprechpartner recognition
                           -----------------------------*/
                        if (strlen($row[21]) > 5) {
                            $myEmail = $row[21];
                            $myTermin->AnsprechPartnerEmail = $row[21];
                            if (($myASP = AnsprechPartner::get()->filter(["Email" => $myEmail])->limit(1)) && $myASP->count() > 0){
                                $myTermin->AnsprechPartnerID = $myASP->First()->ID;
                            }
                        } else {
                            // if there is no mail address to match
                            $myName = $row[20];
                            $myASP = AnsprechPartner::get()->filter(["Name" => $myName])->limit(1);
                            if ($myASP->count() > 0) {
                                $myTermin->AnsprechPartnerID = $myASP->First()->ID; 
                            }
                        }
                        /* end of asp recognition
                           ----------------------------*/
                        $myTermin->Mitarbeiter1 = $row[25];
                        $myTermin->Mitarbeiter2 = $row[26];
                        $myTermin->Mitarbeiter3 = $row[27];
                        $myTermin->Trainer1 = $row[28];
                        $myTermin->Trainer2 = $row[29];
                        $myTermin->Zusatzinfo = $row[36];
                        $myTermin->Bezeichnung = $row[30];
                        $myTermin->TerminStrasse = $row[31];
                        $myTermin->TerminPLZ = $row[32];
                        $myTermin->TerminOrt = $row[33];
                        $myTermin->PolBezirk = $row[34];
                        /* termin theme
                           -----------------------------*/
                        if ($myTermin->TerminType == "Veranstaltung") {
                            $myTheme = SeminarTheme::get()->filter([ "Event" => "1" ]);
                            if ($myTheme->exists()) {
                                $myTermin->SeminarTheme()->add($myTheme->First()->ID);
                            }
                        }
                        //row[11]
                        $myValue = $row[11];
                        $myTheme = SeminarTheme::get()->filter([ "Title" => $myValue ]);
                        if ($myTheme->exists()) {
                            $myTermin->SeminarTheme()->add($myTheme->First()->ID);
                        }
                        //row[12]
                        $myValue = $row[12];
                        $myTheme = SeminarTheme::get()->filter([ "Title" => $myValue ]);
                        if ($myTheme->exists()) {
                            $myTermin->SeminarTheme()->add($myTheme->First()->ID);
                        }
                        //row[13]
                        $myValue = $row[13];
                        $myTheme = SeminarTheme::get()->filter([ "Title" => $myValue ]);
                        if ($myTheme->exists()) {
                            $myTermin->SeminarTheme()->add($myTheme->First()->ID);
                        }
                        //row[14]
                        $myValue = $row[14];
                        $myTheme = SeminarTheme::get()->filter([ "Title" => $myValue ]);
                        if ($myTheme->exists()) {
                            $myTermin->SeminarTheme()->add($myTheme->First()->ID);
                        }
                        //row[15]
                        $myValue = $row[15];
                        $myTheme = SeminarTheme::get()->filter([ "Title" => $myValue ]);
                        if ($myTheme->exists()) {
                            $myTermin->SeminarTheme()->add($myTheme->First()->ID);
                        }
                        $myTermin->Finish = $myTermin->SeminarPageID > 0 ? 1 : 0;
                        $myTermin->write();
                        //echo "Termin ".$myTermin->TerminType." (Import ID: ".$myTermin->ImportID.") added. <br />";
                    }
                }
            }

            fclose($handle);
            //unlink($filename);
            rename($filename, "/var/ftp-crm/data/".time()."_veranstaltung.csv");
        }
    }
}