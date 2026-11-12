<?php

use SilverStripe\Admin\ModelAdmin;

class AnmeldungenAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-clipboard-pencil';

    private static $managed_models = [
        'Anmeldungen'
    ]; 

    private static $url_segment = 'anmeldungen';

    private static $menu_title = "Anmeldungen";

    //private static $menu_priority = -80;

    public function getList() {

        $list = parent::getList();

        if($this->modelClass == 'Anmeldungen') {
            $list = $list->exclude(["Vorname" => "", "Nachname" =>""]);
        }

        return $list;
    }

    
    
}