<?php

use SilverStripe\Admin\ModelAdmin;

class SeminarThemeAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-list';

    private static $managed_models = [
        'SeminarTheme'
    ]; 

    private static $url_segment = 'seminartheme';

    private static $menu_title = "Seminar Theme";

    //private static $menu_priority = -80;

    /*public function getList() {
        if($this->modelClass == 'SeminarTermin') {
            $list = SeminarTermin::get()->filter('SeminarPageID', '0')->sort("Datum DESC");
        } else {
            $list = parent::getList();
        }

        return $list;
    }*/

    
    
}