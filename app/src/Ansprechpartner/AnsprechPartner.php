<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\ORM\FieldType\DBField;

class AnsprechPartner extends DataObject {

	private static $table_name = 'AnsprechPartner';

    private static $default_sort = "KontaktSort"; 

	private static $db = [
		'systemuserid' => 'Varchar(50)', // Dynamics User ID
		'PreTitle' => 'Varchar',
		'Name' => 'Varchar',
		'Surname' => 'Varchar',
		'PostTitle' => 'Varchar',
		'Telephone' => 'Varchar(100)',
		'Mobil' => 'Varchar(20)',
		'Email' => 'Varchar(100)',
		'SubPosition' => 'Varchar(100)',
		'KontaktPosition' => "Varchar(100)",
		'SubPosition_en' => 'Varchar(100)',
		'KontaktPosition_en' => "Varchar(100)",
		'KontaktSort' => 'Int',
		'ShowInTeam' => 'Boolean',
		'SortManual' => 'Int',
		'LastName' => 'Varchar',
		'LinkedIn' => 'Varchar(200)'
	];

	private static $has_one = [
		'Picture' => Image::class,
		'Position' => AnsprechPartnerPosition::class,
		'AdditionalPosition' => AnsprechPartnerPosition::class
	];

	private static $has_many = [
		/*'ContactPersonWidget' => 'ContactPersonWidget'*/
	];

	private static $belongs_many_many = [
		/*'KontaktBezirk' => 'KontaktBezirk'*/
	];

	private static $owns = [
		'Picture'
	];


	public function getCMSFields() {
	  	$fields = parent::getCMSFields();

	  	$remove = [
	  		'SubPosition_en',
	  		'KontaktPosition_en',
			'LastName',
			'systemuserid'
	  	];

	  	$fields->removeFieldsFromTab("Root.Main", $remove);

	  	//$myUpload = new UploadField("Picture", _t("SiteTree.HEADERIMAGE", "Bild"));
		//$myUpload->setFolderName("/Uploads/ContactPerson/");

		/*$myPos = array();
		if ($myPositionen = AnsprechPartnerPosition::get()->sort("Title")) {
			$myPos = $myPositionen->Map("ID", "Title");
		}

	  	return new FieldList(
	  		new DropdownField("PositionID", "Position", $myPos),
	  		new TextField("SubPosition",_t("AnsprechPartner.SUBPOSITION","Subposition")),
	  		new TextField("SubPosition_en",_t("AnsprechPartner.SUBPOSITIONEN","Subposition (eng.)")),
	  		//new TextField("KontaktPosition",_t("AnsprechPartner.KONTAKTPOSITION","Position auf der Kontaktseite")),
	  		new TextField('KontaktPosition', 'Position auf der Kontaktseite:'),
	  		new TextField('KontaktPosition_en', 'Position auf der Kontaktseite (eng.):'),
	  		new TextField("KontaktSort",_t("AnsprechPartner.KONTAKTSORT","Reihenfolge auf der Kontaktseite")),
	  		new CheckboxField("ShowInTeam", _t("AnsprechPartner.SHOWINTEAM", "Show in team")),
	  		new TextField("SortManual",_t("AnsprechPartner.OVERSORT","Reihenfolge auf der Team (default by LastName)")),
			new TextField("Name", _t("AnsprechPartner.NAME", "Name")),
			new TextField("LastName", _t("AnsprechPartner.LASTNAME", "Last Name (only for team order)")),
			new TextField("Telephone",_t("AnsprechPartner.TELEPHONE","Telefon")),
			new TextField("Mobil",_t("AnsprechPartner.MOBILE","Mobil")),
			new TextField("Email",_t("AnsprechPartner.EMAIL","E-Mail")),
			new TextField("LinkedIn",_t("AnsprechPartner.LinkedIn","LinkedIn")),
			//new TextField("Position",_t("AnsprechPartner.POSITION","Zust&auml;ndigkeit (kontakt seite)")),
			$myUpload
		);*/

		$fields->addFieldToTab("Root.Main", $myUplaod = UploadField::create("Picture"));

        $myUplaod->setFolderName("Uploads/ContactPerson");

		/* rename fields */
		$fields->renameField("KontaktSort", 'Sortierung in "Kontakt"');
		$fields->renameField("SortManual", 'Sortierung in "Über uns/Abteilung"');
		$fields->renameField("PreTitle", 'Titel vorangestellt');
		$fields->renameField("Name", 'Vorname');
		$fields->renameField("Surname", 'Nachname');
		$fields->renameField("PostTitle", 'Titel nachgestellt');
		$fields->renameField("Telephone", 'Telefon');
		$fields->renameField("SubPosition", 'Funktion');
		$fields->renameField("KontaktPosition", "Zusätzliche Funktion");
		$fields->renameField("PositionID", 'Abteilung');
		$fields->renameField('AdditionalPositionID', 'Zusätzliche Abteilung');

	  	return $fields;
	}

	private static $summary_fields = [
		'getThumbnail' => 'Bild',
		'htmlName' => 'Name',
		'Telephone' => 'Telefon',
		'Mobil' => 'Mobil',
		'Email' => 'E-Mail',
		//'systemuserid' => 'Dynamics User ID'
	];

	public function getThumbnail() { 
		return $this->Picture()->CMSThumbnail(); 
	}

	public function getTitleFirstLetter() {
		if ($this->Surname != "") {
			return $this->Surname[0];
		} else {
			return " ";
		}

		/*$what = ["Mag. ", "Ing. ", "(FH) "];
		$myName = str_replace($what, "", $this->Name);
        return $myName[0];*/
    }

    public function fullName() {
    	$myName = "";
    	if ($this->PreTitle != "") {
    		$myName = $this->PreTitle." ";
    	}

    	$myName .= $this->Name." ".$this->Surname;

    	if ($this->PostTitle != "") {
    		$myName .= ", ".$this->PostTitle;
    	}

    	return $myName;
    }

    public function Title() {
    	return $this->fullName();
    }

    public function htmlName() {
    	return DBField::create_field("HTMLFragment", $this->fullName() );
    }

	public function getTelephoneStriped() {
		//return str_replace(" ", "", $this->Telephone);
		return preg_replace( '/[^0-9]/', '', $this->Telephone);
	}

}
