<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;

class QuoteText extends DataObject {

	private static $table_name = 'QuoteText';

    private static $db = [
		'Title' => 'Varchar(100)',
		'Text' => 'Text',
		'Name' => 'Varchar(100)',
		'Position' => 'Varchar(100)',
		'ShowOnHome' => 'Boolean',
		'Kundenstimmen' => 'Boolean'
	];

	private static $has_one = [
		'Picture' => Image::class
	];

	private static $has_many = [

	];

	private static $belongs_many_many = [
	];

	private static $owns = [
		'Picture'
	];


	public function getCMSFields() {
	  	$fields = parent::getCMSFields();

	  	$fields->addFieldToTab("Root.Main", $myUpload = UploadField::create("Picture"));

        $myUpload->setFolderName("Uploads/QuotePic");

	  	return $fields;
	}

}
