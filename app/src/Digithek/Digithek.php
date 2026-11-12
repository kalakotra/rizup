<?php

use SilverStripe\ORM\DataObject;

class Digithek extends DataObject {

	private static $table_name = 'Digithek';

    private static $default_sort = "Sort";

	private static $plural_name = "Links";
    
	private static $singular_name = "Link";

	private static $db = [
		'PrefixTitle' => 'Varchar',
		'Title' =>  'Varchar',
		'PostTitle' => 'Varchar',
		'Link' => 'Varchar',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'DigithekCategory' => DigithekCategory::class
	];

	private static $summary_fields = [
		'PrefixTitle',
		'Title',
		'PostTitle',
		'Link'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		return $fields;
	}
}