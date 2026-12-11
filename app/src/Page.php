<?php

namespace {

    use SilverStripe\CMS\Model\SiteTree;
    use SilverStripe\Forms\CheckboxField;
    use SilverStripe\Assets\Image;
    use SilverStripe\Assets\File;
    use SilverStripe\AssetAdmin\Forms\UploadField;
    use Bummzack\SortableFile\Forms\SortableUploadField;
    use SilverStripe\Forms\TextField;
    use SilverStripe\Forms\HeaderField;
    use SilverStripe\SiteConfig\SiteConfig;
    use Kalakotra\SchemaData\SchemaProvider;
    use Kalakotra\SchemaData\Schema\OrganizationSchema;

    class Page extends SiteTree implements SchemaProvider
    {
        private static $table_name = 'Page';

        private static $db = [
            'ShowInFooter' => 'Boolean',
            'ShowInMeta' => 'Boolean',
            'ShowNewsletterForm' => 'Boolean',

            'PageSubtitle' => 'Varchar',
            'MetaTitle' => 'Varchar'
        ];

        private static $has_one = [
            'HeaderImage' => Image::class,
            'HeaderImageMobile' => Image::class
        ];

        private static $many_many = [
            'MoreInfoWidgetFile' => File::class
        ];

        private static $many_many_extraFields = [
            'MoreInfoWidgetFile' => [ 'SortOrder' => 'Int' ]
        ];

        private static $owns = [
            'HeaderImage',
            'HeaderImageMobile',
            'MoreInfoWidgetFile'
        ];

        private static $belongs_many_many = [
            'Banner' => Banner::class
        ];

        public function getSettingsFields() {
            $fields = parent::getSettingsFields();

            $fields->addFieldsToTab("Root.Settings", [
                CheckboxField::create("ShowInFooter"),
                CheckboxField::create("ShowInMeta"),
                CheckboxField::create("ShowNewsletterForm")
            ], "ShowInMenus");

            return $fields;
        }

        public function getCMSFields() {
            $fields = parent::getCMSFields();
            $myPage = Page::get()->filter([
                    'ID:not' => $this->ID,
                    "SideBarID" => $this->SideBarID
                ]);
            $fields->addFieldToTab(
                'Root.Main',
                HeaderField::create($myPage->count() . " - " .  $this->SideBarID)
            );

            $fields->addFieldToTab("Root.Main", TextField::create("PageSubtitle"), "Content");

            $fields->addFieldToTab('Root.Main', TextField::create("MetaTitle"), "MetaDescription");

            $fields->addFieldsToTab("Root.Header", [
                UploadField::create("HeaderImage"),
                UploadField::create("HeaderImageMobile")
            ]);

            $fields->addFieldToTab("Root.Widgets", SortableUploadField::create("MoreInfoWidgetFile", "MoreInfoWidget Files"), "SideBar");

            return $fields;
        }

        protected function onBeforeWrite()
        {
            parent::onBeforeWrite();

            // resolve the problem with same sidebar for multiple pages by duplicating the sidebar and its widgets if another page with the same sidebar exists
            if ($this->hasField('SideBarID')) {
                $myPage = Page::get()->filter([
                    'ID:not' => $this->ID,
                    "SideBarID" => $this->SideBarID
                ]);
                if ($myPage->count() > 0) { 
                    $sideBar = $this->getComponent('SideBar');
                    $duplicateWidgetArea = $sideBar->duplicate();

                    foreach ($sideBar->Items() as $originalWidget) {
                        $widget = $originalWidget->duplicate(false);
                        $widget->ParentID = $duplicateWidgetArea->ID;
                        $widget->write();
                    }

                    $this->SideBarID = $duplicateWidgetArea->ID;
                }
            }
            
        }

        /**
         * Schema.org JSON-LD (Organization) - injected into <head> by kalakotra/silverstripe-schemadata
         */
        public function getSchemaData(): array
        {
            $config = SiteConfig::current_site_config();

            $address = array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $config->OrganisationStreet,
                'postalCode' => $config->OrganisationPostalCode,
                'addressLocality' => $config->OrganisationCity,
                'addressCountry' => 'AT'
            ], fn($v) => !empty($v));

            return (new OrganizationSchema(
                name: $config->getOrganizationName(),
                url:  $config->getOrganisationURL(),
                logoUrl: $config->getOrganizationLogoURL(),
                email: $config->getOrganizationContactPointEmail(),
                phone: $config->getOrganizationContactPointPhone(),
                address: $address
            ))->getSchemaData();
        }
    }
}
