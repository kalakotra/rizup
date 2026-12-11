<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\DropdownField;

class SeminarTermin extends DataObject {

	private static $table_name = 'SeminarTermin';

    private static $db = [
		'DynamicsEventTypeID' => 'Varchar(255)', // event[go_eventtypeid][go_eventtypeid]
		'DynamicsReadableID' => 'Varchar', // event[readableeventid]
		'DynamicsEventID' => 'Varchar', // event[msevtmgt_eventid]
		'DynamicsEventFormID' => 'Varchar', // event[_msevtmgt_marketingformid_value]
		'TerminType' => 'Varchar',
		'TerminTitle' => 'Varchar',
		'TerminStatus' => 'Varchar',
		'SeminarTitle' => 'Varchar',
		//'Datum' => 'Date',
		'Start' => 'Datetime',
		'Stop' => 'Datetime',
		//'DatumBis' => 'Date',
		'Semester' => 'Varchar',
		'AnzeigeAb' => 'Date',
		'AnsprechPartnerEmail' => 'Varchar',
		'Mitarbeiter1' => 'Varchar',
		'Mitarbeiter2' => 'Varchar',
		'Mitarbeiter3' => 'Varchar',
		'Trainer1' => 'Varchar',
		'Trainer2' => 'Varchar',
		'Bezeichnung' => 'Varchar',

		'TerminOrtName' => 'Varchar',
		'TerminStrasse' => 'Varchar',
		'TerminPLZ' => 'Varchar',
		'TerminOrt' => 'Varchar',
		'Zusatzinfo' => 'Text',
		'Finish' => 'Boolean',
		'ErrorDescription' => 'Text',
		'PolBezirk' => 'Text',
		'Workshop' => 'Boolean',
		'AdminText' => 'Text'
	];

	private static $has_one = [
		//'LocationPage' => LocationPage::class,
		'SeminarPage' => SeminarPage::class,
		'AnsprechPartner' => AnsprechPartner::class
	];

	private static $many_many = [
		'SeminarTheme' => SeminarTheme::class
	];

	private static $summary_fields = [
		'Start.Nice' => 'Datum',
		'TerminTitleWithFormMarker' => 'Veranstaltung',
		'SeminarTitle' => 'Seminarname',
		'SeminarPage.Title' => 'SeminarPage',
		'AnsprechPartner.Title' => 'AnsprechPartner',
	];

	public function getCMSFields() {
		$fields = parent::getCMSFields();

		$fields->removeByName([
			//'DynamicsReadableID',
			'DynamicsEventID',
		]);

		$fields->removeFieldFromTab("Root.Main", "Sort");
		$fields->removeFieldFromTab("Root.Main", "AdminText");

		// add contact person dropdown
		$contactPersons = AnsprechPartner::get()->map('ID', 'fullName');
		$fields->addFieldToTab("Root.Main", DropdownField::create('AnsprechPartnerID', 'AnsprechPartner', $contactPersons)->setEmptyString('-- Bitte wählen --'), 'SeminarPageID');

		// set readonly fields
		$readonlyFields = [
			'DynamicsReadableID',
			'DynamicsEventID',
			'DynamicsEventTypeID',
			'DynamicsEventFormID',
		];
		foreach ($readonlyFields as $fieldName) {
			$field = $fields->dataFieldByName($fieldName);
			if ($field) {
				$field->setReadonly(true);
			}
		}

		return $fields;
	}

	protected function onBeforeWrite() {
		parent::onBeforeWrite();

		//$this->AdminText = $this->SeminarPageID." ---";
	}

	public function Title() {
		return $this->TerminTitle; //SeminarPage()->Title;
	}

	/**
	 * Termin title for the CMS list; marks termins without Dynamics form with (*)
	 */
	public function TerminTitleWithFormMarker() {
		if ($this->DynamicsEventFormID == '') {
			return $this->TerminTitle . ' (*)';
		}
		return $this->TerminTitle;
	}

	public function getMonthSort($title=0) {
		//return date('F Y', strtotime($this->Datum));
		if (!$this->Start) {
			return '';
		}
		
		if ($title == 1) {
			$what = ["January", "February", "March", "May", "June", "July", "October", "December"];
			$with = ["Januar", "Februar", "M&auml;rz", "Mai", "Juni", "Juli", "Oktober", "Dezember"];
			return substr_replace($what, $with, date('F Y', strtotime($this->Start)));
		} else {
	        return date('F Y', strtotime($this->Start));
	    }
    }

	public function canSignUp() {

		return true;

		if ($this->AnzeigeAb > "2000-01-01" && $this->AnzeigeAb <= date('Y-m-d') ) {
			return true;
		}

		if ($this->Start && date('Y-m-d', strtotime($this->Start)) <= date('Y-m-d', strtotime('+3 week')) ) {
			return true;
		} else {
			return false;
		}
	}

    public function canSignUpDate() {
		//echo $this->AnzeigeAb;
		if ($this->AnzeigeAb > "1980-01-01") {
			//$time = strtotime($this->AnzeigeAb);
			$final = date("d.m.Y", strtotime($this->AnzeigeAb));
		} else {
			if (!$this->Start) {
				return date("d.m.Y");
			}
			$time = strtotime($this->Start);
			//$final = date("d.m.Y", strtotime("-6 week", $time)); // change by ticket 5668
			$final = date("d.m.Y", strtotime("-3 week", $time));
		}

		return $final;
	}

	public function checkDateDifference() {
		if (!$this->Start || !$this->Stop) {
			return false;
		}
		
		$ts1 = strtotime($this->Start);
		$ts2 = strtotime($this->Stop);

		$seconds_diff = $ts2 - $ts1;
		if ($this->ID == 838) {
			//echo $this->Start ."<-->". $this->Stop ."<-->". $seconds_diff."<-->".$weekSeconds."<br />";
		}

		if ($seconds_diff > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function myDatum() {
		if (!$this->Start) {
			return '';
		}
		
		if (date("d.m.Y", strtotime($this->Start)) != date("d.m.Y", strtotime($this->Stop))) {
			return date("d.m.Y", strtotime($this->Start)) ." - ".date("d.m.Y", strtotime($this->Stop));
		} else {
			return date("d.m.Y", strtotime($this->Start));
		}

	}

	public function myStart() {
		if (!$this->Start) {
			return '';
		}
		return date("H:i", strtotime($this->Start));
	}

	public function myStop() {
		if (!$this->Stop) {
			return '';
		}
		return date("H:i", strtotime($this->Stop));
	}

	public function myThreeWeeks() {
		return date('Y-m-d', strtotime('+3 week'));
	}
}