<?php

use SilverStripe\Admin\ModelAdmin;

class LocationAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-globe-1';

    private static $managed_models = [
        'Location'
    ]; 

    private static $url_segment = 'locations';

    private static $menu_title = "Locations";

    //private static $menu_priority = -80;

    
    
}