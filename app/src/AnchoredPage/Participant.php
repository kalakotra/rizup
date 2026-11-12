<?php

use SilverStripe\ORM\DataObject;

class Participant extends DataObject {

	private static $table_name = 'Participant';

    private static $default_sort = "Sort";

	private static $db = [
		'Place' => 'Varchar',
		'PlaceTitle' => 'Varchar',
		'Title' => 'Varchar',
		'Link' => 'Varchar',
		'Text' => 'Text',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'PageAnchor' => PageAnchor::class
	];

	private static $owns = [
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		return $fields;
	}
}
