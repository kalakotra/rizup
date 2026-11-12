<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\FieldType\DBField;

class HomeTeaser extends DataObject {

	private static $table_name = 'HomeTeaser';

    private static $default_sort = "Sort";

	private static $db = [
		'Inactive' => 'Boolean',
		'WideBox' => 'Boolean',
		'HideTitle' => 'Boolean',
		'Title' => 'Varchar(250)',
		'SubTitle' => 'Varchar(250)',
		'LinkURL' => 'Varchar(250)',
		'OpenInNewWindow' => 'Boolean',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'HomePage' => HomePage::class,
		'Image' => Image::class
	];

	private static $owns = [
		'Image'
	];

	private static $summary_fields = [
		'Title' => 'Title',
		'myInactive' => 'Visible',
		'mySize' => 'Teaser Size'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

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
