<?php

namespace {

	use SilverStripe\Forms\TreeDropdownField;
	use SilverStripe\Assets\Folder;
	use SilverStripe\Assets\Image;
	use SilverStripe\AssetAdmin\Forms\UploadField;

	class GalleryPage extends Page {

		private static $table_name = 'GalleryPage';

        private static $can_be_root = false;

		private static $db = [];

		private static $has_one = [
			'GalleryFolder' => Folder::class,
			'PreviewImage' => Image::class
		];

		private static $owns = [
			'PreviewImage',
			'GalleryFolder'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root", "Header");
			$fields->removeFieldFromTab("Root.Main", "Content");
			$fields->removeByName("Widgets");

			$fields->addFieldsToTab("Root.Main", [
				UploadField::create("PreviewImage"),
				TreeDropdownField::create("GalleryFolderID", "GalleryFolder", Folder::class)
			]);

			return $fields; 
		}

	}
}
