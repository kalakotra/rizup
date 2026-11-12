<?php

namespace {

	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

	class VideoPage extends Page {

		private static $table_name = 'VideoPage';

        private static $db = [];

		private static $has_many = [
			'Video' => Video::class
		];

		public function getCMSFields() {
			$fields = parent::getCMSFields();

			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('Video', 'Video', $this->Video(), $config);
			$fields->addFieldToTab("Root.Videos", $gridField);

			return $fields;
		}
	}

}