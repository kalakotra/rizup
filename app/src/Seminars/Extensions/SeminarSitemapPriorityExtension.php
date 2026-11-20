<?php

use SilverStripe\Core\Extension;
use SilverStripe\Core\Config\Config;
use SilverStripe\Forms\DropdownField;
use SilverStripe\ORM\FieldType\DBDatetime;
use Wilr\GoogleSitemaps\GoogleSitemap;

class SeminarSitemapPriorityExtension extends Extension
{
    private const PRIORITY_LIKE_PARENT = 'P';

    public function updateSettingsFields(&$fields): void
    {
        $priorityField = $fields->dataFieldByName('Priority');

        if (!($priorityField instanceof DropdownField)) {
            return;
        }

        $source = (array) $priorityField->getSource();

        if (!isset($source[self::PRIORITY_LIKE_PARENT])) {
            $source = [self::PRIORITY_LIKE_PARENT => _t('GoogleSitemaps.PRIORITYLIKEPARENT', 'Like parent')] + $source;
            $priorityField->setSource($source);
        }

        if (!$this->owner->getField('Priority')) {
            $priorityField->setValue(self::PRIORITY_LIKE_PARENT);
        }
    }

    public function onBeforeWrite(): void
    {
        if (!$this->owner->getField('Priority')) {
            $this->owner->setField('Priority', self::PRIORITY_LIKE_PARENT);
        }
    }

    public function getGooglePriority()
    {
        $priority = (string) $this->owner->getField('Priority');

        if ($priority === '' || $priority === self::PRIORITY_LIKE_PARENT) {
            $parent = $this->owner->Parent();

            if ($parent && $parent->exists()) {
                return $parent->getGooglePriority();
            }

            $numParents = $this->owner->getAncestors()->count();
            $num = max(0.1, 1.0 - ($numParents / 10));

            return str_replace(',', '.', (string) $num);
        }

        if ($priority === '-1') {
            return false;
        }

        if (is_numeric($priority) && (float) $priority <= 1.0) {
            return $priority;
        }

        return 0.5;
    }

    public function getChangeFrequency()
    {
        $configuredFrequency = Config::inst()->get($this->owner->ClassName, 'frequency');

        if ($configuredFrequency) {
            return $configuredFrequency;
        }

        if ($freq = GoogleSitemap::get_frequency_for_class($this->owner->ClassName)) {
            return $freq;
        }

        $date = date('Y-m-d H:i:s');

        $created = new DBDatetime();
        $created->setValue(($this->owner->Created) ? $this->owner->Created : $date);

        $now = new DBDatetime();
        $now->setValue($date);

        $versions = ($this->owner->Version) ? $this->owner->Version : 1;

        if ($now && $created) {
            $timediff = $now->getTimestamp() - $created->getTimestamp();
            $period = $timediff / ($versions + 1);
        } else {
            $period = 0;
        }

        if ($period > 60 * 60 * 24 * 365) {
            return 'yearly';
        }

        if ($period > 60 * 60 * 24 * 30) {
            return 'monthly';
        }

        if ($period > 60 * 60 * 24 * 7) {
            return 'weekly';
        }

        if ($period > 60 * 60 * 24) {
            return 'daily';
        }

        if ($period > 60 * 60) {
            return 'hourly';
        }

        return 'always';
    }
}
