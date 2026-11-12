<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;

class Video extends DataObject {

	private static $table_name = 'Video';

    private static $default_sort = "Sort";

	private static $db = [
		'Title' =>  'Varchar(255)',
		'YoutubeCode' => 'Varchar(20)',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'VideoPage' => VideoPage::class,
		'Poster' => Image::class
	];

	private static $owns = [
		'Poster'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		return $fields;
	}
}