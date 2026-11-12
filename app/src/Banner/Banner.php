<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\FieldType\DBField;
use SilverStripe\Forms\OptionsetField;


class Banner extends DataObject {

	private static $table_name = 'Banner';

    //private static $default_sort = "Sort";

	private static $db = [
		'Title' => 'Varchar(100)',
		'Text' => 'Text',
		'CallToAction' => 'Varchar',
		'LinkExtern' => 'Varchar',

		'StartDate' => 'Date',
		'EndDate' => 'Date',
	];

	private static $has_one = [
		'Image' => Image::class,
		'LinkIntern' => Page::class
	];

	private static $many_many = [
		'ShowOn' => Page::class
	];

	private static $many_many_extraFields = [
		'ShowOn' => ['Size' => 'Int']
	];

	private static $owns = [
		'Image'
	];

	/*private static $summary_fields = [
		'Title' => 'Title',
		'LinkTitle' => 'LinkTitle',
		'Page.Title' => 'Link'
	];*/

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root", "ShowOn");

		/*$fields->removeFieldFromTab("Root.Main", "Sort");

		$fields->addFieldToTab("Root.Main", CheckboxField::create("OpenInNewWindow"));

		$fields->addFieldToTab("Root.Main", TextField::create("Title", _t("SliderImage.TITLE", "Titel")));
		$fields->addFieldToTab("Root.Main", TextField::create("SubTitle", _t("SliderImage.SUBTITLE", "Subtitel")));
		$fields->addFieldToTab("Root.Main", TextField::create("LinkTitle", _t("SliderImage.LINKTITLE", "Link Titel")));
		$fields->addFieldToTab("Root.Main", TreeDropdownField::create("PageID", _t("SliderImage.SITETREE", "Link"), SiteTree::class));
		$fields->addFieldToTab("Root.Main", TextField::create("LinkOverrule", _t("SliderImage.LINKOVERRULE", "Zielseite - wenn gesetzt wird der obige Eintrag ignoriert")));
		$fields->addFieldToTab("Root.Main", TextField::create("Youtubecode", _t("SliderImage.Youtubecode", "Youtube code (XZmGGAbHqa0)")));
		$fields->addFieldToTab("Root.Main", DateField::create("StartingDate", "Visible from"));
		$fields->addFieldToTab("Root.Main", 
			$myUpload = UploadField::create("Picture", _t("SliderImage.PICTURE", "Bild"))
		);
		$myUpload->setFolderName("/Uploads/HomeSlider/");*/

		/*$conf = GridFieldConfig_RelationEditor::create(20);
		$teamGrid = Gridfield::create(
            'ShowOn',
            'Show On',
            $this->ShowOn(),
            $conf
        );

        $fields->addFieldToTab('Root.ShowOnPages', $teamGrid);*/

        $allowedClasses = ["SeminarPage"];

        $myPages = Page::get()->filter(["ClassName" => $allowedClasses])->sort("Title");

        foreach ($myPages as $value) {
        	$myActSize = null;
        	if ($this->ShowOn()->filter(["ID" => $value->ID])->exists()) {
        		$myActSize = $this->ShowOn()->filter(["ID" => $value->ID])->First()->Size;
        	}

        	$fields->addFieldsToTab("Root.ShowOn", [
        		//CheckboxField::create("Page".$value->ID, $value->Title),
        		OptionsetField::create("PageSize".$value->ID, $value->MenuTitle, ["0" => "No banner", "1" => "Small banner", "2" => "Big banner"], $myActSize)
        	]);
        }

		return $fields;
	}

	protected function onBeforeWrite() {
		parent::onBeforeWrite();

		$allowedClasses = ["SeminarPage"];

        $myPages = Page::get()->filter(["ClassName" => $allowedClasses]);
        foreach ($myPages as $value) {
        	//$fields->addFieldsToTab("Root.ShowOn", [
        		//CheckboxField::create("Page".$value->ID, $value->Title),
        		//OptionsetField::create("PageSize".$value->ID, $value->Title, ["0" => "No banner", "1" => "Small banner", "2" => "Big banner"])
        	//]);
        	$myName = "PageSize".$value->ID;
        	if ($this->$myName) {
        		$this->ShowOn()->add($value, ["Size" => $this->$myName]);
        	} else {
        		$this->ShowOn()->add($value, ["Size" => 0]);
        	}
        }
	}

	public function myInactive() {
		if ($this->Inactive) {
			return DBField::create_field("HTMLVarchar", "Hidden");
		} else {
			return DBField::create_field("HTMLVarchar", "Visible");
		}
	}

	public function mySize() {
		if ($this->WideBox) {
			return DBField::create_field("HTMLVarchar", "Big");
		} else {
			return DBField::create_field("HTMLVarchar", "Small");
		}
	}

	public function amIVisible() {
		$today = time();
		if (strtotime($this->StartDate) <= $today && strtotime($this->EndDate) >= $today) {
			return true;
		} else {
			return false;
		}
	}

}
