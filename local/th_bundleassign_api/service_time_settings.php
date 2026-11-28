<?php
// This file is part of Moodle - http://moodle.org/.

require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
require_capability('local/th_bundleassign_api:manageservicetime', $context);

$url = new moodle_url('/local/th_bundleassign_api/service_time_settings.php');
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('study_time_settings', 'local_th_bundleassign_api'));
$PAGE->set_heading(get_string('study_time_settings', 'local_th_bundleassign_api'));

$form = new \local_th_bundleassign_api\form\service_time_settings_form();

$currentunit = \local_th_bundleassign_api\service\study_time_calculator::get_default_unit();
$form->set_data((object)[
    'study_time_unit' => $currentunit,
]);

if ($data = $form->get_data()) {
    $unit = \local_th_bundleassign_api\service\study_time_calculator::normalise_unit(
        (string)$data->study_time_unit
    );

    set_config('study_time_unit', $unit, 'local_th_bundleassign_api');

    redirect(
        $url,
        get_string('changessaved'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('study_time_settings', 'local_th_bundleassign_api'));
echo html_writer::tag(
    'p',
    get_string('study_time_settings_desc', 'local_th_bundleassign_api'),
    ['class' => 'mb-4']
);
$form->display();
echo $OUTPUT->footer();
