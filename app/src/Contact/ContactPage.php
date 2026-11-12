<?php

namespace {
	use SilverStripe\Forms\TextField;
	use SilverStripe\Forms\HTMLEditor\HTMLEditorField;

	class ContactPage extends Page {

		private static $table_name = 'ContactPage';

        private static $db = [
			'FormularTitle' => 'Varchar',
			'FormularText' => 'Varchar',
			'ContactEmail' => 'Varchar(100)',

	        'LandPlanTitle' => 'Varchar(255)',
	        'LandPlanText' => 'Text',

	        'TextAfterFormular' => 'HTMLText'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root", "Widgets");
			$fields->removeFieldFromTab("Root.Main", "Content");
			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");

			$fields->addFieldsToTab("Root.Options", [
				TextField::create("FormularTitle"),
	        	TextField::create("FormularText"),
				TextField::create("ContactEmail"),
				HTMLEditorField::create("TextAfterFormular")->addExtraClass("stacked")
			]);

	        $fields->addFieldsToTab("Root.Header", [
	        	TextField::create("LandPlanTitle"),
	        	TextField::create("LandPlanText")
	        ]);

			return $fields; 
		}

	}
}

