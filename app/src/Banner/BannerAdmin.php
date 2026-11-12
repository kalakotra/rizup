<?php

use SilverStripe\Admin\ModelAdmin;

class BannerAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-block-carousel';

    private static $managed_models = [
        'Banner'
    ]; 

    private static $url_segment = 'banner';

    private static $menu_title = "Banner";

    //private static $menu_priority = -80;

    
    
}