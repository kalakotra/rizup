<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;

class Partner extends DataObject {

	private static $table_name = 'Partner';

    private static $default_sort = "Sort";

	private static $db = [
		'Title' => 'Varchar(255)',
		'WebLink' => 'Varchar(255)',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'PartnerCategory' => PartnerCategory::class,
		'Logo' => Image::class
	];

	private static $summary_fields = [
		'Title'=>'Titel',
		'PartnerCategory.Title' => 'Categorie'
	];

	private static $owns = [
		'Logo'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		$fields->addFieldToTab("Root.Main", 
			$myUpload = UploadField::create("Logo", _t("Partner.LOGO", "Logo"))
		);
		$myUpload->setFolderName("/Uploads/partner-logo/");

		return $fields;
	}
}
