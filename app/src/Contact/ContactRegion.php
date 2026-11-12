<?php

namespace {

    use SilverStripe\Forms\CheckboxSetField;
	use SilverStripe\Forms\CheckboxField;
	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldAddNewButton;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
	use Symbiote\GridFieldExtensions\GridFieldEditableColumns;
	use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;

    class ContactRegion extends ContactPage {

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

    }

}
