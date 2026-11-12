<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;

class LocationImage extends DataObject {

	private static $table_name = 'LocationImage';

    private static $default_sort = "Sort";

	private static $db = [
		'Title' => 'HTMLText',
		'Subtitle' => 'HTMLText',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'LocationPage' => LocationPage::class,
		'Picture' => Image::class
	];

	public function getCMSFields() {
	  $fields = parent::getCMSFields();

	  $fields->removeFieldFromTab("Root.Main", "Sort");

	  //$fields->addFieldToTab("Root.Main", new HiddenField("LocationPageID", "LocationPageID", Controller::curr()->CurrentPageID()));

	  /*if ($this->ID > 0) {
	  	$fields->addFieldToTab("Root.Main", 
			$myUpload = new UploadField("Picture", _t("PressLink.DOCUMENT", "Bild"))
		);
		$myUpload->setFolderName("/Uploads/Locations/".Controller::curr()->CurrentPageID());
	  }

	  $fields->addFieldToTab("Root.Main", new TextField("Title", _t("LocationImage.DESCRIPTION", "Title")));
	  $fields->addFieldToTab("Root.Main", new TextField("Subtitle", _t("LocationImage.CONTACT", "Subtitle")));*/

	  return $fields;
	}


	private static $summary_fields = [
		'getThumbnail' => 'Picture',
		'Title' => 'Title',
		'Subtitle' => 'Subtitle'
	];

	public function getThumbnail() { 
		return $this->Picture()->CMSThumbnail(); 
	}
}
