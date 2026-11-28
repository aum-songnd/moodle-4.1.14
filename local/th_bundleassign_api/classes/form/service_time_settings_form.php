<?php
namespace local_th_bundleassign_api\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Form for combo study-time settings.
 */
class service_time_settings_form extends \moodleform {
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement(
            'select',
            'study_time_unit',
            get_string('study_time_unit', 'local_th_bundleassign_api'),
            [
                'day' => get_string('timeunit_day', 'local_th_bundleassign_api'),
                'week' => get_string('timeunit_week', 'local_th_bundleassign_api'),
                'month' => get_string('timeunit_month', 'local_th_bundleassign_api'),
                'year' => get_string('timeunit_year', 'local_th_bundleassign_api'),
            ]
        );
        $mform->addHelpButton(
            'study_time_unit',
            'study_time_unit',
            'local_th_bundleassign_api'
        );

        $this->add_action_buttons(false, get_string('savechanges'));
    }
}
