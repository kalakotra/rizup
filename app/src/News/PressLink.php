<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\File;
use SilverStripe\ORM\FieldType\DBField;

class PressLink extends DataObject {

	private static $table_name = 'PressLink';

    private static $default_sort = "Datum DESC";

	private static $db = [
		'Title' => 'Varchar',
		'Datum' => 'Date',
		'ExternalLink' => 'Varchar',
		'ZeigenVon' => 'Date',
		'ZeigenBis' => 'Date',
		'FotosCaption' => 'Varchar'
	];

	private static $has_one = [
		'PressPage' => PressPage::class,
		'PDF' => File::class,
		'FotoDownload' => File::class
	];

	private static $owns = [
		'PDF',
		'FotoDownload'
	];

	private static $summary_fields = [
		'Title' => 'Title',
		'previewDate' => 'Date'
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		//$fields->fieldByName("PressPage")->setDisabled(true);
		$fields->removeFieldFromTab("Root.Main", "PressPageID");

		/*$fields->addFieldToTab("Root.Main", new HiddenField("PressPageID", "PressPageID", Controller::curr()->CurrentPageID()));
		$fields->addFieldToTab("Root.Main", new TextField("ExternalLink"));
		$fields->removeFieldFromTab("Root", "PDF");	

		$fields->addFieldToTab("Root.Main", new DateField("ZeigenVon"));
		$fields->addFieldToTab("Root.Main", new DateField("ZeigenBis"));

		if ($this->ID > 0) {
		$fields->addFieldToTab("Root.Main", 
		$myUpload = new UploadField("PDF", _t("PressLink.PDF", "PDF"))
		);
		$myUpload->setFolderName("/Uploads/PDF/".$this->ID);
		$myUpload->setAllowedExtensions(array("pdf"));

		$fields->addFieldToTab("Root.Main", new TextField("FotosCaption"));
		$fields->addFieldToTab("Root.Main", 
		$fotoUpload = new UploadField("FotoDownload", _t("PressLink.FotoDownload", "Presse Download (einzelnes jpg oder gezippte mehrere Fotos)"))
		);
		$fotoUpload->setFolderName("/Uploads/Pressefotos/".$this->ID);
		}*/

		return $fields;
	}

	public function myMonth() {
		if (date("n", strtotime($this->Datum)) == 1) {
            return "Jan";
        } elseif (date("n", strtotime($this->Datum)) == 2) {
            return "Feb";
        } elseif (date("n", strtotime($this->Datum)) == 3) {
            return "Mar";
        } elseif (date("n", strtotime($this->Datum)) == 4) {
            return "Apr";
        } elseif (date("n", strtotime($this->Datum)) == 5) {
            return "Mai";
        } elseif (date("n", strtotime($this->Datum)) == 6) {
            return "Jun";
        } elseif (date("n", strtotime($this->Datum)) == 7) {
            return "Jul";
        } elseif (date("n", strtotime($this->Datum)) == 8) {
            return "Aug";
        } elseif (date("n", strtotime($this->Datum)) == 9) {
            return "Sep";
        } elseif (date("n", strtotime($this->Datum)) == 10) {
            return "Okt";
        } elseif (date("n", strtotime($this->Datum)) == 11) {
            return "Nov";
        } elseif (date("n", strtotime($this->Datum)) == 12) {
            return "Dez";
        }
        return null;
	}

	public function previewDate() {
		return DBField::create_field("Date", date("d.m.Y", strtotime($this->Datum)) );
	}

	public function previewDate_Year() {
		return date("Y", strtotime($this->Datum));
    }

}
