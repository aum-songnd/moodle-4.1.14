<?php
// This file is part of Moodle - http://moodle.org/.

defined('MOODLE_INTERNAL') || die();

$ADMIN->add('localplugins', new admin_category(
    'local_th_bundleassign_api_cat',
    get_string('pluginname', 'local_th_bundleassign_api')
));

if ($hassiteconfig) {
    if (file_exists($CFG->dirroot . '/local/iomad/lib/company.php')) {
        $ADMIN->add('local_th_bundleassign_api_cat', new admin_externalpage(
            'th_bundleassign_api',
            get_string('companymapping', 'local_th_bundleassign_api'),
            $CFG->wwwroot . '/local/th_bundleassign_api/view.php',
            'local/th_bundleassign_api:view'
        ));
    }

    $settings = new admin_settingpage(
        'local_th_bundleassign_api',
        get_string('settings')
    );

    $ADMIN->add('local_th_bundleassign_api_cat', $settings);

    $settings->add(new admin_setting_configtext(
        'local_th_bundleassign_api/service_review_months',
        get_string('setting_service_review_months', 'local_th_bundleassign_api'),
        get_string('setting_service_review_months_desc', 'local_th_bundleassign_api'),
        6,
        PARAM_INT
    ));

    $profilefields = [
        'th_crm_code' => 'th_crm_code',
        'th_dob' => 'th_dob',
        'th_user_role' => 'th_user_role',
        'th_student_code' => 'th_student_code',
        'th_student_class' => 'th_student_class',
        'th_student_cohort' => 'th_student_cohort',
    ];

    $settings->add(new admin_setting_heading(
        'local_th_bundleassign_api/profilefieldheading',
        get_string('profilefieldheading', 'local_th_bundleassign_api'),
        get_string('profilefieldheading_desc', 'local_th_bundleassign_api')
    ));

    foreach ($profilefields as $field => $default) {
        $settings->add(new admin_setting_configtext(
            'local_th_bundleassign_api/' . $field . '_shortname',
            get_string('setting_' . $field . '_shortname', 'local_th_bundleassign_api'),
            get_string('profileshortnamedesc', 'local_th_bundleassign_api'),
            $default,
            PARAM_ALPHANUMEXT
        ));
    }
}

$ADMIN->add('local_th_bundleassign_api_cat', new admin_externalpage(
    'local_th_bundleassign_api_logs',
    get_string('apilogs', 'local_th_bundleassign_api'),
    new moodle_url('/local/th_bundleassign_api/logs.php'),
    'local/th_bundleassign_api:viewlogs'
));

$ADMIN->add('local_th_bundleassign_api_cat', new admin_externalpage(
    'local_th_bundleassign_api_service_time',
    get_string('study_time_settings', 'local_th_bundleassign_api'),
    new moodle_url('/local/th_bundleassign_api/service_time_settings.php'),
    'local/th_bundleassign_api:manageservicetime'
));
