<?php

use SilverStripe\Admin\ModelAdmin;
use SilverStripe\Forms\GridField\GridFieldConfig;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class AnsprechPartnerAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-menu-security';

    private static $managed_models = [
        'AnsprechPartner', 'AnsprechPartnerPosition'
    ]; 

    private static $url_segment = 'ansprechpartner';

    private static $menu_title = "Ansprech Partner";

    //private static $menu_priority = -80;


    public function getList() {
        $list = parent::getList();

        if($this->modelClass == 'AnsprechPartner') {
            $list = $list->sort('Name');
        } else {
            //$list = $list->sort('ID');
        }



        return $list;
    }

    protected function getGridFieldConfig(): GridFieldConfig
    {
        $config = parent::getGridFieldConfig();

        // modify the list view.
        if ($this->modelClass === AnsprechPartnerPosition::class) {
            $config->addComponent(GridFieldOrderableRows::create('Sort'));
        }

        return $config;
    }

    
    
}