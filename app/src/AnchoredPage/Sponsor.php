<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;

class Sponsor extends DataObject {

	private static $table_name = 'Sponsor';

    private static $default_sort = "Sort";

	private static $defaults = [
	];

	private static $db = [
		'Title' => 'Varchar',
		'WebLink' => 'Varchar(150)',
		'ShowFrom' => 'Date',
		'ShowTo' => 'Date',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'PageAnchor' => PageAnchor::class,
		'Picture' => Image::class
	];

	private static $owns = [
		'Picture'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();
		
		$fields->removeFieldFromTab("Root.Main", "Sort");		

		return $fields;
	}
}
