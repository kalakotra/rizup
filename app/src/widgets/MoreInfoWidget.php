<?php

use SilverStripe\Widgets\Model\Widget;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\LiteralField;

class MoreInfoWidget extends Widget
{

    private static $table_name = 'MoreInfoWidget';

    private static $title = 'Weitere Informationen';

    private static $cmsTitle = 'Weitere Informationen';

    private static $description = 'File download list.';

    private static $db = [
        'ExternalLinkTitle' => 'Varchar(100)',
        'ExternalLink' => 'Varchar(100)',
        'LinkAsButton' => 'Boolean',
        'ExternalLinkTitle2' => 'Varchar(100)',
        'ExternalLink2' => 'Varchar(100)',
        'LinkAsButton2' => 'Boolean',
        'ExternalLinkTitle3' => 'Varchar(100)',
        'ExternalLink3' => 'Varchar(100)',
        'LinkAsButton3' => 'Boolean'
    ];

    public function getCMSFields()
    {
        
        return FieldList::create(
            TextField::create("ExternalLinkTitle", _t("MoreInfoWidget.TITLE", "Titel")),
            //CheckboxField::create("LinkAsButton", _t("MoreInfoWidget.AsButton", "As Button")),
            TextField::create("ExternalLink", _t("MoreInfoWidget.LINK", "Link"))->setAttribute("placeholder", "http://www.riz-up.at/"),

            LiteralField::create("ExternalLinkSeparator", "<hr >Link 2:<br/>"),
            TextField::create("ExternalLinkTitle2", _t("MoreInfoWidget.TITLE", "Titel")),
            //CheckboxField::create("LinkAsButton2", _t("MoreInfoWidget.AsButton", "As Button")),
            TextField::create("ExternalLink2", _t("MoreInfoWidget.LINK", "Link"))->setAttribute("placeholder", "http://www.riz-up.at/"),

            LiteralField::create("ExternalLinkSeparator", "<hr >Link 3:<br/>"),
            TextField::create("ExternalLinkTitle3", _t("MoreInfoWidget.TITLE", "Titel")),
            //CheckboxField::create("LinkAsButton3", _t("MoreInfoWidget.AsButton", "As Button")),
            TextField::create("ExternalLink3", _t("MoreInfoWidget.LINK", "Link"))->setAttribute("placeholder", "http://www.riz-up.at/")
        );
    }

    public function myWidgetFiles() {
        return Page::get()->filter("SideBarID", $this->owner->ParentID);
        if ($myPage = \Page::get()->filter("SideBarID", $this->owner->ParentID) ) { 
            $myPage = $myPage->First();
            if ($myFiles = $myPage->MoreInfoWidgetFile()) {
                return $myFiles;
            } 
        }

        return false;

    }
}
