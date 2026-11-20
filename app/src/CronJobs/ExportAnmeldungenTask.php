<?php

use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;

class ExportAnmeldungenTask extends BuildTask {

    protected string $title = 'Export Anmeldungen';
    
    protected static string $description = 'Exportiert alle Anmeldungen in eine CSV Datei';

    protected static string $commandName = 'ExportAnmeldungenTask';

    protected function execute(InputInterface $input, PolyOutput $output): int {
        $delimiter = '	';
    	//$filename = "/var/www/html/silverstripe-cache/anmeldungen.csv";
    	$filename = "/var/ftp-crm/data/anmeldungen.csv";
    	if (file_exists($filename)) {
                return Command::SUCCESS;
    	}

    	$content = '"1No"'.$delimiter.
		'"Geschlecht"'.$delimiter.
		'"Vorname"'.$delimiter.
		'"Nachname"'.$delimiter.
		'"Titel"'.$delimiter.
		'"Firmenbezeichnung"'.$delimiter.
		'"Branche"'.$delimiter.
		'"Strasse"'.$delimiter.
		'"PLZ"'.$delimiter.
		'"Ort"'.$delimiter.
		'"Email"'.$delimiter.
		'"Telefon"'.$delimiter.
		'"AnzahlBegleitpersonen"';
		$content .= "\n";
		$myLastRun = ExportRun::get()->sort("LastEdited DESC");
		$myLastRun = $myLastRun->exists() ? $myLastRun->First() : ExportRun::create();

		if ($actTermins = Anmeldungen::get()->filter([
			'Created:GreaterThanOrEqual' => $myLastRun->LastEdited
		]) ) {  //->where("Created >= '".$myLastRun->LastEdited."'")
    		
    		foreach($actTermins as $termin) {
    			//echo $termin->No."<br />";
    			//echo date('Y-m-d')."<br />";
    			$checkTermin = SeminarTermin::get()
    				->filter([
    					"ImportID"=>$termin->No,
    					'Datum:GreaterThanOrEqual' => date('Y-m-d')
    				]); //->where("Datum>=NOW()");
    			//echo $checkTermin->Count()."<br />";

    			if ($checkTermin->Count() > 0) {

	    			$content .= '"'.$termin->No.'"'.$delimiter.
							'"'.$termin->Geschlecht.'"'.$delimiter.
							'"'.$termin->Vorname.'"'.$delimiter.
							'"'.$termin->Nachname.'"'.$delimiter.
							'"'.$termin->Titel.'"'.$delimiter.
							'"'.$termin->Firmenbezeichnung.'"'.$delimiter.
							'"'.$termin->Branche.'"'.$delimiter.
							'"'.$termin->Strasse.'"'.$delimiter.
							'"'.$termin->PLZ.'"'.$delimiter.
							'"'.$termin->Ort.'"'.$delimiter.
							'"'.$termin->Email.'"'.$delimiter.
							'"'.$termin->Telefon.'"'.$delimiter.
							'"'.$termin->AnzahlBegleitpersonen.'"';
					
					$content .= "\n";
				}
    		}

    	}
        $myLastRun->Status = 1;
        $myLastRun->write();
        //echo "-->".$myLastRun->LastEdited."<br />";
        
    	
    	
    	$fp = fopen($filename,"wb");
		fwrite($fp,$content);
		fclose($fp);
        return Command::SUCCESS;
    }
}