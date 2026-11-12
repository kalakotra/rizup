<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;

class Mieter extends DataObject {

	private static $table_name = 'Mieter';

    private static $default_sort = "Sort";

	private static $db = [
		'Title' => 'Varchar(100)',
		'Description' => 'Varchar(200)',
		'Contact' => 'Varchar(150)',
		'Telephone' => 'Varchar(150)',
		'WebLink' => 'Varchar(150)',
		'Email' => 'Varchar(50)',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'PageAnchor' => PageAnchor::class,
		'Picture' => Image::class
	];

	private static $owns = [
		'Picture'
	];

	/*private static $create_table_options = array(
	    'MySQLDatabase' => 'ENGINE=MyISAM'
	);*/

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		return $fields;
	}
}
