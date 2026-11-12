<?php

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\DateField;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;

class CustomSiteConfig extends Extension
{

    
    private static $casting = [
        'Name' => 'Text'
    ];

    private static $db = [
        'FooterText' => 'HTMLText',

        'WorkshopEmail' => 'Varchar',
        'WorkshopEmailSubject' => 'Varchar',
        'WorkshopEmailText' => 'HTMLText',
        'WorkshopTextAfterSubmit' => 'HTMLText',

        'SeminarTextAfterSubmit' => 'HTMLText',

        'NewsletterFormTitle' => 'Varchar',
        'NewsletterFormSubtitle' => 'Varchar',
        'NewsletterFormEmail' => 'Varchar',
        'NewsletterFormTextAfterSubmit' => 'HTMLText',

        'ShowPopup' => 'Boolean',
        'PopupImageLink' => 'Varchar',
        'PopupContent' => 'HTMLText',
        'PopupEndDate' => 'Date',

        'ContactTextAfterSubmit' => 'HTMLText',

        'ConsentTextAfterSubmit' => 'HTMLText',
    ];

    private static $has_one = [
        'DefaultHeaderImage' => Image::class,
        'DefaultHeaderImageMobile' => Image::class,
        'PopupImage' => Image::class
    ];

    private static $has_many = [

    ];

    private static $many_many = [

    ];

    private static $many_many_extraFields = [

    ];

    private static $owns = [
        'DefaultHeaderImage',
        'DefaultHeaderImageMobile',
        'PopupImage'
    ];

    public function updateCMSFields(FieldList $fields)
    {
        
        $fields->addFieldToTab("Root.Main", TextareaField::create("Tagline"));

        $fields->addFieldsToTab("Root.Header", [
            UploadField::create("DefaultHeaderImage"),
            UploadField::create("DefaultHeaderImageMobile")
        ]);

        $fields->addFieldToTab("Root.Footer", HTMLEditorField::create("FooterText"));

        $fields->addFieldsToTab("Root.Seminars", [
            //TextField::create("WorkshopEmail"),
            //TextField::create("WorkshopEmailSubject"),
            //HTMLEditorField::create("WorkshopEmailText")->addExtraClass("stacked"),
            //HTMLEditorField::create("WorkshopTextAfterSubmit")->addExtraClass("stacked"),
            HTMLEditorField::create("SeminarTextAfterSubmit")->addExtraClass("stacked")
        ]);

        $fields->addFieldToTab("Root.ContactForm", HTMLEditorField::create("ContactTextAfterSubmit")->addExtraClass("stacked"));

        $fields->addFieldToTab("Root.ConsentForm", HTMLEditorField::create("ConsentTextAfterSubmit")->addExtraClass("stacked"));

        $fields->addFieldsToTab("Root.NewsletterForm", [
            TextField::create("NewsletterFormTitle"),
            TextField::create("NewsletterFormSubtitle"),
            TextField::create("NewsletterFormEmail"),
            HTMLEditorField::create("NewsletterFormTextAfterSubmit")->addExtraClass("stacked")
        ]);

        $fields->addFieldsToTab("Root.Popup", [
            CheckboxField::create("ShowPopup"),
            DateField::create("PopupEndDate"),
            UploadField::create("PopupImage"),
            TextField::create("PopupImageLink"),
            HTMLEditorField::create("PopupContent")
        ]);
    }
}
