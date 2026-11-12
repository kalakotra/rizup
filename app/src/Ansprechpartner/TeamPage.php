<?php

namespace {
	use SilverStripe\Forms\TextField;

	class TeamPage extends Page {

		private static $table_name = 'TeamPage';

        private static $db = [
			'IndexTitle' => 'Varchar'
		];

		private static $has_one = [];

		private static $has_many = [
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->addFieldToTab("Root.Main", TextField::create("IndexTitle"), "Content");
			    
			return $fields; 
		}

	}
}

