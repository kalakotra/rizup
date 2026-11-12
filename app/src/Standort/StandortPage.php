<?php

namespace {
	use SilverStripe\Forms\TextField;
	use SilverStripe\Forms\CheckboxField;
	use SilverStripe\Forms\CheckboxSetField;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
	use SilverStripe\Assets\Image;
    use SilverStripe\AssetAdmin\Forms\UploadField;

	class StandortPage extends Page {

		private static $table_name = 'StandortPage';

        private static $plural_name = "Office-Rent Pages";
        
		private static $singular_name = "Office-Rent Page";

		private static $db = [
			'SideBoxTitle' => 'Varchar(250)',
			'SideBoxLink' => 'Varchar(250)',
			'SideBoxLinkNewWindow' => 'Boolean'
		];

		private static $has_one = [
			'SideBoxImage' => Image::class
		];

		private static $has_many = [
			'StandortGroup' => StandortGroup::class
		];

		private static $many_many = [
			'Location' => Location::class
		];

		private static $owns = [
			'SideBoxImage'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab('Root.Main', 'Content');
			$fields->removeFieldFromTab("Root", "Widgets");


			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('StandortGroup', 'Office group', $this->StandortGroup(), $config);
			$fields->addFieldToTab("Root.RentLocations", $gridField);

			$fields->addFieldToTab("Root.Locations", CheckboxSetField::create("Location", "Locations", Location::get()->map() ));

			$fields->addFieldsToTab("Root.SideBox", [
				CheckboxField::create("SideBoxLinkNewWindow", "Open in new window"),
				TextField::create("SideBoxTitle", "Title"),
				TextField::create("SideBoxLink", "Link"),
				UploadField::create("SideBoxImage", "Image")
			]);
			
			    
			return $fields; 
		}

	}

}
