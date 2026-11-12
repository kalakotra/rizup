<?php

namespace {

	use SilverStripe\Forms\CheckboxField;
	use SilverStripe\Forms\DropdownField;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;

	class PressPage extends Page {

		private static $table_name = 'PressPage';

        private static $db = [
			'ShowOlderTo' => 'Boolean',
			'PressYear' => 'Int'
		];

		private static $has_one = [];

		private static $has_many = [
			'PressLink' => PressLink::class/*,
			'DownloadLink' => DownloadLink::class*/
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab('Root.Main', 'Content');
			$fields->removeFieldFromTab("Root", "Widgets");

			$myStart = date("Y");
			$myYears = [];
			while ($myStart >= "2011") {
				$myYears[$myStart] = $myStart;
				$myStart--;
			}

			$fields->addFieldsToTab("Root.Main", [
				DropdownField::create("PressYear", "Year", $myYears),
				CheckboxField::create("ShowOlderTo", "Show older article to")
			]);


			$config = GridFieldConfig_RecordEditor::create();
			$myPressLink = PressLink::get();
			if ($this->PressYear > 2010) {
				if ($this->ShowOlderTo) {
					$myPressLink = $myPressLink->where("Datum<='".$this->PressYear."-12-31'");
				} else {
					$myPressLink = $myPressLink->where("Datum>='".$this->PressYear."-01-01' AND Datum<='".$this->PressYear."-12-31'");
				}
			}

			$gridField = GridField::create('PressLink', 'PressLink', $myPressLink, $config);
			$fields->addFieldToTab("Root.PressLink", $gridField);

			/*$config = GridFieldConfig_RecordEditor::create();
			$gridField = new GridField('DownloadLink', 'DownloadLink', DownloadLink::get()->where("PressPageID='".$this->ID."'"), $config);
			$fields->addFieldToTab("Root.DownloadLink", $gridField);*/

			return $fields; 
		}

	}
}
