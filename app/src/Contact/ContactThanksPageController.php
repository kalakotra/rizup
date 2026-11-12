<?php

namespace app\Contact;

class ContactThanksPageController extends \PageController
{
    private static $allowed_actions = [
		'index'
	];

    private static $url_handlers = [
        '$ID' => 'index'
    ];

    public function index()
    {
        $data = [
            
        ];

        return $this->customise($data)->renderWith(['ContactThanksPage']);
    }
}