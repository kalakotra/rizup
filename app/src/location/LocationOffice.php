<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;

/**
 * Class LocationOffice
 */
class LocationOffice extends DataObject
{
	private static $table_name = 'LocationOffice';

    private static $default_sort = "Title";
	
	private static $db = [
		'Invisible' => 'Boolean',
		'Title' => 'Varchar(150)',
		'SqM' => 'Varchar(100)',
		'FreeFrom' => 'Date',
		//'City' => 'Varchar(150)',
		'LinkURL' => 'Varchar(150)',
		'ContactTelephone' => 'Varchar(50)',
		'ContactEmail' => 'Varchar(100)'
	];

	private static $has_one = [
		'Location' => Location::class,
		'Image' => Image::class
	];

	private static $summary_fields = [
		'Title',
		'SqM',
		'FreeFrom'
	];

	private static $owns = [
		'Image'
	];

	public function getCMSFields() {
		return parent::getCMSFields();
	}
}