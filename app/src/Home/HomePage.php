<?php

namespace {

use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
	use SilverStripe\Forms\TextField;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

	class HomePage extends Page {

		private static $table_name = 'HomePage';

        private static $db = [
			'YellowBoxTitle' => 'Varchar',
			'YellowBoxSubtitle' => 'Varchar',
			'YellowBoxNumber1' => 'Varchar',
			'YellowBoxNumber1Title' => 'Varchar',
			'YellowBoxNumber2' => 'Varchar',
			'YellowBoxNumber2Title' => 'Varchar',
			'YellowBoxNumber3' => 'Varchar',
			'YellowBoxNumber3Title' => 'Varchar',

			'YellowBox2Text' => 'HTMLText',
			'YellowBox2Signature1Title' => 'Varchar',
			'YellowBox2Signature1Subtitle' => 'Varchar',
			'YellowBox2Signature2Title' => 'Varchar',
			'YellowBox2Signature2Subtitle' => 'Varchar'
		];

		private static $has_one = [
			'YellowBox2Image1' => Image::class,
			'YellowBox2Signature1' => Image::class,
			'YellowBox2Image2' => Image::class,
			'YellowBox2Signature2' => Image::class
		];

		private static $has_many = [
			'HomeTeaser' => HomeTeaser::class,
			'HomeSlide' => HomeSlide::class
		];

		private static $owns = [
			'YellowBox2Image1',
			'YellowBox2Signature1',
			'YellowBox2Image2',
			'YellowBox2Signature2'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root.Main", "Content");
			$fields->removeFieldFromTab("Root", "Widgets");
			$fields->removeFieldFromTab("Root", "Header");

			/*$fields->addFieldsToTab("Root.Main", [
				DropdownField::create("PressYear", "Year", $myYears),
				CheckboxField::create("ShowOlderTo", "Show older article to")
			]);*/

			$config = GridFieldConfig_RecordEditor::create();
			$config->addComponent(GridFieldOrderableRows::create("Sort"));

			$gridField = GridField::create('HomeSlide', 'HomeSlide', $this->HomeSlide(), $config);
			$fields->addFieldToTab("Root.Slider", $gridField);

			$config = GridFieldConfig_RecordEditor::create();
			$config->addComponent(GridFieldOrderableRows::create("Sort"));

			$gridField = GridField::create('HomeTeaser', 'HomeTeaser', $this->HomeTeaser(), $config);
			$fields->addFieldToTab("Root.Teaser", $gridField);

			$fields->addFieldsToTab("Root.YellowBox", [
				TextField::create("YellowBoxTitle"),
				TextField::create("YellowBoxSubtitle"),
				TextField::create("YellowBoxNumber1"),
				TextField::create("YellowBoxNumber1Title"),
				TextField::create("YellowBoxNumber2"),
				TextField::create("YellowBoxNumber2Title"),
				TextField::create("YellowBoxNumber3"),
				TextField::create("YellowBoxNumber3Title")
			]);

			$fields->addFieldsToTab("Root.YellowBox2", [
				HTMLEditorField::create("YellowBox2Text", "Text"),
				$uploadField = UploadField::create("YellowBox2Image1", "Image 1"),
				$uploadField = UploadField::create("YellowBox2Signature1", "Signature 1"),
				TextField::create("YellowBox2Signature1Title", "Signature 1 Title"),
				TextField::create("YellowBox2Signature1Subtitle", "Signature 1 Subtitle"),
				$uploadField = UploadField::create("YellowBox2Image2", "Image 2"),
				$uploadField = UploadField::create("YellowBox2Signature2", "Signature 2"),
				TextField::create("YellowBox2Signature2Title", "Signature 2 Title"),
				TextField::create("YellowBox2Signature2Subtitle", "Signature 2 Subtitle")
			]);

			return $fields; 
		}

	}
}
