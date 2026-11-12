<?php


namespace {
	use SilverStripe\Forms\TextField;
	use SilverStripe\ORM\FieldType\DBField;
	

	class SeminarHolder extends Page {

		private static $table_name = 'SeminarHolder';

        private static $allowed_children = [
			'SeminarHolder', 'SeminarPage'
		];

		private static $db = [
			'ContentTitle' => 'Varchar',
			'ContentSubtitle' => 'Varchar'
		];

		private static $has_many = [
		];

		private static $has_one = [
		];

		private static $owns = [
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");
			$fields->removeFieldFromTab("Root.Main", "Content");

			//$fields->removeFieldFromTab("Root", "Header");
			$fields->removeFieldFromTab("Root", "Widgets");

			$fields->removeFieldFromTab('Root.Main', 'TwoColumns');

			$fields->addFieldsToTab("Root.Main", [
				TextField::create("ContentTitle"),
				TextField::create("ContentSubtitle")
			]);



			return $fields; 
		}

		public function getGermanMonth($title=1) {
			$what = ["January", "February", "March", "May", "June", "July", "October", "December"];
			$with = ["Januar", "Februar", "M&auml;rz", "Mai", "Juni", "Juli", "Oktober", "Dezember"];
			return DBField::create_field("HTMLFragment", str_replace($what, $with, $title) );
	    }

	}
	
}
