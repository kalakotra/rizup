<?php


namespace {
	use SilverStripe\Forms\CheckboxsetField;

	/**
	 * AnfahrtHolder Class
	 */
	class AnfahrtHolder extends Page
	{
		private static $table_name = 'AnfahrtHolder';

        private static $has_many = [];

		private static $many_many = [
			'Location' => Location::class
		];

		public function getCMSFields() {
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root.Main", "Content");

			$fields->addFieldToTab("Root.Locations", CheckboxsetField::create("Location", "Location", Location::get()->map()) );

			return $fields;
		}
		
	}


}