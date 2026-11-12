<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldToolbarHeader;
use SilverStripe\Forms\GridField\GridFieldButtonRow;
use Symbiote\GridFieldExtensions\GridFieldAddNewInlineButton;
use Symbiote\GridFieldExtensions\GridFieldEditableColumns;
use Symbiote\GridFieldExtensions\GridFieldTitleHeader;

class StandortGroup extends DataObject {

	private static $table_name = 'StandortGroup';

    private static $default_sort = "Sort";

	private static $plural_name = "Office groups";
    
	private static $singular_name = "Office group";

	private static $db = [
		'Invisible' => 'Boolean',
		'PinColor' => 'Enum("Blue,Yellow,Green","Blue")',
		'Title' => 'Varchar(100)',
		'Text' => 'Text',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'StandortPage' => StandortPage::class
	];

	private static $has_many = [
		'Standort' => Standort::class
	];


	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");
		$fields->removeFieldFromTab("Root", "Standort");

		if ($this->ID > 0) {
			//$gridConfig = GridFieldConfig_RecordEditor::create();
			$gridConfig = GridFieldConfig::create()
		        ->addComponent(GridFieldButtonRow::create('before'))
				->addComponent(GridFieldToolbarHeader::create())
				->addComponent(GridFieldTitleHeader::create())
				->addComponent(GridFieldEditableColumns::create())
				->addComponent(GridFieldDeleteAction::create())
				->addComponent(GridFieldAddNewInlineButton::create());

		    $gridField = GridField::create("Standort", "Office link", $this->Standort(), $gridConfig);

		    $fields->addFieldToTab("Root.Main", $gridField);
		}

		return $fields;
	}

	public function myColor() {
		switch ($this->PinColor) {
			case 'Blue':
				return "6991fd";
			
			case 'Yellow':
				return "fdf569";
			
			case 'Green':
				return "00e64d";
			
			default:
				// code...
				break;
		}
        return null;
	}

}
