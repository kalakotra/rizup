<?php

use SilverStripe\ORM\DataObject;

class SeminarTheme extends DataObject {

	private static $table_name = 'SeminarTheme';

    private static $default_sort = "Title";

	private static $db = [
		'Title' => 'Varchar(100)',
		'Visible' => 'Boolean',
		'Event' => 'Boolean'
	];

	private static $has_one = [

	];

	private static $belongs_many_many = [
		'SeminarTermin' => SeminarTermin::class
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		return $fields;
	}

	
}