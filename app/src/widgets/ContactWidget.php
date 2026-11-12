<?php

use SilverStripe\Widgets\Model\Widget;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class ContactWidget extends Widget {

	private static $table_name = 'ContactWidget';

    private static $title = 'Kontakt box';

	private static $cmsTitle = 'Kontakt box';

	private static $description = 'Contact box with location dropdown on right side of content.';

	private static $db = [
		'Text' => 'Text'
	];


	public function getCMSFields() {
	  	return FieldList::create(
			TextField::create("Text", _t("ContactWidget.TEXT", "Text"))
		);
	}


	public function myContactRegion() {
        return ContactRegion::get();

    }
	

}
