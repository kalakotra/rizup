<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldToolbarHeader;
use SilverStripe\Forms\GridField\GridFieldButtonRow;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
use Symbiote\GridFieldExtensions\GridFieldAddNewInlineButton;
use Symbiote\GridFieldExtensions\GridFieldEditableColumns;
use Symbiote\GridFieldExtensions\GridFieldTitleHeader;

class DigithekCategory extends DataObject {

	private static $table_name = 'DigithekCategory';

    private static $default_sort = "Sort";

	private static $plural_name = "Categories";
    
	private static $singular_name = "Category";

	private static $db = [
		'Title' =>  'Varchar(255)',
		'Sort' => 'Int'
	];

	private static $has_one = [
		'DigithekPage' => DigithekPage::class
	];

	private static $has_many = [
		'Digithek' => Digithek::class
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeFieldFromTab("Root.Main", "Sort");

		if ($this->ID > 0) {
			//$gridConfig = GridFieldConfig_RecordEditor::create();
			$gridConfig = GridFieldConfig::create()
		        ->addComponent(GridFieldButtonRow::create('before'))
				->addComponent(GridFieldToolbarHeader::create())
				->addComponent(GridFieldTitleHeader::create())
				->addComponent(GridFieldEditableColumns::create())
				->addComponent(GridFieldDeleteAction::create())
				->addComponent(GridFieldAddNewInlineButton::create())
				->addComponent(GridFieldOrderableRows::create("Sort"));

		    $gridField = GridField::create("Digithek", "Digithek link", $this->Digithek(), $gridConfig);

		    $fields->addFieldToTab("Root.Main", $gridField);
		}

		return $fields;
	}
}
