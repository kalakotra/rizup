<?php

namespace {

	use SilverStripe\Assets\Image;
	use SilverStripe\AssetAdmin\Forms\UploadField;

	class GalleryHolder extends Page {

		private static $table_name = 'GalleryHolder';

        private static $allowed_children = ["GalleryHolder", "GalleryPage"];

		private static $has_one = [
			'PreviewImage' => Image::class
		];

		private static $owns = [
			'PreviewImage'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root.Main", "Content");
			$fields->removeFieldFromTab("Root", "Widgets");

			$fields->addFieldToTab("Root.Main", UploadField::create("PreviewImage"));


			return $fields; 
		}

	}

}