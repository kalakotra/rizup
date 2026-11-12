<?php
/*
class DownloadLink extends DataObject {

	private static $db = array(
		'Title' => 'Varchar(100)',
		'FileIcon' => "Enum(',ZIP,PDF','')"
	);

	private static $has_one = array(
		'PressPage' => 'PressPage',
		'Dokument' => 'File'
	);

	private static $create_table_options = array(
	    'MySQLDatabase' => 'ENGINE=MyISAM'
	);


	public function getCMSFields() {
	  $fields = parent::getCMSFields();

	  $fields->addFieldToTab("Root.Main", new HiddenField("PressPageID", "PressPageID", Controller::curr()->CurrentPageID()));

	  $fields->removeFieldFromTab("Root", "Dokument");	

	  if ($this->ID > 0) {
	  	$fields->addFieldToTab("Root.Main", 
			$myUpload = new UploadField("Dokument", _t("PressLink.DOCUMENT", "Bild"))
		);
		$myUpload->setFolderName("/Uploads/Dokument/".$this->ID);
	  }

	  return $fields;
	}

}
*/