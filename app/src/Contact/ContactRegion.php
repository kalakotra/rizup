<?php

namespace {

    use SilverStripe\Forms\CheckboxSetField;
	use SilverStripe\Forms\CheckboxField;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldAddNewButton;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
	use Symbiote\GridFieldExtensions\GridFieldEditableColumns;
	use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
	use SilverStripe\SiteConfig\SiteConfig;
	use Kalakotra\SchemaData\SchemaProvider;
	use Kalakotra\SchemaData\Schema\LocalBusinessSchema;

    class ContactRegion extends ContactPage implements SchemaProvider {

    	private static $table_name = 'ContactRegion';

        private static $db = [];

    	private static $many_many = [
    		'AnsprechPartner' => AnsprechPartner::class,
    		'AdditionalAnsprechPartner' => AnsprechPartner::class,
            'Location' => Location::class
    	];

		private static $many_many_extraFields = [
			'AnsprechPartner' => [
				'SortInRegion' => 'Int',
				'HideContactInfo' => 'Boolean'
			],
			'AdditionalAnsprechPartner' => [
				'SortInRegion' => 'Int'
			]
		];

    	public function getCMSFields() { 
    		$fields = parent::getCMSFields();
    		$fields->removeFieldFromTab("Root.Options", "FormularText");

    		$presons = [];
    	  	if ($presons = AnsprechPartner::get()->sort("Name DESC")) {
    	  		$presons = $presons->map('ID','fullName'); 
    	  	}

			//$fields->addFieldToTab("Root.KontaktPerson", CheckboxSetField::create("AnsprechPartner", "Kontaktperson", $presons));
			// gridfield relation editor with sortable rows & inline editing of extra fields. Remove addNew button
			$gridFieldConfig = GridFieldConfig_RelationEditor::create();
			$gridFieldConfig->removeComponentsByType(GridFieldAddNewButton::class);
			$gridFieldConfig->addComponent(new GridFieldOrderableRows('SortInRegion'));
			$gridFieldConfig->addComponent(new GridFieldEditableColumns());
			$editableColumns = $gridFieldConfig->getComponentByType(GridFieldEditableColumns::class);
			$editableColumns->setDisplayFields([
				'HideContactInfo' => [
					'title' => 'Kontaktinfo ausblenden',
					'callback' => function($record, $column, $gridField) {
						return CheckboxField::create($column);
					},
				],
			]);

			$fields->addFieldToTab("Root.KontaktPerson", new GridField(
				'AnsprechPartner',
				'Kontaktperson',
				$this->AnsprechPartner(),
				$gridFieldConfig
			));

			$presons = [];
		  	if ($presons = AnsprechPartner::get()->exclude(['AdditionalPositionID' => 0])->sort("Name DESC")) {
		  		$presons = $presons->map('ID','fullName'); 
				$fields->addFieldToTab("Root.KontaktPerson", CheckboxSetField::create("AdditionalAnsprechPartner", "Kontaktperson mit zusätzliche Abteilung", $presons));
		  	}


            $fields->addFieldToTab("Root.Location", CheckboxSetField::create("Location", "Location", Location::get()->map() ));


    		return $fields; 
    	}

		/**
		 * Schema.org JSON-LD: LocalBusiness for this region with the main organisation as parentOrganization
		 */
		public function getSchemaData(): array
		{
			$config = SiteConfig::current_site_config();

			$address = [];
			$email = $phone = '';
			if ($this->Location()->exists()) {
				$locationData = $this->Location()->first();
				$address = array_filter([
					'@type' => 'PostalAddress',
					'streetAddress' => $locationData?->Address ?? '',
					'addressLocality' => $locationData?->cityWithoutPostalCode() ?? '',
					'postalCode' => $locationData?->Postcode ?? '',
					'addressCountry' => 'AT'
				], fn($v) => !empty($v));

				$email = $locationData?->Mail ?? '';
				$phone = $locationData?->Telephone ?? '';
			}

			$logo = array_filter([
				'@type' => 'ImageObject',
				'url' => $config->getOrganizationLogoURL(),
			], fn($v) => !empty($v));

			$parentOrganization = array_filter([
				'@type' => 'Organization',
				'@id' => $config->getOrganisationURL() . '#organization',
				'name' => $config->getOrganizationName(),
				'url' => $config->getOrganisationURL(),
				'logo' => $logo,
				'email' => $config->getOrganizationContactPointEmail(),
				'telephone' => $config->getOrganizationContactPointPhone(),
			], fn($v) => !empty($v));

			return (new LocalBusinessSchema(
				context: true,
				name: $config->getOrganizationName() . ' - ' . $this->Title,
				address: $address,
				email: $email,
				phone: $phone,
				url: $this->AbsoluteLink(),
				logo: $config->getOrganizationLogoURL(),
				parentOrganization: $parentOrganization
			))->getSchemaData();
		}

    }

}
