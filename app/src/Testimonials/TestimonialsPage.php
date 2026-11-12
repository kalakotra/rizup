<?php

namespace {

	use SilverStripe\Forms\GridField\GridField;
	use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
	use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

	class TestimonialsPage extends Page {

		private static $table_name = 'TestimonialsPage';

        private static $db = [];

		private static $has_many = [
			'Testimonials' => Testimonials::class
		];

		public function getCMSFields() {
			$fields = parent::getCMSFields();

			$config = GridFieldConfig_RecordEditor::create(); 
			$config->addComponent(GridFieldOrderableRows::create('Sort'));

			$gridField = GridField::create('Testimonials', 'Testimonial', $this->Testimonials(), $config);
			$fields->addFieldToTab("Root.Testimonials", $gridField);

			return $fields;
		}
	}

}