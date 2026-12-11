<?php


use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\DropdownField;

/**
 * Class Location
 */
class Location extends DataObject
{
	private static $table_name = 'Location';

    private static $default_sort = "Title";
	
	private static $db = [
		'Title' => 'Varchar(100)',
		'City' => 'Varchar(100)',
		'Postcode' => 'Varchar(20)',
		'Address' => 'Varchar(100)',
		'Telephone' => 'Varchar(100)',
		'AdditionalAddress' => 'Varchar(100)',
		'Fax' => 'Varchar(100)',
		'Mail' => 'Varchar(100)',
		'Text' => 'Text',
		'PinColor' => 'Enum("00E64D,FDF569,6991FD,EA4335", "EA4335")'
	];

	private static $has_one = [
		//'LocationPage' => LocationPage::class,
		'LocationMapImage' => Image::class
	];

	private static $has_many = [
		'LocationOffice' => LocationOffice::class
	];

	private static $owns = [
		'LocationMapImage'
	];


	// german labels
	private static $field_labels = [
		'Title' => 'Titel',
		'City' => 'Stadt',
		'Postcode' => 'PLZ',
		'Address' => 'Strasse',
		'AdditionalAddress' => 'Adresszusatz',
		'Telephone' => 'Telefon',
		'Fax' => 'Fax',
		'Mail' => 'E-Mail',
		'Text' => 'Zusätzlicher Text',
		'PinColor' => 'Pin Farbe',
		'LocationMapImage' => 'Bild'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeByName([
			'Text',
		]);

		$fields->addFieldToTab("Root.Main", DropdownField::create("PinColor", "Category", ["00E64D" => "Co-Working Spaces", "FDF569"=>"Gründerzentren", "6991FD"=>"Beratungsbüros", "EA4335"=>"Other"] ));

		return $fields;
	}

	/**
	 * City without postal code (City field often contains "3100 St. Pölten")
	 */
	public function cityWithoutPostalCode(): string
	{
		if (!$this->Postcode) {
			return trim((string) $this->City);
		}
		return trim(str_replace((string) $this->Postcode, '', (string) $this->City));
	}
}
