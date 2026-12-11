<?php


namespace {
	use SilverStripe\Forms\TextField;
	use SilverStripe\ORM\FieldType\DBField;
	use Kalakotra\SchemaData\SchemaProvider;
	use Kalakotra\SchemaData\Schema\ItemListSchema;

	class SeminarHolder extends Page implements SchemaProvider {

		private static $table_name = 'SeminarHolder';

        private static $allowed_children = [
			'SeminarHolder', 'SeminarPage'
		];

		private static $db = [
			'ContentTitle' => 'Varchar',
			'ContentSubtitle' => 'Varchar'
		];

		private static $has_many = [
		];

		private static $has_one = [
		];

		private static $owns = [
		];

		public function getCMSFields() { 
			$fields = parent::getCMSFields();

			$fields->removeFieldFromTab("Root.Main", "PageSubtitle");
			$fields->removeFieldFromTab("Root.Main", "Content");

			//$fields->removeFieldFromTab("Root", "Header");
			$fields->removeFieldFromTab("Root", "Widgets");

			$fields->removeFieldFromTab('Root.Main', 'TwoColumns');

			$fields->addFieldsToTab("Root.Main", [
				TextField::create("ContentTitle"),
				TextField::create("ContentSubtitle")
			]);



			return $fields; 
		}

		public function getGermanMonth($title=1) {
			$what = ["January", "February", "March", "May", "June", "July", "October", "December"];
			$with = ["Januar", "Februar", "M&auml;rz", "Mai", "Juni", "Juli", "Oktober", "Dezember"];
			return DBField::create_field("HTMLFragment", str_replace($what, $with, $title) );
	    }

		/**
		 * Schema.org JSON-LD: ItemList of all upcoming termins (EducationEvent)
		 */
		public function getSchemaData(): array
		{
			$termins = SeminarTermin::get()
				->exclude(["SeminarPageID" => 0, "DynamicsReadableID" => 0])
				->where("Start>=NOW()")
				->sort('Start');

			$items = [];
			foreach ($termins as $termin) {
				$seminarPage = $termin->SeminarPage();
				$hasPage = $seminarPage && $seminarPage->exists();
				$terminUrl = $hasPage ? $seminarPage->AbsoluteLink('showTermin/' . $termin->ID) : '';
				$contact = $termin->AnsprechPartner();
				$hasContact = $contact && $contact->exists();

				$items[] = [
					'type' => 'EducationEvent',
					'url' => $terminUrl,
					'name' => $hasPage ? $seminarPage->Title : $termin->TerminTitle,
					'description' => $hasPage ? ($seminarPage->Description ?: $seminarPage->dbObject('Content')->Summary()) : '',
					'startDate' => $termin->Start ? $termin->dbObject('Start')->Rfc3339() : '',
					'endDate' => $termin->Stop ? $termin->dbObject('Stop')->Rfc3339() : '',
					'attendanceMode' => $termin->TerminOrtName ? 'offline' : 'online',
					'location' => [
						'name' => $termin->TerminOrtName ?: 'Online',
						'street' => $termin->TerminStrasse ?? '',
						'city' => $termin->TerminOrt ?? '',
						'postalCode' => $termin->TerminPLZ ?? '',
						'country' => $termin->TerminOrtName ? 'AT' : '',
						'streamUrl' => $termin->TerminOrtName ? '' : $terminUrl,
					],
					'organizer' => $hasContact ? [
						'name' => $contact->fullName(),
						'jobTitle' => $contact->SubPosition,
						'telephone' => $contact->Telephone,
						'email' => $contact->Email,
						'image' => $contact->Picture()->exists() ? $contact->Picture()->getAbsoluteURL() : '',
					] : [],
				];
			}

			return (new ItemListSchema(
				name: $this->Title,
				url: $this->AbsoluteLink(),
				items: $items,
			))->getSchemaData();
		}

	}
	
}
