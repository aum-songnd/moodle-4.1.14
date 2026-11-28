<?php
// This file is part of Moodle - http://moodle.org/

namespace local_th_bundleassign_api\event;

defined('MOODLE_INTERNAL') || die();

/**
 * Fired after a service assignment has been persisted and is ready to be tracked.
 *
 * Consumers must still verify that the first-slot enrolments actually exist.
 *
 * @package local_th_bundleassign_api
 */
class service_assignment_ready extends \core\event\base {
    protected function init(): void {
        $this->data['crud'] = 'u';
        $this->data['edulevel'] = self::LEVEL_OTHER;
        $this->data['objecttable'] = 'th_bundleassign_api';
    }

    public static function get_name(): string {
        return get_string('eventserviceassignmentready', 'local_th_bundleassign_api');
    }

    public function get_description(): string {
        $combo = (string)($this->other['combo_shortname'] ?? '');
        return "The service assignment with id '{$this->objectid}' for user '{$this->relateduserid}' "
            . "and combo '{$combo}' is ready for slot progress tracking.";
    }
}
