<?php

namespace {

    use SilverStripe\Model\List\GroupedList;

    class SeminarHolderController extends PageController
    {
        /**
         * An array of actions that can be accessed via a request. Each array element should be an action name, and the
         * permissions or conditions required to allow the user to access it.
         *
         * <code>
         * [
         *     'action', // anyone can access this action
         *     'action' => true, // same as above
         *     'action' => 'ADMIN', // you must have ADMIN permissions to access this action
         *     'action' => '->checkAction' // you can only access this action if $this->checkAction() returns true
         * ];
         * </code>
         *
         * @var array
         */
        private static $allowed_actions = [];

        protected function init()
        {
            parent::init();
            // You can include any CSS or JS required by your project here.
            // See: https://docs.silverstripe.org/en/developer_guides/templates/requirements/

        }

        public function getAllResults() {
            // Shows only termins from now on (as on live).
            // Testserver variant also kept termins visible one day after they started:
            // ->where("Start>=NOW() - INTERVAL 1 DAY")
            return GroupedList::create(SeminarTermin::get()->exclude(["SeminarPageID" => 0, "DynamicsReadableID" => 0])->where("Start>=NOW()")->sort('Start'));
        }
    }
}
