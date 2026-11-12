<?php

namespace {
	use SilverStripe\Forms\CheckboxField;
	use SilverStripe\Forms\TextField;

	class LocationHolder extends Page {

		private static $table_name = 'LocationHolder';

        private static $db = [
			'SideShow' => 'Boolean',
			'SideTitle' => 'Text',
			'SideText' => 'Text',
			'SideLink' => 'Varchar(255)'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->addFieldsToTab("Root.SideBox", [
				CheckboxField::create("SideShow", _t("LocationHolder.SHOWBOX", "SideBox zeigen")),
				TextField::create("SideTitle", _t("LocationHolder.SIDETITLE", "Titel")),
				TextField::create("SideText", _t("LocationHolder.SIDETEXT", "Text")),
				TextField::create("SideLink", _t("LocationHolder.SIDELINK", "Link"))
			]);

			return $fields; 
		}

	}

}
