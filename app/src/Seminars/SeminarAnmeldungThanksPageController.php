<?php

namespace app\Seminars;

class SeminarAnmeldungThanksPageController extends \PageController
{
    private static $allowed_actions = [
		'index'// => '->haveSeminarID'
	];

    private static $url_handlers = [
        '$ID' => 'index'
    ];

    public function index()
    {
        $data = [
            'SeminarAnmeldung' => $this->SeminarAnmeldung()
        ];

        return $this->customise($data)->renderWith(['SeminarAnmeldung_ThankYou']);
    }

    public function haveSeminarID()
    {
        $seminarID = $this->getRequest()->param('ID');
        return $seminarID;
    }

    public function SeminarAnmeldung()
    {
        $seminarID = $this->haveSeminarID();
        if (!$seminarID) {
            return null;
        }

        $seminarTermin = \SeminarTermin::get()->filter(['DynamicsReadableID' => $seminarID]); //->byID($seminarID);
        if (!$seminarTermin || $seminarTermin->count() == 0) {
            return null;
        } else {
            $seminarTermin = $seminarTermin->first();
        }
        return $seminarTermin;
    }


}