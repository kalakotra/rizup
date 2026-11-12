<?php

namespace {
	use SilverStripe\Forms\CheckboxSetField;

	class LocationPage extends AnchoredPage {

		private static $table_name = 'LocationPage';

        private static $db = [
			'LocTitle' => 'Varchar(100)',
			'LocCity' => 'Varchar(100)',
			'LocAddress' => 'Varchar(100)',
			'LocTelephone' => 'Varchar(100)',
			'LocFax' => 'Varchar(100)',
			'LocMail' => 'Varchar(100)',

			'ContactTitle' => 'Varchar(100)',
			'ContactLink' => 'Varchar(100)',

			'ContactText' => 'Varchar(255)',
			'FreeRentHide' => 'Boolean'
		];

		private static $has_one = [];

		private static $has_many = [
			'LocationImage' => LocationImage::class

		];


		private static $many_many = [
			'Location' => Location::class
		];


		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			/*$fields->addFieldsToTab("Root."._t("LocationPage.TabLocationContact", "Kontakt Daten"), [
				TextField::create("LocTitle", _t("LocationPage.TITLE", "Titel")),
				TextField::create("LocCity", _t("LocationPage.CITY", "PLZ / Ort")),
				TextField::create("LocAddress", _t("LocationPage.ADDRESS", "Adress / Nr")),
				TextField::create("LocTelephone", _t("LocationPage.TELEPHONE", "Telefon")),
				TextField::create("LocFax", _t("LocationPage.FAX", "FAX")),
				TextField::create("LocMail", _t("LocationPage.MAIL", "Kontakt E-Mail"))
			]);*/

			if ($this->ID > 0) {

				/*$gridConfig = GridFieldConfig_RecordEditor::create();
	        	$gridConfig->addComponent(GridFieldOrderableRows::create());
				$gridField = new GridField('LocationImages', 'LocationImage', LocationImage::get()->where("LocationPageID='".$this->ID."'"), $gridConfig);

				$fields->addFieldsToTab("Root."._t("LocationPage.FREEPLACETABTITLE", "Freie Mietflächen"), [
					CheckboxField::create("FreeRentHide", _t("LocationPage.HIDEHOX", "Hide free location box")),
					TextField::create("ContactTitle", _t("LocationPage.LINKTITLE", "Link Title")),
					TextField::create("ContactLink", _t("LocationPage.LINK", "Link URL")),
					TextField::create("ContactText", _t("LocationPage.LINKTEXT", "Description")),
					$gridField
				]);*/

				$fields->addFieldToTab("Root.Locations", CheckboxsetField::create("Location", "Location", Location::get()->map()) );
			}

			return $fields; 
		}


	}


}
