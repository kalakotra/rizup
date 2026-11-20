<?php

namespace {

    use SilverStripe\CMS\Controllers\ContentController;
    use SilverStripe\View\Requirements;
    use SilverStripe\View\SSViewer;
    use SilverStripe\Model\List\GroupedList;
    use SilverStripe\ORM\FieldType\DBField;
    use SilverStripe\Forms\Form;
    use SilverStripe\Forms\FieldList;
    use SilverStripe\Forms\FormAction;
    use SilverStripe\Forms\Validation\RequiredFieldsValidator;
    use SilverStripe\Forms\CheckboxField;
    use SilverStripe\Forms\EmailField;
    use SilverStripe\Forms\TextField;
    use SilverStripe\Forms\LiteralField;
    use SilverStripe\Control\Email\Email;
    use SilverStripe\Control\Director;
    use Silverstripe\SiteConfig\SiteConfig;
    use SilverStripe\ORM\DataQuery;

    class PageController extends ContentController
    {
        /**
         * An array of actions that can be accessed via a request. Each array element should be an action name, and the
         * permissions or conditions required to allow the user to access it.
         *
         * <code>
         * [
         *     'action', // anyone can access this action
         *     'action' => true, // same as above
         *     'action' => 'ADMIN', // you must have ADMIN permissions to access this action
         *     'action' => '->checkAction' // you can only access this action if $this->checkAction() returns true
         * ];
         * </code>
         *
         * @var array
         */
        private static $allowed_actions = [
            'NewsletterForm',
            'SearchForm',
            'standortPageAddresses',
            'importEventsMethod',
            'exportAnmeldungenMethod',
        ];

        protected function init()
        {
            parent::init();
            // You can include any CSS or JS required by your project here.
            // See: https://docs.silverstripe.org/en/developer_guides/templates/requirements/


            if ($this->URLSegment != "Security") {
                $myThemes = SSViewer::get_themes();
                $myThemePath = "themes/".$myThemes[1]."/";

                Requirements::css($myThemePath.'css/scss/bootstrap.scss');

                Requirements::css($myThemePath.'css/editor.scss');

                Requirements::backend()->setWriteHeaderComment(false);
                $css = [];

                // animate on scroll plugin
                $css[] = $myThemePath.'css/aos.css';

                // custom fonts
                $css[] = $myThemePath.'css/fonts.css';

                // hamburger menu
                $css[] = $myThemePath.'css/hamburgers.min.css';

                // fancybox (uncomment js to)
                $css[] = $myThemePath.'css/jquery.fancybox.min.css';

                $css[] = $myThemePath.'css/layout.css';
                $css[] = $myThemePath.'css/navigation.css';

                Requirements::combine_files('styles.css', $css);
                Requirements::process_combined_files();

                $js = [];
                $js[] = $myThemePath.'javascript/empty.js';
                $js[] = $myThemePath.'javascript/jquery-3.6.0.min.js';
                Requirements::combine_files('jquery.js', $js);
                Requirements::process_combined_files();

                if ($this->ClassName == "StandortPage") {
                    $js = [];
                    $js[] = $myThemePath.'javascript/maplace.js';
                    Requirements::combine_files('maplace.js', $js);
                    Requirements::process_combined_files();
                }

                $js = [];
                $js[] = $myThemePath.'javascript/bootstrap.bundle.min.js';
                
                // animate on scroll plugin
                $js[] = $myThemePath.'javascript/aos.js';
                
                // fancybox (uncomment css to)
                $js[] = $myThemePath.'javascript/jquery.fancybox.min.js';

                $js[] = $myThemePath.'javascript/masonry.pkgd.min.js';

                $js[] = $myThemePath.'javascript/script.js';
                Requirements::combine_files('javascripts.js', $js, ["defer" => true]);
                Requirements::process_combined_files();
            }
        }

        public function strTolower($str) {
            return ucwords(strtolower($str));
        }

        public function getMyClass($myClass = "Page") {
            return $myClass::get();
        }

        public function getMyGroupedClass($myClass = "Page", $mySort = "Title", $myFilter = null) {
            $myClass = $myClass::get()->sort($mySort);
            if ($myFilter) {
                $myClass = $myClass->filter($myFilter, "1");
            }

            return GroupedList::create($myClass);
        }

        public function getMyGroupedClass2($myClass = "Page") {
            return GroupedList::create($myClass);
        }

        public function getTestimonials() {
            return Testimonials::get()->where("ZeigenVon <= DATE_FORMAT(NOW(), '%Y-%m-%d') AND ZeigenBis >= DATE_FORMAT(NOW(), '%Y-%m-%d')" );
        }

        public function myPressLinkForPressPage() {

            $fromDate = "Datum>=DATE_FORMAT('".$this->PressYear."-01-01', '%Y-%m-%d') AND ";
            if ($this->ShowOlderTo) {
                $fromDate = "";
            }

            return PressLink::get()->where($fromDate." Datum<=DATE_FORMAT('".$this->PressYear."-12-31', '%Y-%m-%d') AND ZeigenVon <= DATE_FORMAT(NOW(), '%Y-%m-%d') AND ZeigenBis >= DATE_FORMAT(NOW(), '%Y-%m-%d')" )->sort("Datum DESC");
        }

        public function myPressLinkForPressPage_Grouped() {

            return GroupedList::create($this->myPressLinkForPressPage());
        }

        public function getSeminarHolderLink()  {
            $myHolder = SeminarHolder::get()->limit(1);
            if ($myHolder->exists()) {
                return $myHolder->First()->Link();    
            }

            return false;
            
        }

        public function getNextTermine($limit=4) {
            return SeminarTermin::get()->where("Start>=NOW()")->sort('Start')->limit($limit);
        }

        public function lastPresse() {
            return PressLink::get()->where("ZeigenVon <= DATE_FORMAT(NOW(), '%Y-%m-%d') AND ZeigenBis >= DATE_FORMAT(NOW(), '%Y-%m-%d')")->sort("Datum DESC")->limit("4");
        }

        public function NewsletterForm() {
            return false;
            $fields = FieldList::create(
                TextField::create("Subject", "")->setAttribute("placeholder", "Subject"),
                EmailField::create("Email", "")->setAttribute("placeholder", "E-Mail Adresse"),
                CheckboxField::create("Datenschutz", DBField::create_field("HTMLText", "Ich akzeptiere die <a href='datenschutz/' target='_blank'>Datenschutzerklärung</a>."))
            );

            $validator = RequiredFieldsValidator::create(["Email", "Datenschutz"]);

            $actions = FieldList::create(
                FormAction::create('newsletterFormSubmit', "JETZT ANMELDEN")->addExtraClass("btn btn-primary px-5")
            );

            return Form::create($this, __FUNCTION__, $fields, $actions, $validator);
        }

        public function newsletterFormSubmit($data, $form) {
            if ($data["Subject"] == "") {
                $config = SiteConfig::current_site_config();
                $email = Email::create();
                $email->setFrom('no-reply@'.Director::host());
                $email->setTo($config->NewsletterFormEmail);
                $email->setBcc("marion.tschirk@seeyou.at");
                $email->setSubject("Newsletteranmeldung");
                $messageBody = " 
                    <p><strong>E-mail:</strong> {$data["Email"]}</p>
                ";
                $email->setBody($messageBody);
                $email->send();
                $myData = [
                    'Content' => DBField::create_field("HTMLText", $config->NewsletterFormTextAfterSubmit),
                    'ClassName' => 'Page',
                    'ShowNewsletterForm' => false,
                    'PageSubtitle' => '',
                    'Title' => ''

                ];
                return $this->customise($myData)->renderWith("Page");
            }
            return null;
        }

        public function SearchForm() {
            $fields = FieldList::create(
                LiteralField::create("grid1", '<div class="row border-bottom border-white"><div class="col-10">'),
                TextField::create("SearchWord", "")->setAttribute("placeholder", "Suchbegriff eingeben..."),
                LiteralField::create("grid2", '</div><div class="col-2">'),
                FormAction::create('SearchFormSubmit', "" )->addExtraClass("btn btn-search-icon")->setUseButtonTag(true),
                LiteralField::create("grid3", '</div></div>')
            );

            $validator = RequiredFieldsValidator::create(["SearchWord"]);

            $actions = FieldList::create(
                
            );

            return Form::create($this, __FUNCTION__, $fields, $actions, $validator);
        }

        public function SearchFormSubmit($data, $form) {
            $myResult = Page::get()->where("Title LIKE '%".$data["SearchWord"]."%' OR PageSubtitle LIKE '%".$data["SearchWord"]."%' OR Content LIKE '%".$data["SearchWord"]."%'");

            return $this->customise([
                'Results' => $myResult,
                'Query' => $data["SearchWord"],
                'Title' => 'Suche',
                'ShowNewsletterForm' => false,
                'PageSubtitle' => false,
                'HeaderImage' => false
            ])->renderWith(['Page_results', 'Page']);
        }

        public function standortPageAddresses() {
            $what = ['"', "ü", "Ü", "ö", "Ö", "ä", "Ä", "ß", " "];
            $with = ["", "u", "U", "o", "O", "a", "A", "ss", "%20"];


            $myJSON = "[";
            $myLocations = Standort::get();
            $first = 1;
            foreach ($myLocations as $loc) {
                if ($loc->Title != "") {
                    if ($first != 1) {
                        $myJSON .= ",";
                    } else {
                        $first = 0;
                    }

                    $myAPICheck = @file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".str_replace($what, $with, $loc->Address).",".str_replace($what, $with, $loc->City)."&sensor=true&key=AIzaSyCUU-EKYLKYHcJu7m-0rZEQzh6UeN5dDYU");
                    $myAPIReturn = json_decode((string) $myAPICheck, true);

                    if ($loc->GoogleMapLatitude != "") {
                        $myAPIReturn['results'][0]['geometry']['location']['lat'] = $loc->GoogleMapLatitude;
                        $myAPIReturn['results'][0]['geometry']['location']['lng'] = $loc->GoogleMapLongitude;
                    }

                    $locTelephone = "";
                    if ($loc->Telephone != "") {
                        $locTelephone = "Tel: ".$loc->Telephone."<br />";
                    }

                    $locFax = "";
                    if ($loc->Fax != "") {
                        $locFax = "Fax: ".$loc->Fax."<br />";
                    }

                    $locLink = "";
                    if ($loc->StandortLinkID > 0) {
                        $locLink = '<a href="'.$loc->StandortLink()->Link().'" style="color: #003973;">Details</a><br />';
                    }

                    $myJSON .= "{
                                    lat: ".$myAPIReturn['results'][0]['geometry']['location']['lat'].",
                                    lon: ".$myAPIReturn['results'][0]['geometry']['location']['lng'].",
                                    title: '".$loc->Title."',
                                    html: '<div style=\"width: 350px; height: 100px;\"><b>".$loc->Title."</b><br />".$loc->Address."<br />".$loc->City."<br />".$locTelephone.$locFax.$locLink."</div>',
                                    icon: 'https://www.riz-up.at/".str_replace("index.php", "", $loc->StandortGroup()->MapIcon()->URL)."'
                                }";

                }
            }

            return $myJSON . "]";
        }


        /* get banners for page */
        public function getMyBanner($mySize = 1) {
            //StartDate>=NOW() AND 
            date('Y-m-d');
            return $this->Banner()->where("Banner.StartDate<=DATE_FORMAT(NOW(), '%Y-%m-%d') AND Banner.EndDate>=DATE_FORMAT(NOW(), '%Y-%m-%d')")->filter(["Size"=>$mySize]);
        }

        /* get home slider */
        public function getHomeSlider() {
            return HomeSlide::get()->exclude(["Inactive" => "1"])->where("StartingDate<=DATE_FORMAT(NOW(), '%Y-%m-%d')");
        }

        public function importEventsMethod() {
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

        public function exportAnmeldungenMethod() {
            $delimiter = '	';
            //$filename = "/var/www/html/silverstripe-cache/anmeldungen.csv";
            $filename = "/var/ftp-crm/data/anmeldungen.csv";
            if (file_exists($filename)) {
                return false;
            }

            $content = '"1No"'.$delimiter.
            '"Geschlecht"'.$delimiter.
            '"Vorname"'.$delimiter.
            '"Nachname"'.$delimiter.
            '"Titel"'.$delimiter.
            '"Firmenbezeichnung"'.$delimiter.
            '"Branche"'.$delimiter.
            '"Strasse"'.$delimiter.
            '"PLZ"'.$delimiter.
            '"Ort"'.$delimiter.
            '"Email"'.$delimiter.
            '"Telefon"'.$delimiter.
            '"AnzahlBegleitpersonen"';
            $content .= "\n";
            $myLastRun = ExportRun::get()->sort("LastEdited DESC");
            $myLastRun = $myLastRun->exists() ? $myLastRun->First() : ExportRun::create();

            if ($actTermins = Anmeldungen::get()->filter([
                'Created:GreaterThanOrEqual' => $myLastRun->LastEdited
            ]) ) {  //->where("Created >= '".$myLastRun->LastEdited."'")

                foreach($actTermins as $termin) {
                    //echo $termin->No."<br />";
                    //echo date('Y-m-d')."<br />";
                    $checkTermin = SeminarTermin::get()
                        ->filter([
                            "ImportID"=>$termin->No,
                            'Datum:GreaterThanOrEqual' => date('Y-m-d')
                        ]); //->where("Datum>=NOW()");
                    //echo $checkTermin->Count()."<br />";

                    if ($checkTermin->Count() > 0) {

                        $content .= '"'.$termin->No.'"'.$delimiter.
                                '"'.$termin->Geschlecht.'"'.$delimiter.
                                '"'.$termin->Vorname.'"'.$delimiter.
                                '"'.$termin->Nachname.'"'.$delimiter.
                                '"'.$termin->Titel.'"'.$delimiter.
                                '"'.$termin->Firmenbezeichnung.'"'.$delimiter.
                                '"'.$termin->Branche.'"'.$delimiter.
                                '"'.$termin->Strasse.'"'.$delimiter.
                                '"'.$termin->PLZ.'"'.$delimiter.
                                '"'.$termin->Ort.'"'.$delimiter.
                                '"'.$termin->Email.'"'.$delimiter.
                                '"'.$termin->Telefon.'"'.$delimiter.
                                '"'.$termin->AnzahlBegleitpersonen.'"';

                        $content .= "\n";
                    }
                }

            }
            $myLastRun->Status = 1;
            $myLastRun->write();
            //echo "-->".$myLastRun->LastEdited."<br />";



            $fp = fopen($filename,"wb");
            fwrite($fp,$content);
            fclose($fp);
            return null;
        }


        // more info widget files
        public function myWidgetFiles() {
            if ($myPage = Page::get()->filter("SideBarID", $this->owner->ParentID) ) { 
                $myPage = $myPage->First();
                if ($myFiles = $myPage->MoreInfoWidgetFile()) {
                    return $myFiles;
                } 
            }
    
            return false;
    
        }

        public function checkWidgetId() {
            $myPage = Page::get()->filter([
                    'ID:not' => $this->ID,
                    "SideBarID" => $this->SideBarID
                ]);
            return $myPage;
        }


        public function getSortedLocationOffices() 
        {
            return LocationOffice::get()
                ->leftJoin('Location', '"LocationOffice"."LocationID" = "Location"."ID"')
                ->exclude([
                    'Invisible' => 1,
                    'LocationID' => 0,
                ])
                ->alterDataQuery(function (DataQuery $query) {
                    $query->sort('"Location"."Title"', 'ASC');
                    $query->sort('"LocationOffice"."FreeFrom"', 'ASC');
                });
        }
    }
}
