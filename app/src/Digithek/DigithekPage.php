<?php

namespace {

	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

	class DigithekPage extends Page {

		private static $table_name = 'DigithekPage';

        private static $db = [];

		private static $has_many = [
			'DigithekCategory' => DigithekCategory::class
		];

		public function getCMSFields() {
			$fields = parent::getCMSFields();

			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));
			//$config->getComponentByType('GridFieldPaginator')->setItemsPerPage(50);

			$gridField = GridField::create('DigithekCategory', 'Category', $this->DigithekCategory(), $config);
			$fields->addFieldToTab("Root.Category", $gridField);

			return $fields;
		}
	}

}