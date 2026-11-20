<?php

namespace {

    use SilverStripe\ORM\FieldType\DBField;
    use SilverStripe\Forms\Form;
    use SilverStripe\Forms\FieldList;
    use SilverStripe\Forms\FormAction;
    use SilverStripe\Forms\Validation\RequiredFieldsValidator;
    use SilverStripe\Forms\TextField;
    use SilverStripe\Forms\TextareaField;
    use SilverStripe\Forms\DropdownField;
    use SilverStripe\Forms\OptionsetField;
    use SilverStripe\Forms\EmailField;
    use SilverStripe\Control\Email\Email;

    class ContactPageController extends PageController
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
            'ContactForm'
        ];

        protected function init()
        {
            parent::init();
            // You can include any CSS or JS required by your project here.
            // See: https://docs.silverstripe.org/en/developer_guides/templates/requirements/
        }

        public function ContactForm() {

            //$theme = ["SEMINAR THEME PAGE LIST"];
            $theme = SeminarTheme::get()->filter(["Visible"=>"1"])->Map("Title", "Title");

            $themeField = DropdownField::create("Thema", DBField::create_field("HTMLVarchar", _t("ContactPage.Thema", "Thema")."<span class='text-danger'>*</span>" ), $theme);
            $themeField->setEmptyString(_t('ContactPage.PleaseChoose', 'Bitte wählen'));

            $fields = FieldList::create(
                //LiteralField::create("leftpartstart", "<div class='row'><div class='col-12 col-lg-6 py-3'>"),
                OptionsetField::create("Anrede", _t("ContactPage.Salutation", "Anrede"), [_t("ContactPage.Woman", "Frau"), _t("ContactPage.Man", "Herr") ]),
                TextField::create("Titel", _t("ContactPage.Title", "Titel") ),
                TextField::create("Vorname", DBField::create_field("HTMLVarchar", _t("ContactPage.Firstname", "Vorname")."<span class='text-danger'>*</span>") ),
                TextField::create("Nachname", DBField::create_field("HTMLVarchar", _t("ContactPage.Lastname", "Nachname")."<span class='text-danger'>*</span>") ),
                TextField::create("Firma", _t("ContactPage.Company", "Firma") ),
                TextField::create("Branche", _t("ContactPage.Branch", "Branche") ),
                TextField::create("Address", DBField::create_field("HTMLVarchar", _t("ContactPage.Street", "Stra&szlig;e, Nr.")."<span class='text-danger'>*</span>") ),
                TextField::create("Postleitzahl", DBField::create_field("HTMLVarchar", _t("ContactPage.ZIP", "Postleitzahl")."<span class='text-danger'>*</span>") ),
                TextField::create("Ort", DBField::create_field("HTMLVarchar", _t("ContactPage.City", "Ort")."<span class='text-danger'>*</span>") ),
                TextField::create("Telefon", DBField::create_field("HTMLVarchar", _t("ContactPage.Telephone", "Telefon")."<span class='text-danger'>*</span>") ),
                EmailField::create("Email", DBField::create_field("HTMLVarchar", "E-Mail<span class='text-danger'>*</span>") ),
                //LiteralField::create("leftpartstop", "</div><div class='col-12 col-lg-6 py-3'>"),
                $themeField,
                TextareaField::create("Text"),
                TextField::create("Subject" )->addExtraClass("conSub")
                //LiteralField::create("rightpartstop", "</div></div>")
            );

            $actions = FieldList::create(
                FormAction::create('submitContactForm', _t("PAGE.FooterContactSend","Formular absenden"))->addExtraClass("btn btn-primary w-100 rounded-3")
            );

            $validator = RequiredFieldsValidator::create(['Vorname', 'Nachname', 'Address', 'Postleitzahl','Telefon', 'Ort', 'Email']);
            
            $form = Form::create($this, __FUNCTION__, $fields, $actions, $validator);

            $form->setTemplate('ContactFormTemplate');

            return $form;
        }

        public function submitContactForm($data, $form) {
            if ($data["Subject"] != "") {
                $this->redirect("home/");
            } else {
                $email = Email::create();

                $toMail = "kontakt@riz-up.at";
                if ($this->ContactEmail != "") {
                    $toMail = $this->ContactEmail;
                }

                $email->setTo($toMail);
                //$email->setBcc("kalakotra@gmail.com"); 
                $email->setFrom("no-reply@riz-up.at");
                $email->setReplyTo($data["Email"]);
                $email->setSubject("Kontaktanfrage"); 

                $messageBody = "";
                if (isset($data["Anrede"])) {
                    $messageBody .= sprintf('<p><strong>Anrede:</strong> %s</p>', $data['Anrede']);
                }

                if (isset($data["Titel"])) {
                    $messageBody .= sprintf('<p><strong>Titel:</strong> %s</p>', $data['Titel']);
                }

                $messageBody .= "
                    <p><strong>Vorname:</strong> {$data['Vorname']}</p> 
                    <p><strong>Nachname:</strong> {$data['Nachname']}</p> 
                    <p><strong>E-Mail:</strong> {$data['Email']}</p>
                    <p><strong>Address:</strong> {$data['Address']}</p>
                    <p><strong>PLZ:</strong> {$data['Postleitzahl']}</p>
                    <p><strong>Ort:</strong> {$data['Ort']}</p>  
                    <p><strong>Telefon:</strong> {$data['Telefon']}</p>          
                    "; 


                if (isset($data["Firma"])) {
                    $messageBody .= sprintf('<p><strong>Firma:</strong> %s</p>', $data['Firma']);
                }

                if (isset($data["Branche"])) {
                    $messageBody .= sprintf('<p><strong>Branche:</strong> %s</p>', $data['Branche']);
                }

                if (isset($data["Telefon"])) {
                    $messageBody .= sprintf('<p><strong>Telefon:</strong> %s</p>', $data['Telefon']);
                }

                if (isset($data["Thema"])) {
                    $messageBody .= sprintf('<p><strong>Thema:</strong> %s</p>', $data['Thema']);
                }

                if (isset($data["Text"])) {
                    $messageBody .= sprintf('<br><br><p><strong>Nachricht:</strong><br><br>%s</p>', $data['Text']);
                }

                $email->setBody($messageBody);

                $endings = ['\.ru', '\.cn', '\.tk', '\.xyz']; // restricted zones
                if (preg_match('/('.implode('|', $endings).')$/i', $data['Email']) && str_contains($data['Address'], 'http')) {
                    return $this->redirect("home/"); 
                } else {
                    $email->send(); 
                    
                    $myData = [
                        'ClassName' => 'Page',
                        'Content' => DBField::create_field("HTMLVarchar", $this->TextAfterFormular),
                        'Title' => $this->Title
                    ];

                    return $this->customise($myData)->renderWith("Page");
                }
            }
            return null;
        }
    }
}
