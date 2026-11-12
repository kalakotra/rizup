<?php

use SilverStripe\ORM\DataObject;

class ExportRun extends DataObject {

	private static $table_name = 'ExportRun';

    private static $db = [
		'Status' => 'Varchar'
	];
}
