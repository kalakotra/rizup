<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class PartnerCategory extends DataObject {

	private static $table_name = 'PartnerCategory';

    private static $db = [
		'Title' => 'Varchar(255)',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'PartnerPage' => PartnerPage::class
	];

	private static $has_many = [
		'Partner' => Partner::class
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		if ($this->ID > 0) {
			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('Partner', 'Partner', $this->Partner(), $config);
			$fields->addFieldToTab("Root.Partner", $gridField);
		}

		return $fields;
	}
}
