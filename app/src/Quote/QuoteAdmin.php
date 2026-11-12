<?php

use SilverStripe\Admin\ModelAdmin;

class QuoteAdmin extends ModelAdmin {

    private static $menu_icon_class = 'font-icon-book-open';

    private static $managed_models = [
        'QuoteText'
    ]; 

    private static $url_segment = 'quote';

    private static $menu_title = "Zitat";

    //private static $menu_priority = -80;

    
    
}