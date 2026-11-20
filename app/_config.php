<?php

use SilverStripe\Security\Validation\RulesPasswordValidator;
use SilverStripe\Security\Member;
use SilverStripe\i18n\i18n;
use SilverStripe\TinyMCE\TinyMCEConfig;

// Keeps the pre-SS6 behaviour (rule based validator) instead of the new entropy based default.
Member::set_password_validator(RulesPasswordValidator::create());

i18n::set_locale('de_DE'); // Setting the locale to German (Germany)

TinyMCEConfig::get('cms')
    ->addButtonsToLine(1, 'styles')
    ->setOption('importcss_append', true);
