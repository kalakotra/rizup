<?php

namespace app\Seminars;

class SeminarAnmeldungController extends \PageController
{
    private static $allowed_actions = [
		'index' => '->haveSeminarID'
	];

    private static $url_handlers = [
        '$ID' => 'index'
    ];

    public function index()
    {
        //parent::init();
        // Custom initialization code here

        $data = [
            'SeminarAnmeldung' => $this->SeminarAnmeldung()
        ];

        return $this->customise($data)->renderWith(['SeminarAnmeldung']);
    }

    public function haveSeminarID()
    {
        $seminarID = $this->getRequest()->param('ID'); //$this->getRequest()->getVar('rzid');
        return $seminarID;
    }

    public function SeminarAnmeldung()
    {
        $seminarID = $this->haveSeminarID();

        $seminarTermin = \SeminarTermin::get()->filter(['DynamicsReadableID' => $seminarID]); //->byID($seminarID);
        if (!$seminarTermin || $seminarTermin->count() == 0) {
            return null;
        } else {
            $seminarTermin = $seminarTermin->first();
        }
        return $seminarTermin;
    }
}