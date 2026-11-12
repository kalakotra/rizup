<?php

use SilverStripe\Admin\ModelAdmin;

class SeminarTerminAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-clock';

    private static $managed_models = [
        'uncategorised' => [
            'dataClass' => SeminarTermin::class,
            'title' => 'Uncategorised'
        ],
        'categorised' => [
            'dataClass' => SeminarTermin::class,
            'title' => 'Categorised'
        ]
    ]; 

    private static $url_segment = 'seminartermin';

    private static $menu_title = "Termine";

    //private static $menu_priority = -80;

    public function getList() {
        if($this->modelTab == 'uncategorised') {
            $list = SeminarTermin::get()->filter('SeminarPageID', '0')->sort("Datum DESC");
        } else {
            //$list = parent::getList();
            $list = SeminarTermin::get()->exclude('SeminarPageID', '0')->sort("Datum DESC");
        }

        return $list;
    }

    
    
}