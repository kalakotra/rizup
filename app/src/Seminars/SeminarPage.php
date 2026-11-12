<?php


namespace {
	use Dom\Text;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use SilverStripe\Forms\TextField;

	class SeminarPage extends Page {

		private static $table_name = 'SeminarPage';

        private static $db = [
			'DynamicsEventTypeID' => 'Varchar(255)' // event[go_eventtypeid][go_eventtypeid]
		];

		private static $has_many = [
			'SeminarTermin' => SeminarTermin::class
		];

		private static $has_one = [
		];

		private static $owns = [
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->addFieldsToTab('Root.Main', [
			    TextField::create('DynamicsEventTypeID', 'Dynamics Event Type ID')
			]);

			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");
			//$fields->removeFieldFromTab("Root.Main", "Content");

			//$fields->removeFieldFromTab("Root", "Header");
			//$fields->removeFieldFromTab("Root", "Widgets");

			$fields->removeFieldFromTab('Root.Main', 'TwoColumns');

			/*$fields->addFieldsToTab("Root.Main", [
				TextField::create("ContentTitle"),
				TextField::create("ContentSubtitle")
			]);*/

			$config = GridFieldConfig_RecordEditor::create();
			$gridField = GridField::create('SeminarTermin', 'SeminarTermin', $this->SeminarTermin()->sort("Datum DESC"), $config);
			$fields->addFieldToTab("Root.Termin", $gridField);

			return $fields; 
		}

	}
	
}
