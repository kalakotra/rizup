<?php

use SilverStripe\Widgets\Model\WidgetController;

class MoreInfoWidgetController extends WidgetController
{
    public function myFiles() {
        if ($myPage = Page::get()->filter("SideBarID", $this->owner->ParentID) ) { 
            $myPage = $myPage->First();
            if ($myFiles = $myPage->MoreInfoWidgetFile()) {
                return $myFiles;
            } 
        }

        return false;

    }
}