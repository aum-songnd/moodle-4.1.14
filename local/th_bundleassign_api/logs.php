<?php
// This file is part of Moodle - http://moodle.org/.

require_once(__DIR__ . '/../../config.php');

require_login();
require_capability('local/th_bundleassign_api:viewlogs', context_system::instance());

$id = optional_param('id', 0, PARAM_INT);
$status = optional_param('status', '', PARAM_ALPHA);
$action = optional_param('action', '', PARAM_ALPHANUMEXT);
$search = optional_param('search', '', PARAM_RAW_TRIMMED);
$page = optional_param('page', 0, PARAM_INT);
$perpage = 50;

$urlparams = [];
if ($status !== '') {
    $urlparams['status'] = $status;
}
if ($action !== '') {
    $urlparams['action'] = $action;
}
if ($search !== '') {
    $urlparams['search'] = $search;
}
$PAGE->set_url(new moodle_url('/local/th_bundleassign_api/logs.php', $urlparams));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('apilogs', 'local_th_bundleassign_api'));
$PAGE->set_heading(get_string('apilogs', 'local_th_bundleassign_api'));

echo $OUTPUT->header();

if ($id) {
    $log = $DB->get_record('th_bundleassign_api_log', ['id' => $id], '*', MUST_EXIST);
    $backurl = new moodle_url('/local/th_bundleassign_api/logs.php', $urlparams);

    echo $OUTPUT->heading(get_string('apilogdetail', 'local_th_bundleassign_api', $log->id));
    echo html_writer::link($backurl, get_string('backtolist', 'local_th_bundleassign_api'), [
        'class' => 'btn btn-secondary mb-3',
    ]);

    $summary = new html_table();
    $summary->data = [
        [get_string('time'), userdate($log->timecreated)],
        [get_string('logaction', 'local_th_bundleassign_api'),
            get_string('logaction_' . $log->action, 'local_th_bundleassign_api')],
        [get_string('username'), s($log->username)],
        [get_string('comboshortname', 'local_th_bundleassign_api'), s($log->combo_shortname)],
        [get_string('status'), get_string('logstatus_' . $log->status, 'local_th_bundleassign_api')],
        [get_string('duration', 'local_th_bundleassign_api'), $log->durationms . ' ms'],
    ];
    echo html_writer::table($summary);

    foreach (['requestdata' => 'requestdata', 'responsedata' => 'responsedata'] as $field => $stringkey) {
        $decoded = json_decode($log->{$field}, true);
        $content = json_last_error() === JSON_ERROR_NONE
            ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : $log->{$field};
        echo $OUTPUT->heading(get_string($stringkey, 'local_th_bundleassign_api'), 3);
        echo html_writer::tag('pre', s($content), [
            'class' => 'border rounded bg-light p-3',
            'style' => 'white-space:pre-wrap;overflow-wrap:anywhere',
        ]);
    }

    echo $OUTPUT->footer();
    exit;
}

$filterurl = new moodle_url('/local/th_bundleassign_api/logs.php');
echo html_writer::start_tag('form', ['method' => 'get', 'action' => $filterurl->out_omit_querystring(),
    'class' => 'form-inline mb-3']);
echo html_writer::label(get_string('search'), 'id_search', false, ['class' => 'mr-2']);
echo html_writer::empty_tag('input', ['type' => 'text', 'id' => 'id_search', 'name' => 'search',
    'value' => $search, 'class' => 'form-control mr-2']);
echo html_writer::select([
    '' => get_string('all'),
    'success' => get_string('logstatus_success', 'local_th_bundleassign_api'),
    'partial' => get_string('logstatus_partial', 'local_th_bundleassign_api'),
    'error' => get_string('logstatus_error', 'local_th_bundleassign_api'),
], 'status', $status, false, ['class' => 'custom-select mr-2']);
echo html_writer::select([
    '' => get_string('allactions', 'local_th_bundleassign_api'),
    'enrol' => get_string('logaction_enrol', 'local_th_bundleassign_api'),
    'unenrol' => get_string('logaction_unenrol', 'local_th_bundleassign_api'),
    'combo_create' => get_string('logaction_combo_create', 'local_th_bundleassign_api'),
    'combo_update' => get_string('logaction_combo_update', 'local_th_bundleassign_api'),
    'combo_delete' => get_string('logaction_combo_delete', 'local_th_bundleassign_api'),
    'company' => get_string('logaction_company', 'local_th_bundleassign_api'),
], 'action', $action, false, ['class' => 'custom-select mr-2']);
echo html_writer::empty_tag('input', ['type' => 'submit', 'value' => get_string('filter'),
    'class' => 'btn btn-primary']);
echo html_writer::end_tag('form');

$conditions = [];
$params = [];
if (in_array($status, ['success', 'partial', 'error'], true)) {
    $conditions[] = 'status = :status';
    $params['status'] = $status;
}
$validactions = ['enrol', 'unenrol', 'combo_create', 'combo_update', 'combo_delete', 'company'];
if (in_array($action, $validactions, true)) {
    $conditions[] = 'action = :action';
    $params['action'] = $action;
}
if ($search !== '') {
    $conditions[] = '(' . $DB->sql_like('username', ':searchuser', false) . ' OR '
        . $DB->sql_like('combo_shortname', ':searchcombo', false) . ')';
    $params['searchuser'] = '%' . $DB->sql_like_escape($search) . '%';
    $params['searchcombo'] = '%' . $DB->sql_like_escape($search) . '%';
}
$select = $conditions ? implode(' AND ', $conditions) : '1 = 1';
$total = $DB->count_records_select('th_bundleassign_api_log', $select, $params);
$logs = $DB->get_records_select('th_bundleassign_api_log', $select, $params, 'timecreated DESC, id DESC',
    '*', $page * $perpage, $perpage);

$table = new html_table();
$table->head = [get_string('time'), get_string('logaction', 'local_th_bundleassign_api'), get_string('username'),
    get_string('comboshortname', 'local_th_bundleassign_api'), get_string('status'),
    get_string('duration', 'local_th_bundleassign_api'), get_string('actions')];
foreach ($logs as $log) {
    $detailparams = $urlparams + ['id' => $log->id];
    $detailurl = new moodle_url('/local/th_bundleassign_api/logs.php', $detailparams);
    $table->data[] = [
        userdate($log->timecreated),
        get_string('logaction_' . $log->action, 'local_th_bundleassign_api'),
        s($log->username),
        s($log->combo_shortname),
        get_string('logstatus_' . $log->status, 'local_th_bundleassign_api'),
        $log->durationms . ' ms',
        html_writer::link($detailurl, get_string('viewdetails', 'local_th_bundleassign_api')),
    ];
}

echo $OUTPUT->paging_bar($total, $page, $perpage, new moodle_url('/local/th_bundleassign_api/logs.php', $urlparams));
echo html_writer::table($table);
echo $OUTPUT->footer();
