<?php

namespace {
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

	class PartnerPage extends Page {

		private static $table_name = 'PartnerPage';

        private static $db = [];

		private static $has_one = [];

		private static $has_many = [
			'PartnerCategory' => 'PartnerCategory'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			//$fields->removeFieldFromTab('Root.Main', 'Content');
			$fields->removeFieldFromTab("Root", "Header");
			$fields->removeFieldFromTab("Root", "Widgets");


			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('PartnerCategory', 'PartnerCategory', $this->PartnerCategory(), $config);
			$fields->addFieldToTab("Root.Partner", $gridField);


			return $fields; 
		}

	}

}
