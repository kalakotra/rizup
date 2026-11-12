<?php


namespace {
	use SilverStripe\Assets\Image;
	use SilverStripe\AssetAdmin\Forms\UploadField;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

	class AnchoredPage extends Page {

		private static $table_name = 'AnchoredPage';

        private static $db = [
			'CenterTitle' => 'Boolean'
		];

		private static $has_many = [
			'PageAnchor' => PageAnchor::class
		];

		private static $has_one = [
			'Picture' => Image::class
		];

		private static $owns = [
			'Picture'
		];

		private static $cascade_duplicates = [
			'PageAnchor',
			'Picture'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");
			$fields->removeFieldFromTab("Root.Main", "Content");

			$fields->addFieldToTab("Root."._t("AnchoredPage.PICTURE", "Picture"), 
				$myUpload = UploadField::create("Picture", _t("AnchoredPage.PICTURE", "Picture"))
			);
			$myUpload->setFolderName("/Uploads/AnchorPage/".$this->ID);



			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('PageAnchors', 'Anchors', $this->PageAnchor(), $config);
			$fields->addFieldToTab("Root.Main", $gridField);

			//$fields->removeFieldFromTab("Root", "Header");

			$fields->removeFieldFromTab('Root.Main', 'TwoColumns');
			//$fields->removeFieldFromTab('Root.Main', 'Content');

			//$fields->addFieldToTab("Root.Main", CheckboxField::create("CenterTitle"), "Content");



			return $fields; 
		}

	}
	
}
