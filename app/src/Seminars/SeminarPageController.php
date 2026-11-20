<?php

namespace {

    use Silverstripe\SiteConfig\SiteConfig;
    use SilverStripe\ORM\FieldType\DBField;
    use SilverStripe\Forms\Form;
    use SilverStripe\Forms\FieldList;
    use SilverStripe\Forms\FormAction;
    use SilverStripe\Forms\Validation\RequiredFieldsValidator;
    use SilverStripe\Forms\LiteralField;
    use SilverStripe\Forms\HiddenField;
    use SilverStripe\Forms\TextField;
    use SilverStripe\Forms\TextareaField;
    use SilverStripe\Forms\EmailField;
    use SilverStripe\Forms\CheckboxField;
    use SilverStripe\Forms\OptionsetField;
    use SilverStripe\Forms\DropdownField;

    class SeminarPageController extends PageController
    {
        private static $allowed_actions = [
            'showTermin',
            'anmeldungForm' 
        ];

        protected function init()
        {
            parent::init();
            // You can include any CSS or JS required by your project here.
            // See: https://docs.silverstripe.org/en/developer_guides/templates/requirements/

        }

        public function TerminList() {
            if ($actTermin = SeminarTermin::get()->byID($this->request->param('ID'))) {
                return $this->SeminarTermin()->where("Start>=NOW() AND SeminarTermin.ID!='".$actTermin->ID."'")->sort("Start"); //->exclude('Finish','0')
            } else {
                return $this->SeminarTermin()->where("Start>=NOW()")->sort("Start");
            }
        }

        public function showTermin() {
            $data = SeminarTermin::get()->byID($this->request->param('ID'));
            if (!$data) {
                return $this->httpError(404, 'Termin nicht gefunden');
            }
            return $this->customise($data)->renderWith(['SeminarPage', 'Page']);
        }

        public function anmeldungForm() {
            $importID = 0;
            $checkTitle = "";

            $myActionTitle = 'Absenden';

            $begleitField = HiddenField::create('AnzahlBegleitpersonen', "Begleitpersonen", "0");
            $begleitField1 = LiteralField::create("begleitdesc", "<div></div>");
            $onlineCheckboxField = LiteralField::create("onlineTermin", "");
            $actTermId = "";
            if ($actTermin = SeminarTermin::get()->byID($this->request->param('ID'))) {
                $actTermId = $actTermin->ID;
                $importID = $actTermin->ImportID;
                $checkTitle = $actTermin->TerminTitle;
                
                if ($actTermin->TerminType != "Seminar") {
                    $begleitField1 = LiteralField::create("begleitdesc", "<div>Falls Sie Begleitpersonen mitnehmen möchten bitten wir Sie, diese extra anzumelden.</div>");
                }
            

                if ($actTermin->TerminOrt == "ONLINE") {
                    $onlineCheckboxField = CheckboxField::create("onlineTermin", "Mit der Anmeldung zu diesem Online-Seminar erkläre ich mich einverstanden, dass mein Name bzw. möglicherweise meine E-Mail Adresse aus technischen Gründen für die anderen Teilnehmer sichtbar ist. Für eine missbräuchliche Verwendung der Information durch andere Teilnehmer des Onlineseminars kann seitens riz up keine Haftung übernommen werden.");
                }
            
            
                //$actTermin->Workshop = true;
                if ($actTermin->Workshop) {
                    $fields = FieldList::create(
                        TextField::create('Subject'),
                        TextField::create('Vorname', DBField::create_field("HTMLText", "Vorname<span>*</span>") ),
                        TextField::create('Nachname', DBField::create_field("HTMLText", "Nachname<span>*</span>") ),
                        TextField::create('Titel', "Titel"),
                        TextField::create('Adresse', DBField::create_field("HTMLText", "Straße<span>*</span>") ),
                        TextField::create('PLZ', DBField::create_field("HTMLText", "PLZ<span>*</span>") ),
                        TextField::create('Ort', DBField::create_field("HTMLText", "Ort<span>*</span>") ),
                        DropdownField::create('Status', "Status Firma", [""=>"", "Vor-Gründung"=>"Vor-Gründung", "in Gründung"=>"in Gründung", "bestehendes Unternehmen"=>"bestehendes Unternehmen"]),
                        TextField::create('Firmennamen', DBField::create_field("HTMLText", "Firmennamen") ),
                        TextField::create('Telefonnummer', DBField::create_field("HTMLText", "Telefonnummer<span>*</span>") ),
                        EmailField::create('Email', DBField::create_field("HTMLText", "E-Mail<span>*</span>") ),
                        TextareaField::create('Text', DBField::create_field("HTMLText", "Um Ihre Bewerbung besser beurteilen zu können, bitten wir Sie, in wenigen Sätzen zusammenzufassen, in welcher Wachstumsphase sich Ihr Unternehmen gerade befindet und warum Sie an diesem Workshop teilnehmen möchten.") ),
                        HiddenField::create("TerminID", "TerminID", $actTermin->ID),
                        $begleitField,
                        HiddenField::create("Workshop", "Workshop", 1),
                        $onlineCheckboxField
                    );

                } else {
                    $fields = FieldList::create(
                        TextField::create('Subject'),
                        OptionsetField::create("Anrede", "Anrede", ["Frau"=>"Frau", "Herr"=>"Herr"]),
                        TextField::create('Titel'),
                        TextField::create('Vorname', DBField::create_field("HTMLText", "Vorname<span>*</span>") ),
                        TextField::create('Nachname', DBField::create_field("HTMLText", "Nachname<span>*</span>") ),
                        TextField::create('Firma'),
                        TextField::create('Branche'),
                        TextField::create('Strasse', DBField::create_field("HTMLText", "Stra&szlig;e, Nr.<span>*</span>") ),

                        //LiteralField::create('plzort', '<div class="row"><div class="col-4">'),
                        TextField::create('Postleitzahl', DBField::create_field("HTMLText", "Postleitzahl<span>*</span>") ),
                        //LiteralField::create('plzort1', '</div><div class="col-8">'),
                        TextField::create('Ort', DBField::create_field("HTMLText", "Ort<span>*</span>") ),
                        //LiteralField::create('plzort1', '</div></div>'),
                        EmailField::create('Email', DBField::create_field("HTMLText", "E-Mail<span>*</span>") ),
                        TextField::create('Telefon', DBField::create_field("HTMLText", "Telefon<span>*</span>") ),
                        $begleitField,
                        $begleitField1,
                        HiddenField::create("TerminID", "TerminID", $importID),
                        $onlineCheckboxField
                    );
                }

                if ($actTermin->TerminOrt == "ONLINE") {
                    $validator = RequiredFieldsValidator::create(["Vorname", "Nachname", "Adresse", "PLZ", "Ort", "Email", "Text", "Telefonnummer", "onlineTermin"]);
                } else {
                    $validator = RequiredFieldsValidator::create(["Vorname", "Nachname", "Adresse", "PLZ", "Ort", "Email", "Text", "Telefonnummer"]);
                }

                
                if ($actTermin->Workshop) {
                    $myActionTitle = 'Jetzt bewerben';
                }
                
            } else {
                $fields = FieldList::create();
                $validator = RequiredFieldsValidator::create();
            }

            $actions = FieldList::create(
                FormAction::create('anmeldungFormSubmit', $myActionTitle)->addExtraClass("btn btn-primary w-100 mt-3")
            );

            $myForm = Form::create($this, __FUNCTION__, $fields, $actions, $validator);

            if ($actTermId != "") {
                $myForm->setTemplate("SeminarAnmeldungForm");
            } 
            

            return $myForm;

        }

        public function anmeldungFormSubmit($data, $form) {
            if ($data["Subject"] != "") {
                $this->redirect("home/");
            } else {
                $config = SiteConfig::current_site_config();

                if (isset($data["Workshop"])) {
                    // to clear out

                    //end of workshop
                } else {
                    if ($data["Vorname"] == ""  || $data["Nachname"] == "" || $data["Email"] == ""  || $data["Telefon"] == "") {
                        $this->redirect($this->Link());
                        die();
                    }

                    $anmeldung = Anmeldungen::create();

                    $anmeldung->No = $data["TerminID"];
                    $anmeldung->Vorname = $data["Vorname"];
                    $anmeldung->Nachname = $data["Nachname"];
                    $anmeldung->Geschlecht = $data["Anrede"];
                    $anmeldung->Titel = $data["Titel"];
                    $anmeldung->Firmenbezeichnung = $data["Firma"];
                    $anmeldung->Branche = $data["Branche"];
                    $anmeldung->Strasse = $data["Strasse"];
                    $anmeldung->PLZ = $data["Postleitzahl"];

                    $anmeldung->Ort = $data["Ort"];
                    $anmeldung->Email = $data["Email"];
                    $anmeldung->Telefon = $data["Telefon"];

                    if (isset($data["AnzahlBegleitpersonen"])) {
                        $anmeldung->AnzahlBegleitpersonen = $data["AnzahlBegleitpersonen"];
                    }


                    $anmeldung->write();

                    $data = [
                        'ClassName' => 'Page',
                        'SideBarView' => false,
                        'Title' => '',
                        'Content' => DBField::create_field("HTMLText", $config->SeminarTextAfterSubmit )
                    ];

                    return $this->customise($data)->renderWith(['Page', 'Page']);

                    //end of not workshop
                }
            }
            return null;
        }

        public function getNextTermineInLocation($limit=4) {
            if ($actTermin = SeminarTermin::get()->byID($this->request->param('ID'))) {
                return SeminarTermin::get()->exclude(["Finish"=>"0", "ID"=>$actTermin->ID])->where("Start>=NOW() AND (PolBezirk='".$actTermin->PolBezirk."' OR TerminPLZ='".$actTermin->TerminPLZ."') ")->sort('Start')->limit($limit);
            }
            return null;
        }
    }
}
