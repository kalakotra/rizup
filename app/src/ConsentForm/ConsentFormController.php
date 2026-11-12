<?php

namespace app\ConsentForm;

class ConsentFormController extends \PageController
{
    private static $allowed_actions = [
        'index'
    ];

    public function index()
    {
        $data = [
            
        ];

        return $this->customise($data)->renderWith(['ConsentFormPage']);
    }
}

class ConsentThanksPageController extends \PageController
{
    private static $allowed_actions = [
        'index'
    ];

    public function index()
    {
        $data = [
            
        ];

        return $this->customise($data)->renderWith(['ConsentThanksPage']);
    }
}