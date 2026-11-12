<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;

class Testimonials extends DataObject {

	private static $table_name = 'Testimonials';

    private static $default_sort = "Sort";

	private static $plural_name = "Testimonials";
    
	private static $singular_name = "Testimonial";

	private static $db = [
		'Title' => 'Varchar(100)',
		'Teaser' => 'Varchar(250)',
		'Text' => 'Text',
		'WeiterLink' => 'Varchar(250)',
		'WeiterLinkCaption' => 'Varchar(250)',
		'ZeigenVon' => 'Date',
		'ZeigenBis' => 'Date',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'TestimonialsPage' => TestimonialsPage::class,
		'Download' => File::class,
		'Personbild' => Image::class,
		'Logo' => Image::class
	];

	private static $owns = [
		'Download',
		'Personbild',
		'Logo'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		return $fields;
	}
}