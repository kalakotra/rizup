<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\FieldType\DBField;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TreeDropdownField;
use SilverStripe\Forms\DateField;


class HomeSlide extends DataObject {

	private static $table_name = 'HomeSlide';

    private static $default_sort = "Sort";

	private static $db = [
		'Inactive' => 'Boolean',

		'NoLines' => 'Boolean',
		'Title' => 'Varchar(100)',
		'SubTitle' => 'Varchar(100)',
		'LinkTitle' => 'Varchar(50)',
		'LinkOverrule' => 'Varchar(255)',
		'OpenInNewWindow' => 'Boolean',

		'StartingDate' => 'Date',
		'Youtubecode' => 'Varchar(100)',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'HomePage' => HomePage::class,
		'Image' => Image::class,
		'MobileImage' => Image::class,
		'Page' => Page::class
	];

	private static $owns = [
		'Image',
		'MobileImage'
	];

	private static $summary_fields = [
		'Title' => 'Title',
		'myInactive' => 'Visible',
		'StartingDate.Nice' => 'Starting Date',
		//'LinkTitle' => 'LinkTitle',
		'Page.Title' => 'Link'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");
		$fields->removeFieldFromTab("Root.Main", "LinkTitle");
		$fields->removeFieldFromTab("Root.Main", "LinkOverrule");

		$fields->addFieldToTab("Root.Main", CheckboxField::create("OpenInNewWindow"));

		$fields->addFieldToTab("Root.Main", TextField::create("Title", _t("SliderImage.TITLE", "Titel")));
		$fields->addFieldToTab("Root.Main", TextField::create("SubTitle", _t("SliderImage.SUBTITLE", "Subtitel")));
		//$fields->addFieldToTab("Root.Main", TextField::create("LinkTitle", _t("SliderImage.LINKTITLE", "Link Titel")));
		$fields->addFieldToTab("Root.Main", TreeDropdownField::create("PageID", _t("SliderImage.SITETREE", "Link"), SiteTree::class));
		//$fields->addFieldToTab("Root.Main", TextField::create("LinkOverrule", _t("SliderImage.LINKOVERRULE", "Zielseite - wenn gesetzt wird der obige Eintrag ignoriert")));
		$fields->addFieldToTab("Root.Main", TextField::create("Youtubecode", _t("SliderImage.Youtubecode", "Youtube Link")));
		$fields->addFieldToTab("Root.Main", DateField::create("StartingDate", "Visible from"));
		$fields->addFieldToTab("Root.Main", 
			$myUpload = UploadField::create("Image", _t("SliderImage.PICTURE", "Bild"))
		);
		$myUpload->setFolderName("/Uploads/HomeSlider/");

		$fields->addFieldToTab("Root.Main", 
			$myUpload = UploadField::create("MobileImage", _t("SliderImage.PICTURE", "Bild (Smartphone)"))
		);
		$myUpload->setFolderName("/Uploads/HomeSlider/");

		return $fields;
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

}
