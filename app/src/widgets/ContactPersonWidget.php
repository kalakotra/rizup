<?php

use SilverStripe\Widgets\Model\Widget;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\DropdownField;

class ContactPersonWidget extends Widget
{

    private static $table_name = 'ContactPersonWidget';

    private static $title = 'Ansprechpartner';

    private static $cmsTitle = 'Ansprechpartner';

    private static $description = 'Contact person on right side of content.';

    private static $db = [
        'WidgetTitle' => 'Varchar(100)',
        'Telephone' => 'Varchar(100)',
        'CustomEmail' => 'Varchar(100)'
    ];

    private static $has_one = [
        'AnsprechPartner' => AnsprechPartner::class
    ];

    private static $has_many = [

    ];

    private static $many_many = [

    ];

    private static $many_many_extraFields = [

    ];

    private static $owns = [
    ];

    public function getCMSFields()
    {
        return FieldList::create(
            TextField::create("WidgetTitle", _t("ContactPersonWidget.TILE", "Titel")),
            TextField::create("Telephone", _t("ContactPersonWidget.TELEPHONE","Telefon")),
            DropdownField::create("AnsprechPartnerID", _t("ContactPersonWidget.PERSON", "Person"), AnsprechPartner::get()->map('ID','fullName')),
            TextField::create("CustomEmail", _t("ContactPersonWidget.CustomEmail","E-mail"))
        );
    }
}
