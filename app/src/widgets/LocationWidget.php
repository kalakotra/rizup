<?php

use SilverStripe\Widgets\Model\Widget;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class LocationWidget extends Widget {

	private static $table_name = 'LocationWidget';

    private static $title = 'Standort';

	private static $cmsTitle = 'Standort';

	private static $description = 'Location details with Google map.';

	private static $db = [
		'WidgetTitle' => 'Varchar(100)',
		'LocationTitle' => 'Varchar(100)',
		'LocationCity' => 'Varchar(100)',
		'LocationAddress' => 'Varchar(100)',
		'LocationTelephone' => 'Varchar(100)',
		'LocationFax' => 'Varchar(100)',
		'LocationLongitude' => 'Varchar(100)',
		'LocationLatitude' => 'Varchar(100)',

		'GoogleMapsURL' => 'Varchar(250)',
		'CustomClass' => 'Varchar(100)'
	];


	public function getCMSFields() {
	  	return FieldList::create(
			TextField::create("WidgetTitle", _t("LocationWidget.TITLE", "Titel")),

			TextField::create("LocationTitle", _t("LocationWidget.LOCTITLE", "Standort")),
			TextField::create("LocationCity", _t("LocationWidget.TILE", "Stadt")),
			TextField::create("LocationAddress", _t("LocationWidget.TILE", "Strasse")),
			TextField::create("LocationAdditionalAddress", _t("LocationWidget.TILE", "Adresszusatz")),
			TextField::create("LocationTelephone", _t("LocationWidget.TILE", "Telefon")),
			TextField::create("LocationFax", _t("LocationWidget.TILE", "Fax")),

			TextField::create("GoogleMapsURL", _t("LocationWidget.TILE", "Google Maps URL")),
			TextField::create("CustomClass", _t("LocationWidget.TILE", "Custom CSS Class"))
		);
	}

}
