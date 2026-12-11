<?php


namespace {
	use SilverStripe\Control\Controller;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use SilverStripe\Forms\TextareaField;
	use SilverStripe\Forms\TextField;
	use Kalakotra\SchemaData\SchemaProvider;
	use Kalakotra\SchemaData\Schema\SeminarSchema;

	class SeminarPage extends Page implements SchemaProvider {

		private static $table_name = 'SeminarPage';

        private static $db = [
			'DynamicsEventTypeID' => 'Varchar(255)', // event[go_eventtypeid][go_eventtypeid]
			'Description' => 'Text'
		];

		private static $has_many = [
			'SeminarTermin' => SeminarTermin::class
		];

		private static $has_one = [
		];

		private static $owns = [
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->addFieldsToTab('Root.Main', [
				TextareaField::create('Description', 'Beschreibung')->setRows(5),
			    TextField::create('DynamicsEventTypeID', 'Dynamics Event Type ID')
			]);

			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");
			//$fields->removeFieldFromTab("Root.Main", "Content");

			//$fields->removeFieldFromTab("Root", "Header");
			//$fields->removeFieldFromTab("Root", "Widgets");

			$fields->removeFieldFromTab('Root.Main', 'TwoColumns');

			/*$fields->addFieldsToTab("Root.Main", [
				TextField::create("ContentTitle"),
				TextField::create("ContentSubtitle")
			]);*/

			$config = GridFieldConfig_RecordEditor::create();
			$gridField = GridField::create('SeminarTermin', 'SeminarTermin', $this->SeminarTermin()->sort("Start DESC"), $config);
			$fields->addFieldToTab("Root.Termin", $gridField);

			return $fields; 
		}

		/**
		 * Schema.org JSON-LD (Course + CourseInstance)
		 *  - showTermin/{ID}: the requested termin
		 *  - seminar page itself: the next upcoming termin (no JSON-LD if none is planned)
		 */
		public function getSchemaData(): array
		{
			$controller = Controller::curr();
			$request = $controller ? $controller->getRequest() : null;
			$terminId = $request ? (int) $request->param('ID') : 0;

			// showTermin/898 -> requested termin
			if ($request && $request->param('Action') === 'showTermin' && $terminId > 0) {
				$termin = SeminarTermin::get()->byID($terminId);

				if (!$termin || !$termin->exists()) {
					return [];
				}

				return $this->buildTerminSchema($termin, $this->AbsoluteLink('showTermin/' . $termin->ID));
			}

			// seminar page itself -> next upcoming termin
			$nextTermin = $this->SeminarTermin()->where('Start>=NOW()')->sort('Start')->first();

			if (!$nextTermin) {
				return [];
			}

			return $this->buildTerminSchema($nextTermin, $this->AbsoluteLink());
		}

		/**
		 * Course schema with one CourseInstance built from a termin
		 */
		protected function buildTerminSchema(SeminarTermin $termin, string $url): array
		{
			$organizer = $this->getSchemaOrganisation();
			$provider = $organizer;
			$description = $this->Description ?: $this->dbObject('Content')->Summary();

			// organizer - add only used keys/values, ignore empty ones
			$contact = $termin->AnsprechPartner();
			if ($contact && $contact->exists()) {
				$employee = array_filter([
					'@type' => 'Person',
					'name' => $contact->fullName(),
					'jobTitle' => $contact->SubPosition,
					'telephone' => $contact->Telephone,
					'email' => $contact->Email,
					'image' => $contact->Picture()->exists() ? $contact->Picture()->getAbsoluteURL() : '',
				], fn($v) => !empty($v));
				$organizer['employee'] = $employee;
			}

			$terminUrl = $this->AbsoluteLink('showTermin/' . $termin->ID);

			if ($termin->TerminOrtName) {
				// offline event - location as Place
				$location = [
					'@type' => 'Place',
					'name' => $termin->TerminOrtName,
					'address' => array_filter([
						'@type' => 'PostalAddress',
						'streetAddress' => $termin->TerminStrasse ?? '',
						'postalCode' => $termin->TerminPLZ ?? '',
						'addressLocality' => $termin->TerminOrt ?? '',
						'addressCountry' => 'AT',
					], fn($v) => !empty($v)),
				];
			} else {
				// online event - location as VirtualLocation
				$location = [
					'@type' => 'VirtualLocation',
					'name' => 'Online',
					'url' => $terminUrl,
				];
			}

			return (new SeminarSchema(
				context: true,
				type: ['Course'],
				title: $this->Title,
				description: $description,
				startDate: $termin->Start ? $termin->dbObject('Start')->Rfc3339() : '',
				endDate: $termin->Stop ? $termin->dbObject('Stop')->Rfc3339() : '',
				url: $url,
				registrationUrl: rtrim($this->getSiteConfig()->getOrganisationURL(), '/') . '/anmeldung/' . $termin->DynamicsReadableID,
				seriesUrl: $this->AbsoluteLink(),
				organizer: $organizer,
				provider: $provider,
				attendanceMode: $termin->TerminOrtName ? 'offline' : 'online',
				location: $location,
			))->getSchemaData();
		}

		/**
		 * Organisation data from SiteConfig (schemadata SiteConfigExtension), empty values removed
		 */
		protected function getSchemaOrganisation(): array
		{
			$siteConfig = $this->getSiteConfig();

			return array_filter([
				'@type' => 'Organization',
				'name' => $siteConfig->getOrganizationName(),
				'url' => $siteConfig->getOrganisationURL(),
				'logo' => $siteConfig->getOrganizationLogoURL(),
				'email' => $siteConfig->getOrganizationContactPointEmail(),
				'telephone' => $siteConfig->getOrganizationContactPointPhone(),
			], fn($v) => !empty($v));
		}

	}
	
}
