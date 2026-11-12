<?php

use SilverStripe\ORM\DataObject;

class Standort extends DataObject {

	private static $table_name = 'Standort';

    private static $default_sort = "Title";

	private static $plural_name = "Office links";
    
	private static $singular_name = "Office link";

	private static $db = [
		'Title' => 'Varchar(100)',
		'Link' => 'Varchar'
	];

	private static $has_one = [
		'StandortGroup' => StandortGroup::class
	];

	private static $summary_fields = [
		'Title',
		'Link'
	];


	public function getCMSFields() {
		return parent::getCMSFields();
	}

}
