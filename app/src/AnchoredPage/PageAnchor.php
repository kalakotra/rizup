<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\CheckboxField;
use Bummzack\SortableFile\Forms\SortableUploadField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class PageAnchor extends DataObject {

	private static $table_name = 'PageAnchor';

    private static $default_sort = "Sort";

	private static $db = [
		'SubAnchor' => 'Boolean',
		'Title' => 'Varchar(100)',
		'Text' => 'HTMLText',
		'ShowTeam' => 'Boolean',
		'ShowMap' => 'Boolean',
		'ShowLocationsMap' => 'Boolean',
		'Address' => 'Varchar(100)',
		'City' => 'Varchar(100)',
		'Sort' => 'Int',
		'SortMieterByTitle' => 'Boolean',
	];

	private static $has_one = [
		'AnchoredPage' => AnchoredPage::class
	];

	private static $has_many = [
		'Mieter' => Mieter::class,
		'Sponsor' => Sponsor::class,
		'Participant' => Participant::class
	];

	private static $many_many = [
		'Image' => Image::class
	];

	private static $many_many_extraFields = [
		'Image' => ["SortOrder" => "Int"]
	];

	public static $owns = [
		'Image'
	];

	private static $cascade_duplicates = [
		'Mieter',
		'Sponsor',
		'Participant',
		'Image'
	];


	public function getCMSFields() {
		$fields = parent::getCMSFields();

		//$fields->removeFieldFromTab("Root.Main", "Sort");
		//$fields->removeFieldFromTab("Root.Main", "ShowLocationsMap");
		$fields->removeFieldsFromTab("Root.Main", [
			'Sort',
			'ShowLocationsMap',
			'ShowMap',
			'Address',
			'City',
			'ShowTeam'
		]);

		//$fields->addFieldToTab("Root.Main", CheckboxField::create("ShowTeam", _t("PageAnchors.SHOWTEAM", "Show team")));

		$fields->removeFieldFromTab("Root", "Image");	


		if ($this->ID > 0) {

			$fields->addFieldToTab("Root.Gallery", 
				$myUpload = SortableUploadField::create("Image", _t("QuoteAdmin.QUOTEPICTURE", "Picture"))
			);
			$myUpload->setFolderName("/Uploads/Anchor/".$this->ID);

			$myconfig = GridFieldConfig_RecordEditor::create();
			if ($this->SortMieterByTitle == 1) {
				$myMieters = $this->Mieter()->sort("Title");
			} else {
				$myMieters = $this->Mieter()->sort("Sort");
				$myconfig->addComponent(GridFieldOrderableRows::create('Sort'));
			}

			//$myconfig->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('Mieter', 'Mieter', $myMieters, $myconfig);

			$fields->removeFieldFromTab("Root.Mieter", "Mieter");
			$fields->addFieldsToTab("Root.Mieter", [
				CheckboxField::create('SortMieterByTitle', _t("PageAnchors.SORTBYTITLE", "Sort by title")),
				$gridField
			]);


			$myconfig = GridFieldConfig_RecordEditor::create(); 
			$myconfig->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('Sponsor', 'Sponsor', $this->Sponsor(), $myconfig);
			$fields->addFieldToTab("Root.Sponsor", $gridField);

			$myconfig = GridFieldConfig_RecordEditor::create(); 
			$myconfig->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('Participant', 'Participant', $this->Participant(), $myconfig);
			$fields->addFieldToTab("Root.Participant", $gridField);
		} else {
			$fields->removeFieldFromTab("Root", "Mieter");
			$fields->removeFieldFromTab("Root", "Sponsor");
			$fields->removeFieldFromTab("Root", "Participant");
		}

		/*$fields->addFieldsToTab("Root.Map", [
			CheckboxField::create("ShowMap", _t("PageAnchors.SHOWMAP", "Show map")),
			TextField::create("Address", _t("PageAnchors.ADDRESS", "Addresse")),
			TextField::create("City", _t("PageAnchors.CITY", "Standort"))
		]);*/



	  	return $fields;
	}

	protected function onAfterWrite() {
        parent::onAfterWrite();
        $img = $this->Image();
        if ($img && $img->exists()) {
            foreach ($img as $value) {
	        	$value->publishRecursive();
	        }
        }
    }

    public function getFilteredSponsor() {
		//echo $mySponsor->sql();
		return $this->Sponsor()->where("ShowFrom<=NOW() AND ShowTo>=NOW()");
	}

	public function getSortedMieter() {
		if ($this->SortMieterByTitle == 1) {
			return $this->Mieter()->sort("Title");
		} else {
			return $this->Mieter()->sort("Sort");
		}
	}

	/*protected function onAfterWrite() {
		parent::onAfterWrite();
		if ($this->Sort == 0) {
			DB::query("UPDATE PageAnchors SET Sort='".$this->ID."' WHERE ID='".$this->ID."'");
		}

	}

	public function getTeam() {
		return AnsprechPartnerPosition::get();
	}





	public function getAllLocations() {
		return Location::get();
	}*/

}
