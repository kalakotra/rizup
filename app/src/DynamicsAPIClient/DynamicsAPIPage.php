<?php

namespace {

    class DynamicsAPIPage extends Page {

        private static $table_name = 'DynamicsAPIPage';

        private static $db = [
            // Define database fields here
        ];

        private static $has_one = [
            // Define has_one relationships here
        ];

        private static $has_many = [
            // Define has_many relationships here
        ];

        public function getCMSFields() { 
            $fields = parent::getCMSFields();

            // Customize CMS fields here

            return $fields;
        }
    }
}