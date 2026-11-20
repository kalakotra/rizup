<?php

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;
use SilverStripe\Model\ArrayData;
use SilverStripe\Model\List\ArrayList;
use SilverStripe\ORM\FieldType\DBDatetime;

class SeminarGoogleSitemapControllerExtension extends Extension
{
    public function updateGoogleSitemapItems($items, $class, $page): void
    {
        if ($class !== SiteTree::class) {
            return;
        }

        $extraItems = ArrayList::create();
        $seenUrls = [];

        foreach ($items as $item) {
            if (!($item instanceof \SeminarPage)) {
                continue;
            }

            $priority = '1'; //$item->getGooglePriority();
            $changeFrequency = $item->getChangeFrequency();

            $termine = \SeminarTermin::get()
                ->filter('SeminarPageID', (int) $item->ID)
                ->where('"Start" >= NOW()');

            foreach ($termine as $termin) {
                $url = Controller::join_links($item->AbsoluteLink(), 'showTermin', $termin->ID);

                if (!$url || isset($seenUrls[$url])) {
                    continue;
                }

                $lastEdited = new DBDatetime();
                $lastEdited->setValue($termin->LastEdited ?: $item->LastEdited);

                $seenUrls[$url] = true;
                $extraItems->push(ArrayData::create([
                    'AbsoluteLink' => $url,
                    'LastEdited' => $lastEdited,
                    'ChangeFrequency' => $changeFrequency,
                    'GooglePriority' => $priority,
                ]));
            }
        }

        foreach ($extraItems as $extraItem) {
            $items->push($extraItem);
        }
    }
}
