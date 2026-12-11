<?php

namespace {
	use SilverStripe\Forms\TextField;
	use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
	use SilverStripe\SiteConfig\SiteConfig;
	use Kalakotra\SchemaData\SchemaProvider;
	use Kalakotra\SchemaData\Schema\LocalBusinessSchema;
	use Kalakotra\SchemaData\Schema\OrganizationSchema;

	class ContactPage extends Page implements SchemaProvider {

		private static $table_name = 'ContactPage';

        private static $db = [
			'FormularTitle' => 'Varchar',
			'FormularText' => 'Varchar',
			'ContactEmail' => 'Varchar(100)',

	        'LandPlanTitle' => 'Varchar(255)',
	        'LandPlanText' => 'Text',

	        'TextAfterFormular' => 'HTMLText'
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root", "Widgets");
			$fields->removeFieldFromTab("Root.Main", "Content");
			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");

			$fields->addFieldsToTab("Root.Options", [
				TextField::create("FormularTitle"),
	        	TextField::create("FormularText"),
				TextField::create("ContactEmail"),
				HTMLEditorField::create("TextAfterFormular")->addExtraClass("stacked")
			]);

	        $fields->addFieldsToTab("Root.Header", [
	        	TextField::create("LandPlanTitle"),
	        	TextField::create("LandPlanText")
	        ]);

			return $fields; 
		}

		/**
		 * Schema.org JSON-LD: Organization with all regional offices as subOrganization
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
				address: $address,
				subOrganization: $this->resolveSubOrganizations()
			))->getSchemaData();
		}

		public function resolveSubOrganizations(): array
		{
			$subOrgs = [];

			$config = SiteConfig::current_site_config();

			$contactLocations = ContactRegion::get()->filter('ParentID', $this->ID);

			foreach ($contactLocations as $location) {
				if (!$location->Location()->exists()) {
					continue;
				}
				$locationData = $location->Location()->first();
				$address = array_filter([
					'@type' => 'PostalAddress',
					'streetAddress' => $locationData?->Address ?? '',
					'addressLocality' => $locationData?->cityWithoutPostalCode() ?? '',
					'postalCode' => $locationData?->Postcode ?? '',
					'addressCountry' => 'AT'
				], fn($v) => !empty($v));

				$subOrgs[] = new LocalBusinessSchema(
					context: false,
					name: $location->Title,
					address: $address,
					email: $locationData?->Mail ?? '',
					phone: $locationData?->Telephone ?? '',
					url: $location->AbsoluteLink(),
					logo: $config->getOrganizationLogoURL(),
				);
			}

			return $subOrgs;
		}

	}
}

