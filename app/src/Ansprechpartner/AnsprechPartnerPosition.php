<?php

use SilverStripe\ORM\DataObject;

class AnsprechPartnerPosition extends DataObject {

	private static $table_name = 'AnsprechPartnerPosition';

    private static $default_sort = "Sort"; 

	private static $db = [
		'Title' => 'Varchar(100)',
		'Title_en' => 'Varchar(100)',
		'Sort' => 'Int'
	];

	private static $has_many = [
		'AnsprechPartner' => AnsprechPartner::class
	];

	private static $summary_fields = [
		'Title',
		'Title_en'
	];

	public function getCMSFields() {
    	$fields = parent::getCMSFields();

        $fields->removeFieldFromTab("Root.Main", "Sort");

        return $fields;
    }


	/*
	public function canView($member = null) {
        return Permission::check('CMS_ACCESS_CMSMain', 'any', $member);
    }
    public function canEdit($member = null) {
        return Permission::check('CMS_ACCESS_CMSMain', 'any', $member);
    }
    public function canDelete($member = null) {
        return Permission::check('CMS_ACCESS_CMSMain', 'any', $member);
    }
    public function canCreate($member = null) {
        return Permission::check('CMS_ACCESS_CMSMain', 'any', $member);
    }


    public function AnsprechPartnerSortedTeam() {
    	return $this->AnsprechPartner()->where("ShowInTeam='1'")->sort("SortManual, LastName");
    }

    public function myLocale() {
		return Translatable::get_current_locale();
	}

	public function myTitle() {
		if ($this->myLocale() == "en_US") {
			return $this->Title_en;
		} else {
			return $this->Title;
		}
	}

	*/

   
}
