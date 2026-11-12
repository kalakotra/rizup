<?php

use SilverStripe\Widgets\Model\Widget;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\LiteralField;

class SimpleWidget extends Widget
{

    private static $table_name = 'SimpleWidget';

    private static $title = 'Simple Widget';

    private static $cmsTitle = 'Simple Widget';

    private static $description = 'Widget with text and link.';

    private static $db = [
        'TopTitle' => 'Varchar(100)',
        'Text' => 'Text',
        'LinkTitle' => 'Varchar(100)',
        'LinkURL' => 'Varchar(250)',
        'LinkURLExternal' =>  'Boolean',

        'LinkTitle2' => 'Varchar(100)',
        'LinkURL2' => 'Varchar(250)',
        'LinkURLExternal2' =>  'Boolean',

        'LinkTitle3' => 'Varchar(100)',
        'LinkURL3' => 'Varchar(250)',
        'LinkURLExternal3' =>  'Boolean',

        'LinkTitle4' => 'Varchar(100)',
        'LinkURL4' => 'Varchar(250)',
        'LinkURLExternal4' =>  'Boolean',

        'LinkTitle5' => 'Varchar(100)',
        'LinkURL5' => 'Varchar(250)',
        'LinkURLExternal5' =>  'Boolean',

        'LinkTitle6' => 'Varchar(100)',
        'LinkURL6' => 'Varchar(250)',
        'LinkURLExternal6' =>  'Boolean',

        'ShowIcon' => 'Boolean'
    ];

    private static $has_one = [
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
            TextField::create("TopTitle", _t("SimpleWidget.TITLE", "Titel")),
            TextField::create("Text", _t("SimpleWidget.TEXT", "Text")),

            LiteralField::create("Sep1", "<hr /><h3>Link Nr.: 1</h3>"),
            TextField::create("LinkTitle", _t("SimpleWidget.LINKTITLE", "Link Titel")),
            TextField::create("LinkURL", _t("SimpleWidget.LINKURL", "Link")),
            OptionsetField::create("LinkURLExternal", _t("SimpleWidget.LINKURLExternal", "Link extern ja/nein"), ["1"=>"Ja", "0"=>"Nein"], $this->LinkURLExternal),

            LiteralField::create("Sep2", "<hr /><h3>Link Nr.: 2</h3>"),
            TextField::create("LinkTitle2", _t("SimpleWidget.LINKTITLE", "Link Titel")),
            TextField::create("LinkURL2", _t("SimpleWidget.LINKURL", "Link")),
            OptionsetField::create("LinkURLExternal2", _t("SimpleWidget.LINKURLExternal", "Link extern ja/nein"), ["1"=>"Ja", "0"=>"Nein"], $this->LinkURLExternal2),

            LiteralField::create("Sep3", "<hr /><h3>Link Nr.: 3</h3>"),
            TextField::create("LinkTitle3", _t("SimpleWidget.LINKTITLE", "Link Titel")),
            TextField::create("LinkURL3", _t("SimpleWidget.LINKURL", "Link")),
            OptionsetField::create("LinkURLExternal3", _t("SimpleWidget.LINKURLExternal", "Link extern ja/nein"), ["1"=>"Ja", "0"=>"Nein"], $this->LinkURLExternal3),

            LiteralField::create("Sep4", "<hr /><h3>Link Nr.: 4</h3>"),
            TextField::create("LinkTitle4", _t("SimpleWidget.LINKTITLE", "Link Titel")),
            TextField::create("LinkURL4", _t("SimpleWidget.LINKURL", "Link")),
            OptionsetField::create("LinkURLExternal4", _t("SimpleWidget.LINKURLExternal", "Link extern ja/nein"), ["1"=>"Ja", "0"=>"Nein"], $this->LinkURLExternal4),

            LiteralField::create("Sep5", "<hr /><h3>Link Nr.: 5</h3>"),
            TextField::create("LinkTitle5", _t("SimpleWidget.LINKTITLE", "Link Titel")),
            TextField::create("LinkURL5", _t("SimpleWidget.LINKURL", "Link")),
            OptionsetField::create("LinkURLExternal5", _t("SimpleWidget.LINKURLExternal", "Link extern ja/nein"), ["1"=>"Ja", "0"=>"Nein"], $this->LinkURLExternal5),
        );
    }
}
