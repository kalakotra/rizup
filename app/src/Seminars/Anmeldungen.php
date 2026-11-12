<?php

use SilverStripe\ORM\DataObject;


class Anmeldungen extends DataObject {

	private static $table_name = 'Anmeldungen';

    private static $plural_name = "Anmeldungen";

	private static $singular_name = "Anmeldung";

	private static $db = [
		'No' => 'Int',
		'Geschlecht' => 'Varchar',
		'Vorname' => 'Varchar',
		'Nachname' => 'Varchar',
		'Titel' => 'Varchar',
		'Firmenbezeichnung' => 'Varchar',
		'Branche' => 'Varchar',
		'Strasse' => 'Varchar',
		'PLZ' => 'Varchar',
		'Ort' => 'Varchar',
		'Email' => 'Varchar',
		'Telefon' => 'Varchar',
		'AnzahlBegleitpersonen' => 'Int'
	];

	private static $has_one = [
	];

	private static $owns = [
	];

	private static $summary_fields = [
		'No' => 'No',
		'Created' => 'Created',
		'Geschlecht' => 'Geschlecht',
		'Vorname' => 'Vorname',
		'Nachname' => 'Nachname',
		'Titel' => 'Titel',
		'Firmenbezeichnung' => 'Firmenbezeichnung',
		'Branche' => 'Branche',
		'Strasse' => 'Strasse',
		'PLZ' => 'PLZ',
		'Ort' => 'Ort',
		'Email' => 'Email',
		'Telefon' => 'Telefon',
		'AnzahlBegleitpersonen' => 'AnzahlBegleitpersonen'
	];

}
