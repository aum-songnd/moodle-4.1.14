<?php

defined('MOODLE_INTERNAL') || die();

if (file_exists($CFG->dirroot . '/local/email/lib.php')) {
    require_once($CFG->dirroot . '/local/email/lib.php');
}
require_once "$CFG->libdir/externallib.php";
require_once __DIR__ . '/lib.php';
require_once "$CFG->dirroot/user/profile/lib.php";
if (file_exists($CFG->dirroot . '/blocks/th_assign_grading/lib.php')) {
    require_once($CFG->dirroot . '/blocks/th_assign_grading/lib.php');
}
if (file_exists($CFG->dirroot . '/local/iomad/lib/company.php')) {
    require_once($CFG->dirroot . '/local/iomad/lib/company.php');
}
if (file_exists($CFG->dirroot . '/local/iomad/lib/user.php')) {
    require_once($CFG->dirroot . '/local/iomad/lib/user.php');
}
// /var/www/html/vmc/user/profile/lib.php


class local_th_bundleassign_api_external extends external_api {

    /**
     * Returns description of method parameters
     *
     * @return external_function_parameters
     * @since Moodle 2.2
     */
    public static function enrolcourse_parameters() {
        global $CFG;
    
        return new external_function_parameters(
            [
                'data' => new external_multiple_structure(
                    new external_single_structure(
                        [
                            'company_code' => new external_value(PARAM_TEXT, 'Sambala company code', VALUE_OPTIONAL),
                            'userinfo' => new external_single_structure(
                                [
                                    'username' => new external_value(PARAM_TEXT, 'Username', VALUE_OPTIONAL),
                                    'email' => new external_value(PARAM_TEXT, 'Email', VALUE_OPTIONAL),
                                    'phone' => new external_value(PARAM_TEXT, 'Phone number', VALUE_OPTIONAL),
                                    'institution' => new external_value(PARAM_TEXT, 'Institution', VALUE_OPTIONAL),
                                    'th_student_code' => new external_value(PARAM_TEXT, 'Student code', VALUE_OPTIONAL),
                                    'th_crm_code' => new external_value(PARAM_TEXT, 'CRM code', VALUE_OPTIONAL),
                                    'th_dob' => new external_value(PARAM_TEXT, 'Date of birth as timestamp', VALUE_OPTIONAL),
                                    'phonenumber' => new external_value(PARAM_TEXT, 'Phone number', VALUE_OPTIONAL),
                                    'th_student_class' => new external_value(PARAM_TEXT, 'Student class', VALUE_OPTIONAL),
                                    'userfullname' => new external_value(PARAM_TEXT, 'Full name', VALUE_OPTIONAL),
                                    'th_user_role' => new external_value(PARAM_TEXT, 'User role', VALUE_OPTIONAL),
                                    'th_student_cohort' => new external_value(PARAM_TEXT, 'Student cohort', VALUE_OPTIONAL),
                                ],
                                'User information', VALUE_OPTIONAL
                            ),
                            'courses_combo' => new external_multiple_structure(
                                new external_single_structure(
                                    [
                                        'course_combo_shortname' => new external_value(PARAM_TEXT, 'Course combo short name', VALUE_OPTIONAL),
                                        'date_assign' => new external_value(PARAM_FLOAT, 'Date assigned as timestamp', VALUE_OPTIONAL),
                                        'study_time' => new external_value(PARAM_INT, 'Study time value (unit is configured for service combos)', VALUE_OPTIONAL),
                                        'stage' => new external_value(PARAM_TEXT, 'Stage', VALUE_OPTIONAL),
                                        'slotname' => new external_value(PARAM_TEXT, 'Slot name', VALUE_OPTIONAL),
                                        'course' => new external_value(PARAM_TEXT, 'Course short name', VALUE_OPTIONAL),
                                        'sequence_stage' => new external_value(PARAM_INT, 'Sequence stage', VALUE_OPTIONAL),
                                        'sequence_slot' => new external_value(PARAM_INT, 'Sequence slot', VALUE_OPTIONAL),
                                        'type' => new external_value(PARAM_TEXT, 'Course assignment type (combo or service)', VALUE_OPTIONAL),
                                        'is_introductory_course' => new external_value(PARAM_BOOL, 'Is introductory course', VALUE_OPTIONAL),
                                        'is_assign' => new external_value(PARAM_BOOL, 'Is assigned', VALUE_OPTIONAL),
                                    ]
                                ),
                                'Courses combo', VALUE_OPTIONAL
                            ),
                            'combo_test' => new external_multiple_structure(
                                new external_single_structure(
                                    [   
                                        'course_combo_shortname' => new external_value(PARAM_TEXT, 'Course combo short name', VALUE_OPTIONAL),
                                        'default_code' => new external_value(PARAM_TEXT, 'Course short name', VALUE_OPTIONAL),
                                        'date_assign' => new external_value(PARAM_FLOAT, 'Date assigned as timestamp', VALUE_OPTIONAL),
                                        'study_time' => new external_value(PARAM_INT, 'Study time value (unit is configured in LMS)', VALUE_OPTIONAL),
                                    ]
                                ),
                                'Courses combo test', VALUE_OPTIONAL
                            ),
                            'grading_turns' => new external_single_structure(
                                [
                                    'value' => new external_value(
                                        PARAM_INT,
                                        'Number of grading turns to add',
                                        VALUE_REQUIRED
                                    ),
                                ],
                                'Grading turns information',
                                VALUE_OPTIONAL
                            ),
                        ]
                    ),
                    'Data array'
                ),
            ]
        );
    }
    
    
    
    /**
     * [enrolcourse] Gán học viên vào khóa học
     * @param   [array] $enrol  Mảng các giá trị(userfullname,phonenumber,email,
     * courseshortname,campaigncode,campaignname,courseprice,ordercode,ordername,description,totalprice)
     * @return  [stdClass]
     */
  
     private static function enrolcourse_internal($data) {
        global $DB, $CFG, $SESSION;
    
        require_once $CFG->libdir . '/enrollib.php';
        require_once $CFG->dirroot . '/user/lib.php';
    
        $results = array();
        $results['data'] = array(); // Khởi tạo mảng data
        $dbman = $DB->get_manager();
        $profilefieldmap = [];
        foreach (['th_crm_code', 'th_dob', 'th_user_role', 'th_student_code',
                'th_student_class', 'th_student_cohort'] as $apifield) {
            $profilefieldmap[th_bundleassign_api_profile_field_shortname($apifield)] = $apifield;
        }
        
        foreach($data as $item) {
            $user_result = array(
                'company' => '',
                'userinfor' => array(
                    'status' => '',
                    'message' => '',
                    'th_crm_code' => ''
                ),
                'courses' => array()
            );

            $companycode = isset($item['company_code']) ? trim((string)$item['company_code']) : '';
            $companymap = null;
            $hascompany = false;
            $isiomad = $dbman->table_exists('company');
            if ($isiomad) {
                if ($companycode === '') {
                    $user_result['company'] = 'Mã đơn vị không hợp lệ.';
                    $results['data'][] = $user_result;
                    return $results;
                }
                if (!$dbman->table_exists('th_company')) {
                    $user_result['company'] = 'Đơn vị chưa được đồng bộ.';
                    $results['data'][] = $user_result;
                    return $results;
                }
                $companymap = $DB->get_record('th_company', ['company_code' => $companycode], 'id,lms_company_id', IGNORE_MISSING);
                if (!$companymap || empty($companymap->lms_company_id)) {
                    $user_result['company'] = 'Đơn vị chưa được đồng bộ.';
                    $results['data'][] = $user_result;
                    return $results;
                }
                $user_result['company'] = 'Đơn vị hợp lệ.';
                $hascompany = true;
            }
    
            $userinfo = $item['userinfo'] ?? [];
            $courses_combo = $item['courses_combo'] ?? [];
            $combo_test = $item['combo_test'] ?? [];

            $gradingturns = isset($item['grading_turns'])
                ? (int)$item['grading_turns']['value']
                : 0;

            if (isset($item['grading_turns']) && $gradingturns < 0) {
                $user_result['userinfor']['status'] = 'error';
                $user_result['userinfor']['message'] =
                    get_string('invalidgradingturns', 'local_th_bundleassign_api');

                $results['data'][] = $user_result;
                continue;
            }

            $turnsonly = empty($courses_combo) && empty($combo_test) && $gradingturns > 0;

            // A grading-turn-only request only needs an existing username.
            if ($turnsonly) {
                $username = trim((string)($userinfo['username'] ?? ''));

                if ($username === '') {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('missingusername', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    continue;
                }

                $user = $DB->get_record('user', [
                    'username' => $username,
                    'deleted' => 0,
                ]);

                if (!$user) {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('usernotfound', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    continue;
                }

                $processed = block_th_assign_grading_add_turns($user->id, $gradingturns);
                $turnrecord = $DB->get_record('th_assign_turns', ['userid' => $user->id], 'unused', IGNORE_MISSING);

                $user_result['userinfor']['status'] = 'success';
                $user_result['userinfor']['message'] = get_string('gradingturnsaddedsuccess', 'local_th_bundleassign_api');
                $user_result['grading_turns'] = [
                    'requested' => $gradingturns,
                    'processed' => $processed,
                    'remaining' => $turnrecord ? (int)$turnrecord->unused : 0,
                    'status' => 'success',
                    'message' => get_string('gradingturnsaddedsuccess', 'local_th_bundleassign_api'),
                ];

                $results['data'][] = $user_result;
                continue;
            }

            // Process userinfo
            if ($userinfo) {
                if (isset($userinfo['username'])) {
                    $username = $userinfo['username'];
                } else {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('missingusername', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }

                if (isset($userinfo['userfullname'])) {
                    $userfullname = trim($userinfo['userfullname']);
                    if ($userfullname != '') {
                        if (strlen($userfullname) <= 200) {
                            $userfullname_arr = explode(" ", $userfullname);
                            if (count($userfullname_arr) < 2) {
                                $firstname = "User";
                                $lastname  = $userfullname_arr[0];
                            } else {
                                $firstname = trim(str_replace(end($userfullname_arr), "", $userfullname));
                                $lastname  = trim(end($userfullname_arr));
                            }
                            if (strlen($firstname) > 100) {
                                $user_result['userinfor']['status'] = 'error';
                                $user_result['userinfor']['message'] = get_string('firstnametoolong', 'local_th_bundleassign_api');
                                $results['data'][] = $user_result;
                                return $results;
                
                            }
                            if (strlen($lastname) > 100) {
                                $user_result['userinfor']['status'] = 'error';
                                $user_result['userinfor']['message'] = get_string('lastnametoolong', 'local_th_bundleassign_api');
                                $results['data'][] = $user_result;
                                return $results;
                            }
                        } else {
                            $user_result['userinfor']['status'] = 'error';
                            $user_result['userinfor']['message'] = get_string('fullnametoolong', 'local_th_bundleassign_api');
                            $results['data'][] = $user_result;
                            return $results;
                        }
                    } else {
                        $user_result['userinfor']['status'] = 'error';
                        $user_result['userinfor']['message'] = get_string('missingfullname', 'local_th_bundleassign_api');
                        $results['data'][] = $user_result;
                        return $results;
                    }
                } else {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('missingfullname', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }
    
                if (isset($userinfo['phonenumber'])) {
                    $phonenumber = trim($userinfo['phonenumber']);
                    if ($phonenumber === '') {
                        $user_result['userinfor']['status'] = 'error';
                        $user_result['userinfor']['message'] = get_string('invalidphone', 'local_th_bundleassign_api');
                        $results['data'][] = $user_result;
                        return $results;
                    } else {
                        $phone2      = $phonenumber;
                        $phonenumber = th_bundleassign_api_check_phone($phonenumber);
                        if ($phonenumber == false) {
                            $user_result['userinfor']['status'] = 'error';
                            $user_result['userinfor']['message'] = get_string('invalidphone', 'local_th_bundleassign_api');
                            $results['data'][] = $user_result;
                            return $results;
                        }
                        if (strlen($phone2) > 20) {
                            $user_result['userinfor']['status'] = 'error';
                            $user_result['userinfor']['message'] = get_string('phonetoolong', 'local_th_bundleassign_api');
                            $results['data'][] = $user_result;
                            return $results;
                        }
                    }
                } else {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('missingphone', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }
    
                if (isset($userinfo['email'])) {
                    $email = trim($userinfo['email']);
                    if ($email != ''){
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $user_result['userinfor']['status'] = 'error';
                            $user_result['userinfor']['message'] = get_string('invalidemail', 'local_th_bundleassign_api');
                            $results['data'][] = $user_result;
                            return $results;
                        } 
                    } else{
                        $user_result['userinfor']['status'] = 'error';
                        $user_result['userinfor']['message'] = get_string('missingemail', 'local_th_bundleassign_api');
                        $results['data'][] = $user_result;
                        return $results;
                    }
                } else {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('missingemail', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }
    
                if (isset($userinfo['th_crm_code'])) {
                    $th_crm_code = trim($userinfo['th_crm_code']);
                } else {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('missingcrmcode', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }
            } else {
                $user_result['userinfor']['status'] = 'error';
                $user_result['userinfor']['message'] = get_string('missingbuyerinfo', 'local_th_bundleassign_api');
                $results['data'][] = $user_result;
                return $results;
            }
    
            // Process courses_combo
            if ($courses_combo) {
                if (!is_array($courses_combo) or empty($courses_combo)) {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('invalidcourselist', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }
            }elseif ($combo_test) {
                if (!is_array($combo_test) or empty($combo_test)) {
                    $user_result['userinfor']['status'] = 'error';
                    $user_result['userinfor']['message'] = get_string('invalidcourselist', 'local_th_bundleassign_api');
                    $results['data'][] = $user_result;
                    return $results;
                }
            }
             else {
                $user_result['userinfor']['status'] = 'error';
                $user_result['userinfor']['message'] = get_string('missingcourses', 'local_th_bundleassign_api');
                $results['data'][] = $user_result;
                return $results;
            }
    
            // Check if user exists and process accordingly
            if ($user = $DB->get_record('user', array('username' => $username, 'deleted' => 0))) {
                $user_result['userinfor']['status'] = 'success';
                $user_result['userinfor']['message'] = get_string('accountexists', 'local_th_bundleassign_api');
                $user_result['userinfor']['th_crm_code'] = $userinfo['th_crm_code'];
                if ($hascompany && $companymap && !empty($companymap->lms_company_id)) {
                    $isusercompany = $dbman->table_exists('company_users') ? $DB->record_exists('company_users', ['companyid' => (int)$companymap->lms_company_id, 'userid' => $user->id]) : true;
                    if ($isusercompany) {
                        $user_result['userinfor']['message'] = 'Tài khoản đã tồn tại trong đơn vị!';
                    } else {
                        $user_result['userinfor']['status'] = 'error';
                        $user_result['userinfor']['message'] = 'Tài khoản đã tồn tại nhưng không thuộc đơn vị!';
                        $results['data'][] = $user_result;
                        return $results;
                    }
                }
            } else {
                // User creation and enrolment logic
                if ($existingphone = $DB->get_record('user', array('phone2' => $userinfo['phonenumber']))) {
                    $user_result['userinfor'] = array(
                        'status' => 'success',
                        'message' => get_string('phoneexists', 'local_th_bundleassign_api'),
                        'th_crm_code' => $userinfo['th_crm_code']
                    );
                    if ($hascompany && $companymap && !empty($companymap->lms_company_id)) {
                        $isusercompany = $dbman->table_exists('company_users') ? $DB->record_exists('company_users', ['companyid' => (int)$companymap->lms_company_id, 'userid' => $existingphone->id]) : true;
                        if ($isusercompany) {
                            $user_result['userinfor']['message'] = 'Số điện thoại đã tồn tại trong đơn vị!';
                        } else {
                            $user_result['userinfor']['status'] = 'error';
                            $user_result['userinfor']['message'] = 'Số điện thoại đã tồn tại nhưng không thuộc đơn vị!';
                            $results['data'][] = $user_result;
                            return $results;
                        }
                    }
                } elseif ($existingemail = $DB->get_record('user', array('email' => $userinfo['email']))) {
                    $user_result['userinfor'] = array(
                        'status' => 'success',
                        'message' => get_string('emailexists', 'local_th_bundleassign_api'),
                        'th_crm_code' => $userinfo['th_crm_code']
                    );
                    if ($hascompany && $companymap && !empty($companymap->lms_company_id)) {
                        $isusercompany = $dbman->table_exists('company_users') ? $DB->record_exists('company_users', ['companyid' => (int)$companymap->lms_company_id, 'userid' => $existingemail->id]) : true;
                        if ($isusercompany) {
                            $user_result['userinfor']['message'] = 'Email đã tồn tại trong đơn vị!';
                        } else {
                            $user_result['userinfor']['status'] = 'error';
                            $user_result['userinfor']['message'] = 'Email đã tồn tại nhưng không thuộc đơn vị!';
                            $results['data'][] = $user_result;
                            return $results;
                        }
                    }
                } else {
                    try {
                        // Create the user
                        $user = new stdClass();
                        $user->username = $username;
                        $user->email = $email;
                        $user->firstname = $firstname;
                        $user->lastname = $lastname;
                        $user->password = '';
                        $user->auth = 'manual';
                        $user->phone2 = $phonenumber;
                        $user->confirmed = 1;
                        $user->mnethostid = 1;
                        $user->institution = $userinfo['institution'] ?? '';
                        if ($hascompany && $companymap && !empty($companymap->lms_company_id)) {
                            $user->companyid = (int)$companymap->lms_company_id;
                        }
                        foreach ($profilefieldmap as $shortname => $apifield) {
                            $property = 'profile_field_' . $shortname;
                            $user->{$property} = $userinfo[$apifield] ?? '';
                        }

                        if ($hascompany && $companymap && !empty($companymap->lms_company_id) && class_exists('\company_user')) {
                            $companyid = (int)$companymap->lms_company_id;
                            $hascurrenteditingcompany = isset($SESSION->currenteditingcompany);
                            $previouseditingcompany = $hascurrenteditingcompany ? $SESSION->currenteditingcompany : null;
                            $hasfoundcompanyid = property_exists($CFG, 'foundcompanyid');
                            $previousfoundcompanyid = $hasfoundcompanyid ? $CFG->foundcompanyid : null;
                            $SESSION->currenteditingcompany = $companyid;
                            $CFG->foundcompanyid = $companyid;
                            try {
                                $user_id = \company_user::create($user);
                            } finally {
                                if ($hascurrenteditingcompany) {
                                    $SESSION->currenteditingcompany = $previouseditingcompany;
                                } else {
                                    unset($SESSION->currenteditingcompany);
                                }
                                if ($hasfoundcompanyid) {
                                    $CFG->foundcompanyid = $previousfoundcompanyid;
                                } else {
                                    unset($CFG->foundcompanyid);
                                }
                            }
                        } else {
                            $user_id = user_create_user($user, false, false);
                        }
                        $usernew    = $DB->get_record('user', array('id' => $user_id));

                        $fields = profile_get_user_fields_with_data($user_id);

                        foreach ($fields as $formfield) {
                            $field_name = $formfield->field->inputname; // Tên trường input
                            $shortname = $formfield->field->shortname; // Shortname của trường

                            $data = new stdClass();
                            $data->userid = $user_id;
                            $data->fieldid = $formfield->field->id;

                            // Kiểm tra và gán giá trị từ $userinfo vào dữ liệu
                            if (isset($profilefieldmap[$shortname]) && isset($userinfo[$profilefieldmap[$shortname]])) {
                                $data->data = $userinfo[$profilefieldmap[$shortname]];
                            } else {
                                $data->data = $formfield->field->defaultdata; // Dùng giá trị mặc định nếu không có
                            }

                            // Kiểm tra xem dữ liệu đã tồn tại trong DB chưa
                            if ($dataid = $DB->get_field('user_info_data', 'id', ['userid' => $data->userid, 'fieldid' => $data->fieldid])) {
                                // $data->id = $dataid; 
                                // $DB->update_record('user_info_data', $data);
                            } else {
                                $DB->insert_record('user_info_data', $data);
                            }
                        }

                        setnew_password_and_mail($usernew);
                        unset_user_preference('create_password', $usernew);
                        set_user_preference('auth_forcepasswordchange', 1, $usernew);
                        \core\event\user_created::create_from_userid($user_id)->trigger();

                        $user_result['userinfor'] = array(
                            'status' => 'success',
                            'message' => get_string('usercreated', 'local_th_bundleassign_api'),
                            'th_crm_code' => $userinfo['th_crm_code']
                        );
                    } catch (Exception $e) {
                        $user_result['userinfor'] = array(
                            'status' => 'error',
                            'message' => get_string('usercreatefailed', 'local_th_bundleassign_api', $e->getMessage()),
                            'th_crm_code' => $userinfo['th_crm_code']
                        );
                    }
                }
            }
    
            // Enroll the user into courses
            $sql = "SELECT * FROM {user} 
                    WHERE deleted = 0 
                    AND (username = :username OR email = :email OR phone2 = :phone2)";
    
            $params = [
                'username' => $username,
                'email' => $email,
                'phone2' => $phone2,
            ];
    
            if ($user = $DB->get_record_sql($sql, $params)) {
                $user_id = $user->id;
                // Nếu user đang bị suspend thì mở lại trước khi enrol
                if (isset($user->suspended) && (int)$user->suspended === 1) {
                    $updateuser = new stdClass();
                    $updateuser->id = $user_id;
                    $updateuser->suspended = 0;
                    $DB->update_record('user', $updateuser);

                    if (!empty($user_result['userinfor']['message'])) {
                        $user_result['userinfor']['message'] .= ' ' . get_string('userunsuspended', 'local_th_bundleassign_api');
                    } else {
                        $user_result['userinfor']['status'] = 'success';
                        $user_result['userinfor']['message'] = get_string('userunsuspended', 'local_th_bundleassign_api');
                        $user_result['userinfor']['th_crm_code'] = $userinfo['th_crm_code'] ?? '';
                    }

                    // cập nhật lại object user để xử lý tiếp trong runtime
                    $user->suspended = 0;
                }
                $has_error = false;
                if (!empty($courses_combo)) {
                    $courses_to_assign = array_filter($courses_combo, static function($course_combo) {
                        $type = strtolower(trim($course_combo['type'] ?? 'combo'));

                        return $type !== 'service'
                            || !empty($course_combo['is_introductory_course'])
                            || ((int)($course_combo['sequence_stage'] ?? 0) === 1
                                && (int)($course_combo['sequence_slot'] ?? 0) === 1);
                    });
                    $waiting_service_courses = array_filter($courses_combo, static function($course_combo) {
                        $type = strtolower(trim($course_combo['type'] ?? 'combo'));

                        return $type === 'service'
                            && empty($course_combo['is_introductory_course'])
                            && ((int)($course_combo['sequence_stage'] ?? 0) !== 1
                                || (int)($course_combo['sequence_slot'] ?? 0) !== 1);
                    });

                    // Resolve one stable assignment date.
                    $target_course_combo = array_filter(
                        $courses_to_assign,
                        fn($c) => $c['is_introductory_course'] ?? false
                    );
                    $target_course_combo = reset($target_course_combo);

                    $assignmentdate = 0;
                    $assignmentstudytimeunit = \local_th_bundleassign_api\service\study_time_calculator::UNIT_MONTH;
                    $existingassignment = null;
                    if ($target_course_combo) {
                        $comboshortname = trim((string)($target_course_combo['course_combo_shortname'] ?? ''));
                        if ($comboshortname !== '') {
                            $existingassignment = $DB->get_record(
                                'th_bundleassign_api',
                                [
                                    'userid' => $user_id,
                                    'combo_shortname' => $comboshortname,
                                ],
                                '*',
                                IGNORE_MISSING
                            );

                            $incomingdateassign = (int)($target_course_combo['date_assign'] ?? 0);
                            $assignmenttype = strtolower(trim((string)($target_course_combo['type'] ?? 'combo')));
                            if ($incomingdateassign > 0) {
                                // E2 sends the date boundary in UTC, while LMS business dates
                                // are interpreted in UTC+7. Shift it back 7 hours once when
                                // normalising the incoming E2 assignment date.
                                $assignmentdate = $incomingdateassign - (7 * HOURSECS);
                            } elseif ($existingassignment) {
                                // Preserve legacy date_assign = 0 instead of silently resetting
                                // an already-processed order to the current time.
                                $assignmentdate = (int)$existingassignment->date_assign;
                            } elseif ($assignmenttype === 'service') {
                                // Compensating Service order: if Slot 1 was already assigned manually,
                                // use its actual start date as the combo start. Do not alter that
                                // existing manual enrolment or its expiry.
                                $slot1start = self::get_existing_first_slot_start(
                                    (int)$user_id,
                                    $comboshortname
                                );
                                $assignmentdate = $slot1start > 0 ? $slot1start : time();
                            } else {
                                // New non-Service order with date_assign = 0 uses processing time.
                                $assignmentdate = time();
                            }

                            if ($existingassignment) {
                                $assignmentstudytimeunit = \local_th_bundleassign_api\service\study_time_calculator::normalise_unit(
                                    $existingassignment->study_time_unit ?? 'month'
                                );
                            } else {
                                $assignmentstudytimeunit = \local_th_bundleassign_api\service\study_time_calculator::get_default_unit();
                            }
                        }
                    }

                    foreach ($courses_to_assign as $course_combo) {
                        $course = $DB->get_record('course', [
                            'shortname' => $course_combo['course'],
                        ]);
                    
                        if (!$course) {
                            $user_result['courses'][] = [
                                'courseshortname' => $course_combo['course'],
                                'status' => 'error',
                                'message' => get_string('coursenotfound', 'local_th_bundleassign_api'),
                                'course_combo_shortname' => $course_combo['course_combo_shortname']
                            ];
                            $has_error = true;
                        } else if ($hascompany && $companymap && !empty($companymap->lms_company_id)) {
                            $hascompanycourse = $dbman->table_exists('company_course');
                            $hasiomadcourses = $dbman->table_exists('iomad_courses');
                            $iscompanycourse = $hascompanycourse ? $DB->record_exists('company_course', ['companyid' => (int)$companymap->lms_company_id, 'courseid' => (int)$course->id]) : true;
                            $isopencourse = $hasiomadcourses ? $DB->record_exists('iomad_courses', ['courseid' => (int)$course->id, 'shared' => 1]) : false;
                            if ($hascompanycourse && !$iscompanycourse && !$isopencourse) {
                                $user_result['courses'][] = [
                                    'courseshortname' => $course_combo['course'],
                                    'status' => 'error',
                                    'message' => 'Khóa học không thuộc đơn vị!',
                                    'course_combo_shortname' => $course_combo['course_combo_shortname']
                                ];
                                $has_error = true;
                            }
                        }
                    }

                    if ($has_error) {
                        foreach ($courses_to_assign as $course_combo) {
                            $course = $DB->get_record('course', [
                                'shortname' => $course_combo['course'],

                            ]);
                            
                            if ($course) {
                                $user_result['courses'][] = [
                                    'courseshortname' => $course_combo['course'],
                                    'status' => 'error',
                                    'message' => get_string('courseprograminvalid', 'local_th_bundleassign_api'),
                                    'course_combo_shortname' => $course_combo['course_combo_shortname']
                                ];
                            }
                        }
            
                        // Trả kết quả ngay khi có lỗi
                        $results['data'][] = $user_result;
                        return $results;
                    }

                    foreach ($courses_to_assign as $course_combo) {
                        if($course_combo['is_introductory_course'] == false) {
                            $course = $DB->get_record('course', [
                                'shortname' => $course_combo['course'],

                            ]);
                            $context = $course ? context_course::instance($course->id, IGNORE_MISSING) : null;
                            $instance = $course ? $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual']) : null;
        
                            if (!$course) {
                                $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'error', 'message' => get_string('coursenotfound', 'local_th_bundleassign_api'), 'course_combo_shortname' => $course_combo['course_combo_shortname']];
                                $has_error = true;
                            } elseif (is_enrolled($context, $user_id)) {
                                $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'success', 'message' => get_string('alreadyenrolled', 'local_th_bundleassign_api'), 'course_combo_shortname' => $course_combo['course_combo_shortname']];
                                $has_error = false;
                            } else {
                                if (!$has_error) {
                                    if (isset($course_combo['is_introductory_course']) && $course_combo['is_introductory_course'] == false) { 
                                        if($course_combo['is_assign'] == false) {
                                            $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'success', 'message' => get_string('waitingforcompletion', 'local_th_bundleassign_api'), 'course_combo_shortname' => $course_combo['course_combo_shortname']];
                                        }else {
                                            $course = $DB->get_record('course', [
                                                'shortname' => $course_combo['course'],
                
                                            ]);
                                            
                                            $context = $course ? context_course::instance($course->id, IGNORE_MISSING) : null;
                                            
                                            if ($instance) {
                                                try {                         
                                                    $plugin = enrol_get_plugin('manual');
                                                    $timestart = time();

                                                    $dateAssign = $assignmentdate > 0
                                                        ? $assignmentdate
                                                        : $timestart;
                                                    $coursetype = strtolower(trim($course_combo['type'] ?? 'combo'));
                                                    if ($coursetype === 'service') {
                                                        $timeend = \local_th_bundleassign_api\service\study_time_calculator::calculate_service_timeend(
                                                            $dateAssign,
                                                            (int)$course_combo['study_time'],
                                                            $assignmentstudytimeunit
                                                        );
                                                    } else {
                                                        $timeend = \local_th_bundleassign_api\service\study_time_calculator::calculate_timeend(
                                                            $dateAssign,
                                                            (int)$course_combo['study_time'],
                                                            $assignmentstudytimeunit
                                                        );
                                                    }

                                                    // $timeend = strtotime("+" . ($course_combo['study_time'] ?? 0) . " months", $timestart);
                                                    $plugin->enrol_user($instance, $user_id, 5, $timestart, $timeend);
                                                    $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'success', 'message' => get_string('enrolsuccess', 'local_th_bundleassign_api'), 'course_combo_shortname' => $course_combo['course_combo_shortname'], 'study_time' => $course_combo['study_time']];
                                                } catch (Exception $e) {
                                                    $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'error', 'message' => get_string('enrolfailed', 'local_th_bundleassign_api', $e->getMessage()), 'course_combo_shortname' => $course_combo['course_combo_shortname']];
                                                }
                                            } 
                                            else {
                                                $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'error', 'message' => get_string('manualenrolnotfound', 'local_th_bundleassign_api'), 'course_combo_shortname' => $course_combo['course_combo_shortname']];
                                            }
                                        }                           
                                    }
                                }else{
                                    if (isset($course_combo['is_introductory_course']) && $course_combo['is_introductory_course'] == false) {
                                        $user_result['courses'][] = ['courseshortname' => $course_combo['course'], 'status' => 'error', 'message' => get_string('courseprograminvalid', 'local_th_bundleassign_api'), 'course_combo_shortname' => $course_combo['course_combo_shortname']];
                                        $has_error = true;
                                    }
                                }
                            }
                        }
                        
                    }
                    
                    // If no error, handle introductory courses as needed.
                    if ($target_course_combo) {
                        
                        $course = $DB->get_record('course', [
                            'shortname' => $target_course_combo['course'],
                        ]);
                        $instance = $course ? $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual']) : null;
                        $context = $course ? context_course::instance($course->id, IGNORE_MISSING) : null;

                        // if (is_enrolled($context, $user_id)) {
                           
                        //     $user_result['courses'][] = ['courseshortname' => $target_course_combo['course'], 'status' => 'success', 'message' => 'Người dùng đã đăng ký khóa học này!', 'course_combo_shortname' => $target_course_combo['course_combo_shortname']];
                        // }
                        if(!$course) {
                            $user_result['courses'][] = ['courseshortname' => $target_course_combo['course'], 'status' => 'error', 'message' => get_string('coursenotfound', 'local_th_bundleassign_api'), 'course_combo_shortname' => $target_course_combo['course_combo_shortname']];
                        }
                        elseif ($course && $instance) {
                            try {
                                if (!$has_error) {
                                    $plugin = enrol_get_plugin('manual');
                                    $timestart = time();
                                    // $timeend = strtotime("+" . ($target_course_combo['study_time'] ?? 0) . " months", $timestart);

                                    $dateAssign = $assignmentdate > 0
                                        ? $assignmentdate
                                        : $timestart;
                                    $targettype = strtolower(trim($target_course_combo['type'] ?? 'combo'));
                                    if ($targettype === 'service') {
                                        $timeend = \local_th_bundleassign_api\service\study_time_calculator::calculate_service_timeend(
                                            $dateAssign,
                                            (int)$target_course_combo['study_time'],
                                            $assignmentstudytimeunit
                                        );
                                    } else {
                                        $timeend = \local_th_bundleassign_api\service\study_time_calculator::calculate_timeend(
                                            $dateAssign,
                                            (int)$target_course_combo['study_time'],
                                            $assignmentstudytimeunit
                                        );
                                    }
    
                                    $plugin->enrol_user($instance, $user_id, 5, $timestart, $timeend); // ID vai trò sinh viên = 5
                                    
                                    $record = (object)[
                                        'userid' => $user_id,
                                        'combo_shortname' => $target_course_combo['course_combo_shortname'],
                                        'date_assign' => $assignmentdate,
                                        'study_time' => $target_course_combo['study_time'],
                                        'study_time_unit' => $assignmentstudytimeunit,
                                        'status' => 1,
                                        'type' => strtolower(trim($target_course_combo['type'] ?? 'combo')) === 'service'
                                            ? 'service' : 'combo',
                                        'all_remote_course' => json_encode($courses_combo),
                                    ];
                                    $data = $DB->get_record('th_bundleassign_api', array('userid' => $user_id, 'combo_shortname' => $target_course_combo['course_combo_shortname']), '*', IGNORE_MISSING);
                                    
                                    if ($data) {
                                        $data->status = 1;
                                        $data->date_assign = $assignmentdate;
                                        $data->study_time = $target_course_combo['study_time'];
                                        $data->study_time_unit = $record->study_time_unit;
                                        $data->type = $record->type;
                                        $data->all_remote_course = $record->all_remote_course;
                                        $DB->update_record('th_bundleassign_api', $data);
                                        $assignmentid = (int)$data->id;
                                    } else {
                                        $assignmentid = (int)$DB->insert_record('th_bundleassign_api', $record);
                                    }

                                    // Service slot tracking is event-driven. This event is deliberately
                                    // lightweight: observers should only queue background work. The
                                    // completion plugin will verify that Slot 1 was actually enrolled
                                    // before creating progress, so this event never repairs enrolment.
                                    if ($record->type === 'service' && $assignmentid > 0) {
                                        $event = \local_th_bundleassign_api\event\service_assignment_ready::create([
                                            'context' => \context_system::instance(),
                                            'objectid' => $assignmentid,
                                            'relateduserid' => $user_id,
                                            'other' => [
                                                'combo_shortname' => $target_course_combo['course_combo_shortname'],
                                            ],
                                        ]);
                                        $event->trigger();
                                    }

                                    $user_result['courses'][] = ['courseshortname' => $target_course_combo['course'], 'status' => 'success', 'message' => get_string('enrolsuccess', 'local_th_bundleassign_api'), 'course_combo_shortname' => $target_course_combo['course_combo_shortname'], 'study_time' => $target_course_combo['study_time']];
                                } else {
                                    $user_result['courses'][] = ['courseshortname' => $target_course_combo['course'], 'status' => 'error', 'message' => get_string('introductorynotassigned', 'local_th_bundleassign_api'), 'course_combo_shortname' => $target_course_combo['course_combo_shortname'], 'study_time' => $target_course_combo['study_time']];
                                }
                            } catch (Exception $e) {
                                $user_result['courses'][] = ['courseshortname' => $target_course_combo['course'], 'status' => 'error', 'message' => get_string('enrolfailed', 'local_th_bundleassign_api', $e->getMessage()), 'course_combo_shortname' => $target_course_combo['course_combo_shortname']];
                            }
                        } 
                        else {
                            $user_result['courses'][] = ['courseshortname' => $target_course_combo['course'], 'status' => 'error', 'message' => get_string('manualenrolnotfound', 'local_th_bundleassign_api'), 'course_combo_shortname' => $target_course_combo['course_combo_shortname']];
                        }
                    }

                    foreach ($waiting_service_courses as $waitingcourse) {
                        $user_result['courses'][] = [
                            'courseshortname' => $waitingcourse['course'],
                            'status' => 'success',
                            'message' => get_string('waitingforcompletion', 'local_th_bundleassign_api'),
                            'course_combo_shortname' => $waitingcourse['course_combo_shortname'],
                        ];
                    }
                } else { 
                    foreach ($combo_test as $course_item) {
                        $course = $DB->get_record('course', [
                            'shortname' => $course_item['default_code'],
                        ]);
                
                        if (!$course) {
                            $user_result['courses'][] = [
                                'courseshortname' => $course_item['default_code'],
                                'status' => 'error',
                                'message' => get_string('coursenotfound', 'local_th_bundleassign_api'),
                                'course_combo_shortname' => '' 
                            ];
                            continue;
                        }
                
                        $context = context_course::instance($course->id, IGNORE_MISSING);
                        $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual']);
                
                        if (is_enrolled($context, $user_id)) {
                            $user_result['courses'][] = [
                                'courseshortname' => $course_item['default_code'],
                                'status' => 'success',
                                'message' => get_string('alreadyenrolled', 'local_th_bundleassign_api'),
                                'course_combo_shortname' => '' 
                            ];
                        } else {
                            if ($instance) {
                                try {
                                    $plugin = enrol_get_plugin('manual');
                                    $timestart = time();
                                    $timeend = $timestart + ((int)($course_item['study_time'] ?? 0) * 86400);
                
                                    $plugin->enrol_user($instance, $user_id, 5, $timestart, $timeend);
                
                                    $user_result['courses'][] = [
                                        'courseshortname' => $course_item['default_code'],
                                        'status' => 'success',
                                        'message' => get_string('enrolsuccess', 'local_th_bundleassign_api'),
                                        'study_time' => $course_item['study_time'],
                                        'course_combo_shortname' => $course_item['course_combo_shortname'] 
                                    ];
                                } catch (Exception $e) {
                                    $user_result['courses'][] = [
                                        'courseshortname' => $course_item['default_code'],
                                        'status' => 'error',
                                        'message' => get_string('enrolfailed', 'local_th_bundleassign_api', $e->getMessage()),
                                        'course_combo_shortname' => $course_item['course_combo_shortname'] 
                                    ];
                                }
                            } else {
                                $user_result['courses'][] = [
                                    'courseshortname' => $course_item['default_code'],
                                    'status' => 'error',
                                    'message' => get_string('manualenrolnotfound', 'local_th_bundleassign_api'),
                                    'course_combo_shortname' => $course_item['course_combo_shortname'] 
                                ];
                            }
                        }
                    }
                }

                if ($gradingturns > 0) {
                    $processedturns = block_th_assign_grading_add_turns(
                        $user_id,
                        $gradingturns
                    );

                    $turnrecord = $DB->get_record(
                        'th_assign_turns',
                        ['userid' => $user_id],
                        'unused',
                        IGNORE_MISSING
                    );

                    $user_result['grading_turns'] = [
                        'requested' => $gradingturns,
                        'processed' => $processedturns,
                        'remaining' => $turnrecord ? (int)$turnrecord->unused : 0,
                        'status' => 'success',
                        'message' => get_string('gradingturnsaddedsuccess', 'local_th_bundleassign_api'),
                    ];
                }
            }
    
            $results['data'][] = $user_result; // Add the current user result to the main data array
        }
    
        return $results;
    }
    
    
    /**
     * Returns description of method result value.
     *
     * @return external_description
     * @since Moodle 2.2
     */

    public static function enrolcourse_returns() {
        return new external_single_structure(
            array(
                'data' => new external_multiple_structure(  // Thêm khóa 'data' bao bọc kết quả trả về
                    new external_single_structure(
                        array(
                            'company' => new external_value(PARAM_TEXT, 'Company validation message', VALUE_OPTIONAL),
                            'userinfor' => new external_single_structure(
                                array(
                                    'status' => new external_value(PARAM_TEXT, 'The status of user creation or update'),
                                    'message' => new external_value(PARAM_TEXT, 'The message related to user creation or update'),
                                    'th_crm_code' => new external_value(PARAM_TEXT, 'CRM code of the user')  // Thêm 'th_crm_code' nếu cần
                                )
                            ),
                            'courses' => new external_multiple_structure(
                                new external_single_structure(
                                    array(
                                        'courseshortname' => new external_value(PARAM_TEXT, 'The short name of the course'),
                                        'status' => new external_value(PARAM_TEXT, 'The status of enrolment'),
                                        'message' => new external_value(PARAM_TEXT, 'The message about the course enrolment'),
                                        'course_combo_shortname' => new external_value(PARAM_TEXT, 'The short name of the combo course')
                                    )
                                )
                            ),
                            'grading_turns' => new external_single_structure(
                                [
                                    'requested' => new external_value(
                                        PARAM_INT,
                                        'Requested grading turns'
                                    ),
                                    'processed' => new external_value(
                                        PARAM_INT,
                                        'Actually processed grading turns'
                                    ),
                                    'remaining' => new external_value(
                                        PARAM_INT,
                                        'Remaining grading turns'
                                    ),
                                    'status' => new external_value(
                                        PARAM_TEXT,
                                        'Processing status'
                                    ),
                                    'message' => new external_value(
                                        PARAM_TEXT,
                                        'Processing message'
                                    ),
                                ],
                                'Grading turns processing result',
                                VALUE_OPTIONAL
                            ),
                        )
                    )
                )
            )
        );
    }
    

    /**
     * Returns description of method parameters
     *
     * @return external_function_parameters
     * @since Moodle 2.2
     */
    public static function unenrolcourse_parameters() {
        return new external_function_parameters(
            array(
                'unenrol' => new external_single_structure(
                    array(
                        'company_code' => new external_value(PARAM_TEXT, 'Sambala company code', VALUE_OPTIONAL),
                        'username' => new external_value(PARAM_TEXT, 'The username of the user to unenrol'),
                        'course_combo_shortname' => new external_value(PARAM_TEXT, 'The short name of the course combo', VALUE_DEFAULT, ''),
                        'courseshortname' => new external_multiple_structure(
                            new external_value(PARAM_TEXT, 'The short name of a course'),
                            'List of course shortnames to unenrol from'
                        ),
                        'grading_turns' => new external_single_structure(
                            [
                                'value' => new external_value(
                                    PARAM_INT,
                                    'Number of grading turns to remove',
                                    VALUE_REQUIRED
                                ),
                            ],
                            'Grading turns information',
                            VALUE_OPTIONAL
                        ),
                    )
                )
            )
        );
    }
    
    /**
     * [unenrolcourse] Gán học viên vào khóa học
     * @param   [array] $unenrol  Mảng các giá trị(userfullname,phonenumber,email,
     * courseshortname,campaigncode,campaignname,courseprice,ordercode,ordername,description,totalprice)
     * @return  [stdClass]
     */
    public static function unenrolcourse($unenrol) {
        return self::run_logged_operation('unenrol', $unenrol, function() use ($unenrol) {
            return self::unenrolcourse_internal($unenrol);
        });
    }

    private static function unenrolcourse_internal($unenrol) {
        global $DB;
    
        // Validate the input parameters
        $params = self::validate_parameters(self::unenrolcourse_parameters(), ['unenrol' => $unenrol]);
    
        // Extract the input values
        $username = $params['unenrol']['username'];
        $companycode = isset($params['unenrol']['company_code']) ? trim((string)$params['unenrol']['company_code']) : '';
        $course_combo_shortname = $params['unenrol']['course_combo_shortname'];
        $courseshortnames = $params['unenrol']['courseshortname'];
        $gradingturns =
            isset($params['unenrol']['grading_turns'])
                ? (int)$params['unenrol']['grading_turns']['value']
                : 0;

        $companymsg = '';
        $hascompany = false;
        $lmscompanyid = 0;
        $dbman = $DB->get_manager();
        if ($companycode !== '') {
            if (!$dbman->table_exists('th_company')) {
                return ['company' => 'Đơn vị chưa được đồng bộ.', 'usename' => $username, 'course_combo' => []];
            }
            $companymap = $DB->get_record('th_company', ['company_code' => $companycode], 'id,lms_company_id', IGNORE_MISSING);
            if (!$companymap || empty($companymap->lms_company_id)) {
                return ['company' => 'Đơn vị chưa được đồng bộ.', 'usename' => $username, 'course_combo' => []];
            }
            $companymsg = 'Đơn vị hợp lệ.';
            $hascompany = true;
            $lmscompanyid = (int)$companymap->lms_company_id;
        }
    
        // Check if the user exists
        $user = $DB->get_record('user', ['username' => $username], 'id, username');
        if (!$user) {
            throw new invalid_parameter_exception("User with username '{$username}' not found.");
        }
        if ($hascompany) {
            $isusercompany = $dbman->table_exists('company_users') ? $DB->record_exists('company_users', ['companyid' => $lmscompanyid, 'userid' => $user->id]) : true;
            if (!$isusercompany) {
                return ['company' => $companymsg, 'usename' => "Người dùng có username '{$username}' không thuộc đơn vị.", 'course_combo' => []];
            }
        }

        if (
            isset($params['unenrol']['grading_turns'])
            && $gradingturns < 0
        ) {
            throw new invalid_parameter_exception(
                get_string(
                    'invalidgradingturns',
                    'local_th_bundleassign_api'
                )
            );
        }

        $hasgradingturns = $gradingturns > 0;

        if (empty($courseshortnames) && !$hasgradingturns) {
            throw new invalid_parameter_exception(
                get_string(
                    'noactiontoprocess',
                    'local_th_bundleassign_api'
                )
            );
        }
    
        // Prepare results for each course
        $course_combo_results = [];
    
        foreach ($courseshortnames as $courseshortname) {
            $courseshortname = trim($courseshortname);
    
            // Default result structure
            $result = [
                'status' => 'failed',
                'courseshortname' => $courseshortname,
                'message' => '',
                'course_combo_shortname' => $course_combo_shortname
            ];
    
            if (empty($courseshortname)) {
                $result['message'] = 'Course shortname is empty';
                $course_combo_results[] = $result;
                continue;
            }
    
            // Get the course record
            $course = $DB->get_record('course', ['shortname' => $courseshortname], 'id, shortname');
            if (!$course) {
                $result['message'] = 'Course not found';
                $course_combo_results[] = $result;
                continue;
            }
    
            // Attempt to unenrol the user from the course
            $enrol = enrol_get_plugin('manual');
            if ($enrol && $user && $course) {
                $instances = enrol_get_instances($course->id, true);
                $unenrolled = false;
    
                foreach ($instances as $instance) {
                    if ($instance->enrol === 'manual') {
                        $enrol->unenrol_user($instance, $user->id);
                        $unenrolled = true;
                        break;
                    }
                }
    
                if ($unenrolled && $user) {
                    $result['status'] = 'success';
                    $result['message'] = 'Unenrolled successfully';
                
                    $data = $DB->get_record('th_bundleassign_api', array('userid' => $user->id, 'combo_shortname' => $course_combo_shortname), '*', IGNORE_MISSING);
                    
                    if ($data) {
                        $DB->delete_records('th_bundleassign_api', array('id' => $data->id)); // Xóa bản ghi
                    }
                
                } else {
                    $result['message'] = 'No valid enrolment instances found';
                }
                
            } else {
                $result['message'] = 'Enrol plugin not found';
            }
    
            // Append the result
            $course_combo_results[] = $result;
        }

        $gradingresult = null;

        // Grading-turn removal is an independent action and is processed once per request.
        if ($gradingturns > 0) {
            // Only used to distinguish "no grading-turn record" from
            // "record exists but there are not enough unused turns".
            $turnrecordexists = $DB->record_exists(
                'th_assign_turns',
                ['userid' => $user->id]
            );

            $removeresult = block_th_assign_grading_remove_turns(
                $user->id,
                $gradingturns
            );

            $processed = (int)$removeresult['processed'];
            $remaining = (int)$removeresult['remaining'];
            $exceeded = !empty($removeresult['exceeded']);

            // Number of unused turns available before removal.
            // Example: had 3, removed 2, remaining 1 => 2 + 1 = 3.
            $unusedbefore = $processed + $remaining;

            if (!$turnrecordexists) {
                $status = 'warning';
                $message = get_string(
                    'nogradingturnstoremove',
                    'local_th_bundleassign_api'
                );
            } elseif ($exceeded) {
                $status = 'warning';
                $message = get_string(
                    'requestedgradingturnsexceedremaining',
                    'local_th_bundleassign_api',
                    [
                        'remaining' => $unusedbefore,
                        'processed' => $processed,
                    ]
                );
            } else {
                $status = 'success';
                $message = get_string(
                    'gradingturnsremovedsuccess',
                    'local_th_bundleassign_api'
                );
            }

            $gradingresult = [
                'requested' => (int)$removeresult['requested'],
                'processed' => $processed,
                'remaining' => $remaining,
                'status' => $status,
                'message' => $message,
            ];
        }

        // Keep the historical "usename" response key for backward compatibility.
        $response = [
            'company' => $companymsg,
            'usename' => $username,
            'course_combo' => $course_combo_results,
        ];

        if ($gradingresult !== null) {
            $response['grading_turns'] = $gradingresult;
        }

        return $response;
    }
    
    /**
     * Returns description of method result value.
     *
     * @return external_description
     * @since Moodle 2.2
     */
    public static function unenrolcourse_returns() {
        return new external_single_structure(
            array(
                'company' => new external_value(PARAM_TEXT, 'Company validation message', VALUE_OPTIONAL),
                'usename' => new external_value(PARAM_TEXT, 'The username of the user'),
                'course_combo' => new external_multiple_structure(
                    new external_single_structure(
                        array(
                            'status' => new external_value(PARAM_TEXT, 'The status of the unenrolment (success or failed)'),
                            'courseshortname' => new external_value(PARAM_TEXT, 'The short name of the course'),
                            'message' => new external_value(PARAM_TEXT, 'Message related to the unenrolment result'),
                            'course_combo_shortname' => new external_value(PARAM_TEXT, 'The short name of the combo course')
                        )
                    )
                ),
                'grading_turns' => new external_single_structure(
                    [
                        'requested' => new external_value(PARAM_INT, 'Requested grading turns'),
                        'processed' => new external_value(PARAM_INT, 'Actually processed grading turns'),
                        'remaining' => new external_value(PARAM_INT, 'Remaining unused grading turns'),
                        'status' => new external_value(PARAM_TEXT, 'Processing status'),
                        'message' => new external_value(PARAM_TEXT, 'Processing message'),
                    ],
                    'Grading turns processing result',
                    VALUE_OPTIONAL
                )
            )
        );
    }


    public static function test_connection_parameters() {
        return new external_function_parameters([]);
    }

    public static function test_connection() {
        try {
            global $DB;
            $DB->get_record_select('user', 'id = 1');
            return ['status' => 'success', 'message' => 'API is reachable'];
        } catch (Exception $e) {
            return ['status' => 'failed', 'message' => 'API connection failed: ' . $e->getMessage()];
        }
    }

    public static function test_connection_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_TEXT, 'API connection status'),
            'message' => new external_value(PARAM_TEXT, 'API connection message')
        ]);
    }

    public static function updateuser_parameters() {
        return new external_function_parameters([
            'userinfo' => new external_single_structure([
                'userfullname' => new external_value(PARAM_TEXT,  'User fullname', VALUE_OPTIONAL),
                'phonenumber'  => new external_value(PARAM_TEXT,  'Phone number', VALUE_OPTIONAL),
                'email'        => new external_value(PARAM_EMAIL, 'User email', VALUE_OPTIONAL),
                'th_crm_code'  => new external_value(PARAM_TEXT,  'CRM code', VALUE_REQUIRED),
                'th_dob'       => new external_value(PARAM_TEXT,  'Date of birth (YYYY-MM-DD)', VALUE_OPTIONAL),
    
                // NEW (OPTIONAL)
                'institution'       => new external_value(PARAM_TEXT, 'Institution', VALUE_OPTIONAL),
                'th_student_code'   => new external_value(PARAM_TEXT, 'Student code', VALUE_OPTIONAL),
                'th_student_class'  => new external_value(PARAM_TEXT, 'Student class', VALUE_OPTIONAL),
                'th_student_cohort' => new external_value(PARAM_TEXT, 'Student cohort', VALUE_OPTIONAL),
            ], 'User information'),
        ]);
    }
    
    public static function updateuser($userinfo) {
        global $DB, $CFG;
    
        require_once $CFG->libdir . '/enrollib.php';
        require_once $CFG->dirroot . '/user/lib.php';
    
        $results = ['message' => '', 'status' => ''];
        $crmshortname = th_bundleassign_api_profile_field_shortname('th_crm_code');
        $dobshortname = th_bundleassign_api_profile_field_shortname('th_dob');
        $roleshortname = th_bundleassign_api_profile_field_shortname('th_user_role');
        $studentcodeshortname = th_bundleassign_api_profile_field_shortname('th_student_code');
        $studentclassshortname = th_bundleassign_api_profile_field_shortname('th_student_class');
        $studentcohortshortname = th_bundleassign_api_profile_field_shortname('th_student_cohort');
    
        // Init vars to avoid notices.
        $firstname = null; $lastname = null;
        $phonenumber = null; $phone2 = null;
        $email = null;
        $th_crm_code = null;
    
        // NEW optional vars
        $institution = null;
        $th_student_code = null;
        $th_student_class = null;
        $th_student_cohort = null;
    
        // Helper: upsert custom profile field (user_info_data).
        $upsert_profile_field = function(int $userid, string $shortname, string $value) use ($DB, &$results) {
            $field = $DB->get_record('user_info_field', ['shortname' => $shortname], '*', IGNORE_MISSING);
            if (!$field) {
                $results['message'] .= get_string('fieldnotfound', 'local_th_bundleassign_api', $shortname) . ' ';
                $results['status'] = 'error';
                return;
            }
    
            $existing = $DB->get_record('user_info_data', ['userid' => $userid, 'fieldid' => $field->id], '*', IGNORE_MISSING);
            if ($existing) {
                $existing->data = $value;
                $DB->update_record('user_info_data', $existing);
            } else {
                $newdata = new stdClass();
                $newdata->userid     = $userid;
                $newdata->fieldid    = $field->id;
                $newdata->data       = $value;
                $newdata->dataformat = 0;
                $DB->insert_record('user_info_data', $newdata);
            }
        };
    
        if (empty($userinfo) || !is_array($userinfo)) {
            $results['message'] .= get_string('nochangeinfo', 'local_th_bundleassign_api') . ' ';
            $results['status'] = 'error';
            return $results;
        }
    
        // === VALIDATE INPUTS (giữ logic cũ: chỉ xử lý khi field có dữ liệu) ===
    
        // Họ tên
        if (array_key_exists('userfullname', $userinfo) && trim((string)$userinfo['userfullname']) !== '') {
            $userfullname = trim($userinfo['userfullname']);
            if ($userfullname !== '') {
                if (strlen($userfullname) <= 200) {
                    $userfullname_arr = explode(' ', $userfullname);
                    if (count($userfullname_arr) < 2) {
                        $firstname = 'User';
                        $lastname  = $userfullname_arr[0];
                    } else {
                        $firstname = trim(str_replace(end($userfullname_arr), '', $userfullname));
                        $lastname  = trim(end($userfullname_arr));
                    }
    
                    if (strlen($firstname) > 100) {
                        $results['message'] .= get_string('firstnametoolong', 'local_th_bundleassign_api') . ' ';
                        $results['status'] = 'error';
                    }
                    if (strlen($lastname) > 100) {
                        $results['message'] .= get_string('lastnametoolong', 'local_th_bundleassign_api') . ' ';
                        $results['status'] = 'error';
                    }
                } else {
                    $results['message'] .= get_string('fullnametoolong', 'local_th_bundleassign_api') . ' ';
                    $results['status'] = 'error';
                }
            } else {
                $results['message'] .= get_string('missingfullname', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            }
        }
    
        // Số điện thoại
        if (array_key_exists('phonenumber', $userinfo) && trim((string)$userinfo['phonenumber']) !== '') {
            $phonenumber = trim($userinfo['phonenumber']);
            if ($phonenumber === '') {
                $results['message'] .= get_string('invalidphone', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            } else {
                $phone2 = $phonenumber;
                $phonenumber = th_bundleassign_api_check_phone($phonenumber);
                if ($phonenumber == false) {
                    $results['message'] .= get_string('invalidphone', 'local_th_bundleassign_api') . ' ';
                    $results['status'] = 'error';
                }
                if (strlen($phone2) > 20) {
                    $results['message'] .= get_string('phonetoolong', 'local_th_bundleassign_api') . ' ';
                    $results['status'] = 'error';
                }
            }
        }
    
        // Email is a partial update: an omitted or empty value must keep the current email.
        if (array_key_exists('email', $userinfo) && trim((string)$userinfo['email']) !== '') {
            $emailraw = trim((string)$userinfo['email']);
            if (!filter_var($emailraw, FILTER_VALIDATE_EMAIL)) {
                $results['message'] .= get_string('invalidemail', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            } else if (strlen($emailraw) > 100) {
                $results['message'] .= get_string('emailtoolong', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            } else {
                $email = $emailraw;
            }
        }
    
        // CRM code (REQUIRED)
        if (!empty($userinfo['th_crm_code'])) {
            $th_crm_code = trim($userinfo['th_crm_code']);
        } else {
            $results['message'] .= get_string('missingcrmcode', 'local_th_bundleassign_api') . ' ';
            $results['status'] = 'error';
        }
    
        // DOB (optional) - nếu có thì validate format YYYY-MM-DD
        $dob = null;
        if (!empty($userinfo['th_dob'])) {
            $dob = trim($userinfo['th_dob']);
            if ($dob !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
                $results['message'] .= get_string('invaliddob', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            }
        }
    
        // === NEW 4 FIELDS (OPTIONAL: có thì update, không có thì bỏ qua, rỗng thì bỏ qua) ===
    
        if (array_key_exists('institution', $userinfo)) {
            $institution = trim((string)$userinfo['institution']);
            if ($institution === '') {
                $institution = null; // bỏ qua
            } else if (strlen($institution) > 40) {
                $results['message'] .= get_string('institutiontoolong', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            }
        }
    
        if (array_key_exists('th_student_code', $userinfo)) {
            $th_student_code = trim((string)$userinfo['th_student_code']);
            if ($th_student_code === '') {
                $th_student_code = null; // bỏ qua
            } else if (strlen($th_student_code) > 255) {
                $results['message'] .= get_string('studentcodetoolong', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            }
        }
    
        if (array_key_exists('th_student_class', $userinfo)) {
            $th_student_class = trim((string)$userinfo['th_student_class']);
            if ($th_student_class === '') {
                $th_student_class = null; // bỏ qua
            } else if (strlen($th_student_class) > 255) {
                $results['message'] .= get_string('studentclasstoolong', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            }
        }
    
        if (array_key_exists('th_student_cohort', $userinfo)) {
            $th_student_cohort = trim((string)$userinfo['th_student_cohort']);
            if ($th_student_cohort === '') {
                $th_student_cohort = null; // bỏ qua
            } else if (strlen($th_student_cohort) > 255) {
                $results['message'] .= get_string('cohorttoolong', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
            }
        }
    
        // Nếu có lỗi validate thì trả về luôn.
        if (!empty($results['message'])) {
            if (empty($results['status'])) {
                $results['status'] = 'error';
            }
            return $results;
        }
    
        // === FIND USER BY th_crm_code ===
        $crmfield = $DB->get_record('user_info_field', ['shortname' => $crmshortname], '*', IGNORE_MISSING);
        if (!$crmfield) {
            $results['status'] = 'error';
            $results['message'] .= get_string('crmfieldnotfound', 'local_th_bundleassign_api');
            return $results;
        }
    
        $sql = "SELECT u.*
                  FROM {user} u
                  JOIN {user_info_data} uid ON uid.userid = u.id
                 WHERE uid.fieldid = :fieldid
                   AND uid.data    = :crmcode
                   AND u.deleted   = 0";
        $user = $DB->get_record_sql($sql, ['fieldid' => $crmfield->id, 'crmcode' => $th_crm_code]);
    
        if (!$user) {
            $results['status'] = 'error';
            $results['message'] .= get_string('userbycrmnotfound', 'local_th_bundleassign_api');
            return $results;
        }
    
        // === BUILD UPDATE OBJECT ===
        $u = new stdClass();
        $u->id = (int)$user->id;
    
        if (!empty($email)) {
            $u->email = $email;
        }
        if (!empty($firstname) && !empty($lastname)) {
            $u->firstname = $firstname;
            $u->lastname  = $lastname;
        }
    
        // NEW: core field institution
        if ($institution !== null) {
            $u->institution = $institution;
        }
    
        // Update username nếu là Học viên
        if (!empty($phonenumber)) {
            $fieldrole = $DB->get_record('user_info_field', ['shortname' => $roleshortname], '*', IGNORE_MISSING);
            if (!$fieldrole) {
                $results['message'] .= get_string('rolefieldnotfound', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
                return $results;
            }
    
            $userroledata = $DB->get_record('user_info_data', [
                'userid'  => $user->id,
                'fieldid' => $fieldrole->id,
            ], '*', IGNORE_MISSING);
    
            if (!$userroledata || strcasecmp(trim((string)$userroledata->data), 'Học viên') !== 0) {
                $results['message'] .= get_string('studentonlyusername', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
                return $results;
            }
    
            $conflict = $DB->get_record('user', [
                'username'   => $phonenumber,
                'mnethostid' => $CFG->mnet_localhost_id,
                'deleted'    => 0,
            ], '*', IGNORE_MISSING);
    
            if ($conflict && (int)$conflict->id !== (int)$user->id) {
                $results['message'] .= get_string('usernameexists', 'local_th_bundleassign_api') . ' ';
                $results['status'] = 'error';
                return $results;
            }
    
            $u->username = $phonenumber;
            $u->phone2   = $phone2;
        }
    
        // === SAVE core user fields ===
        user_update_user($u, false, false);
    
        // === SAVE custom profile fields (optional) ===
        if (!empty($dob)) {
            $upsert_profile_field((int)$user->id, $dobshortname, $dob);
        }
    
        // NEW optional custom fields
        if ($th_student_code !== null) {
            $upsert_profile_field((int)$user->id, $studentcodeshortname, $th_student_code);
        }
        if ($th_student_class !== null) {
            $upsert_profile_field((int)$user->id, $studentclassshortname, $th_student_class);
        }
        if ($th_student_cohort !== null) {
            $upsert_profile_field((int)$user->id, $studentcohortshortname, $th_student_cohort);
        }
    
        // Nếu upsert báo lỗi field thiếu thì status đã bị set error trong helper.
        if (!empty($results['status']) && $results['status'] === 'error') {
            return $results;
        }
    
        $results['status']  = 'success';
        $results['message'] = get_string('updatesuccess', 'local_th_bundleassign_api');
        return $results;
    }
    
    public static function updateuser_returns() {
        return new external_single_structure([
            'message' => new external_value(PARAM_TEXT, 'Message about the result'),
            'status'  => new external_value(PARAM_TEXT, 'Status: success or error'),
        ]);
    }
    
    public static function get_users_by_combo_parameters() {
        return new external_function_parameters([
            // Dùng VALUE_DEFAULT để tránh debugging() khi param optional không có default
            'course_combo_shortname' => new external_value(
                PARAM_TEXT,
                'Combo shortname (combo_shortname)',
                VALUE_DEFAULT,
                ''
            ),
        ]);
    }
    
    public static function get_users_by_combo($course_combo_shortname = '') {
        global $DB;
    
        $params = self::validate_parameters(
            self::get_users_by_combo_parameters(),
            ['course_combo_shortname' => $course_combo_shortname]
        );
    
        $combo = trim((string)($params['course_combo_shortname'] ?? ''));
    
        if ($combo === '') {
            return [
                'message' => get_string('missingcomboparam', 'local_th_bundleassign_api'),
                'data' => []
            ];
        }
    
        $crmshortname = th_bundleassign_api_profile_field_shortname('th_crm_code');
        $crmfield = $DB->get_record('user_info_field', ['shortname' => $crmshortname], 'id', IGNORE_MISSING);
        if (!$crmfield) {
            return [
                'message' => get_string('crmcustomfieldnotfound', 'local_th_bundleassign_api'),
                'data' => []
            ];
        }
    
        $sql = "
            SELECT
                COALESCE(uid.data, '') AS th_crm_code,
                tba.date_assign AS date_assign
            FROM {th_bundleassign_api} tba
            JOIN {user} u ON u.id = tba.userid AND u.deleted = 0
            LEFT JOIN {user_info_data} uid
                   ON uid.userid = u.id
                  AND uid.fieldid = :crmfieldid
            WHERE tba.combo_shortname = :combo
            ORDER BY tba.date_assign DESC, u.id ASC
        ";
    
        $records = $DB->get_records_sql($sql, [
            'crmfieldid' => (int)$crmfield->id,
            'combo'      => $combo,
        ]);
    
        $data = [];
        foreach ($records as $r) {
            $data[] = [
                'th_crm_code' => (string)($r->th_crm_code ?? ''),
                'date_assign' => (int)$r->date_assign,
            ];
        }
    
        if (empty($data)) {
            return [
                'message' => get_string('nodataforcombo', 'local_th_bundleassign_api', $combo),
                'data' => []
            ];
        }
    
        return [
            'message' => get_string('getdatasuccess', 'local_th_bundleassign_api'),
            'data' => $data
        ];
    }
    
    public static function get_users_by_combo_returns() {
        return new external_single_structure([
            'message' => new external_value(PARAM_TEXT, 'Result message'),
            'data' => new external_multiple_structure(
                new external_single_structure([
                    'th_crm_code' => new external_value(PARAM_TEXT, 'CRM code'),
                    'date_assign' => new external_value(PARAM_INT, 'Date assign (timestamp)'),
                ])
            ),
        ]);
    }
    
    
    
    public static function update_all_remote_course_parameters() {
        return new external_function_parameters([
            'userinfor' => new external_single_structure([
                'th_crm_code' => new external_value(PARAM_TEXT, 'CRM code', VALUE_REQUIRED),
            ]),
    
            // Nghiệp vụ update thì bắt buộc có courses_combo
            'courses_combo' => new external_multiple_structure(
                new external_single_structure([
                    // Dùng VALUE_DEFAULT để tránh debugging()
                    'course_combo_shortname' => new external_value(PARAM_TEXT, 'Course combo short name', VALUE_DEFAULT, ''),
                    'date_assign' => new external_value(PARAM_FLOAT, 'Date assigned as timestamp', VALUE_DEFAULT, 0),
                    'study_time' => new external_value(PARAM_INT, 'Study time', VALUE_DEFAULT, 0),
                    'stage' => new external_value(PARAM_TEXT, 'Stage', VALUE_DEFAULT, ''),
                    'slotname' => new external_value(PARAM_TEXT, 'Slot name', VALUE_DEFAULT, ''),
                    'course' => new external_value(PARAM_TEXT, 'Course short name', VALUE_DEFAULT, ''),
                    'sequence_stage' => new external_value(PARAM_INT, 'Sequence stage', VALUE_DEFAULT, 0),
                    'sequence_slot' => new external_value(PARAM_INT, 'Sequence slot', VALUE_DEFAULT, 0),
                    'type' => new external_value(PARAM_TEXT, 'Course assignment type', VALUE_DEFAULT, 'combo'),
                    'is_introductory_course' => new external_value(PARAM_BOOL, 'Is introductory course', VALUE_DEFAULT, 0),
                    'is_assign' => new external_value(PARAM_BOOL, 'Is assigned', VALUE_DEFAULT, 0),
                ]),
                'Courses combo',
                VALUE_REQUIRED
            ),
        ]);
    }
    
    public static function update_all_remote_course($userinfor, $courses_combo) {
        global $DB;
    
        try {
            $params = self::validate_parameters(
                self::update_all_remote_course_parameters(),
                ['userinfor' => $userinfor, 'courses_combo' => $courses_combo]
            );
    
            $crm = trim((string)($params['userinfor']['th_crm_code'] ?? ''));
            if ($crm === '') {
                return ['status' => 1, 'message' => get_string('missingcrm', 'local_th_bundleassign_api')];
            }
    
            if (empty($params['courses_combo']) || !is_array($params['courses_combo'])) {
                return ['status' => 1, 'message' => get_string('invalidcoursescombo', 'local_th_bundleassign_api')];
            }
    
            // --- Find user by th_crm_code ---
            $crmshortname = th_bundleassign_api_profile_field_shortname('th_crm_code');
            $crmfield = $DB->get_record('user_info_field', ['shortname' => $crmshortname], 'id', IGNORE_MISSING);
            if (!$crmfield) {
                return ['status' => 1, 'message' => get_string('crmcustomfieldnotfound', 'local_th_bundleassign_api')];
            }
    
            $sqluser = "SELECT u.id
                          FROM {user} u
                          JOIN {user_info_data} uid ON uid.userid = u.id
                         WHERE u.deleted = 0
                           AND uid.fieldid = :fieldid
                           AND uid.data = :crm";
            $user = $DB->get_record_sql($sqluser, ['fieldid' => (int)$crmfield->id, 'crm' => $crm], IGNORE_MISSING);
    
            if (!$user) {
                return ['status' => 1, 'message' => get_string('usercrmnotfound', 'local_th_bundleassign_api')];
            }
    
            $userid = (int)$user->id;
    
            // --- Determine combo_shortname to update ---
            $combo_shortname = '';
    
            // ưu tiên item is_introductory_course = true
            foreach ($params['courses_combo'] as $c) {
                if (!empty($c['is_introductory_course']) && !empty($c['course_combo_shortname'])) {
                    $combo_shortname = trim((string)$c['course_combo_shortname']);
                    break;
                }
            }
    
            // nếu không có introductory, lấy item đầu tiên có course_combo_shortname
            if ($combo_shortname === '') {
                foreach ($params['courses_combo'] as $c) {
                    if (!empty($c['course_combo_shortname'])) {
                        $combo_shortname = trim((string)$c['course_combo_shortname']);
                        break;
                    }
                }
            }
    
            if ($combo_shortname === '') {
                return ['status' => 1, 'message' => get_string('missingcomboshortname', 'local_th_bundleassign_api')];
            }
    
            // --- Update th_bundleassign_api ---
            $record = $DB->get_record(
                'th_bundleassign_api',
                ['userid' => $userid, 'combo_shortname' => $combo_shortname],
                '*',
                IGNORE_MISSING
            );
    
            if (!$record) {
                return ['status' => 1, 'message' => get_string('bundleassignrecordnotfound', 'local_th_bundleassign_api')];
            }
    
            $record->all_remote_course = json_encode($params['courses_combo'], JSON_UNESCAPED_UNICODE);
            $type = strtolower(trim((string)($params['courses_combo'][0]['type'] ?? 'combo')));
            $record->type = $type === 'service' ? 'service' : 'combo';
    
            $DB->update_record('th_bundleassign_api', $record);
    
            return ['status' => 0, 'message' => get_string('remotecourseupdatesuccess', 'local_th_bundleassign_api')];
    
        } catch (Exception $e) {
            return ['status' => 1, 'message' => get_string('updatefailed', 'local_th_bundleassign_api', $e->getMessage())];
        }
    }
    
    public static function update_all_remote_course_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_INT, '0 success / 1 failed'),
            'message' => new external_value(PARAM_TEXT, 'Result message'),
        ]);
    }

    public static function company_parameters() {
        return new external_function_parameters(
            [
                'name' => new external_value(PARAM_TEXT, 'Company name', VALUE_DEFAULT, ''),
                'company_code' => new external_value(PARAM_TEXT, 'Company code', VALUE_DEFAULT, ''),
                'company_code_old' => new external_value(PARAM_TEXT, 'New company code for update (required for update)', VALUE_DEFAULT, ''),
            ]
        );
    }

    public static function company($name = '', $company_code = '', $company_code_old = '') {
        $payload = [
            'name' => $name,
            'company_code' => $company_code,
            'company_code_old' => $company_code_old,
        ];
        return self::run_logged_operation('company', $payload, function() use ($name, $company_code, $company_code_old) {
            return self::company_internal($name, $company_code, $company_code_old);
        });
    }

    private static function company_internal($name = '', $company_code = '', $company_code_old = '') {
        global $DB;

        $params = self::validate_parameters(self::company_parameters(), [
            'name' => $name,
            'company_code' => $company_code,
            'company_code_old' => $company_code_old,
        ]);

        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'POST');

        $name = trim($params['name']);
        $company_code = trim($params['company_code']);
        $company_code_old = trim($params['company_code_old']);

        if ($method === 'POST') {
            if ($name === '') {
                return ['status' => 'failed', 'message' => 'Name is required.'];
            }
            if (core_text::strlen($name) > 255) {
                return ['status' => 'failed', 'message' => 'Name exceeds 255 characters.'];
            }
            if ($company_code === '') {
                return ['status' => 'failed', 'message' => 'Company code is required.'];
            }
            if (core_text::strlen($company_code) > 255) {
                return ['status' => 'failed', 'message' => 'Company code exceeds 255 characters.'];
            }

            $record = $DB->get_record('th_company', ['company_code' => $company_code], '*', IGNORE_MISSING);
            if ($record) {
                return ['status' => 'failed', 'message' => 'Company code already exists.'];
            }

            $newrecord = new stdClass();
            $newrecord->name = $name;
            $newrecord->company_code = $company_code;
            $DB->insert_record('th_company', $newrecord);

            // Ghi logs
            $event = \local_th_bundleassign_api\event\th_company_created::create([
                'context' => \context_system::instance(),
                'other' => $params,
            ]);
            $event->trigger();

            return ['status' => 'success', 'message' => 'Company created successfully.'];
        }

        if ($method === 'PUT') {
            if ($company_code_old === '') {
                return ['status' => 'failed', 'message' => 'Old company code is required for update.'];
            }
            if ($name === '' && $company_code === '') {
                return ['status' => 'failed', 'message' => 'Name or company code is required.'];
            }
            if ($name != '' && core_text::strlen($name) > 255) {
                return ['status' => 'failed', 'message' => 'Name exceeds 255 characters.'];
            }
            if ($company_code != '' && core_text::strlen($company_code) > 255) {
                return ['status' => 'failed', 'message' => 'Company code exceeds 255 characters.'];
            }
            // kiểm tra company_code_old tồn tại
            $record = $DB->get_record('th_company', ['company_code' => $company_code_old], '*', IGNORE_MISSING);
            if (!$record) {
                return ['status' => 'failed', 'message' => 'Company does not exist.'];
            }
            // kiểm tra company_code mới phải không trùng với các company_code đã tồn tại trong bảng
            $record2 = $DB->get_record('th_company', ['company_code' => $company_code], '*', IGNORE_MISSING);
            if ($record2 && $record2->company_code != $record->company_code) {
                return ['status' => 'failed', 'message' => 'Company code already exists.'];
            }
            // kiểm tra tên mới phải không trùng với tên khác trong bảng
            // $record3 = $DB->get_record('th_company', ['name' => $name], '*', IGNORE_MISSING);
            // if ($record3 && $record3->name != $record->name) {
            //     return ['status' => 'failed', 'message' => 'Company name already exists.'];
            // }

            // Lưu thông tin cũ để ghi log
            $params['name_old'] = $record->name;

            if($name != ''){
                $record->name = $name;
            }else{
                $params['name'] = $record->name;
            }
            
            if($company_code != ''){
                $record->company_code = $company_code;
            }else{
                $params['company_code'] = $record->company_code;
            }
            $DB->update_record('th_company', $record);

            // Ghi logs
            $event = \local_th_bundleassign_api\event\th_company_updated::create([
                'context' => \context_system::instance(),
                'other' => $params,
            ]);
            $event->trigger();

            return ['status' => 'success', 'message' => 'Company updated successfully.'];
        }

        if ($method === 'DELETE') {
            $delete_code = $params['company_code'];

            if (empty($delete_code)) {
                return ['status' => 'failed', 'message' => 'Company code is required.'];
            }

            try {
                $record = $DB->get_record('th_company', ['company_code' => $delete_code], 'id,name', IGNORE_MISSING);
                if (!$record) {
                    return ['status' => 'failed', 'message' => 'Company does not exist.'];
                }
                // Lưu thông tin cũ để ghi log
                $params['name'] = $record->name;
                $DB->delete_records('th_company', ['id' => (int)$record->id]);

                // Ghi logs
                $event = \local_th_bundleassign_api\event\th_company_deleted::create([
                    'context' => \context_system::instance(),
                    'other' => $params,
                ]);
                $event->trigger();

                return ['status' => 'success', 'message' => 'Company deleted successfully.'];
            } catch (Exception $e) {
                return ['status' => 'failed', 'message' => 'Failed to delete company: ' . $e->getMessage()];
            }
        }

        return ['status' => 'failed', 'message' => 'Method not supported. Use POST, PUT or DELETE.'];
    }

    public static function company_returns() {
        return new external_single_structure(
            [
                'status' => new external_value(PARAM_TEXT, 'Result status'),
                'message' => new external_value(PARAM_TEXT, 'Result message'),
            ]
        );
    }

     public static function brand_parameters() {
        return new external_function_parameters(
            [
                'id' => new external_value(PARAM_INT, 'user id', VALUE_DEFAULT, 0),
            ]
        );
    }

    public static function brand($id = 0) {
        global $DB, $CFG;

        $result = array(
            'status' => '',
            'company' => [
                'name'  => '',
                'code'  => '',
                'url'  => '',
                'logo'  => '',
                'color' => '',
                'primary_shade' => '',
                'css_url' => '',
            ]
        );

        if($id === 0) {
            $result['status'] = 'userid is required';
            return $result;
        }

        if (!$DB->get_manager()->table_exists('company_users')) {
            $result['status'] = 'The user does not belong to any company';
            return $result;
        }

        $sql = "SELECT * FROM {company_users} WHERE userid = :userid";
        $usercompany = $DB->get_record_sql($sql, ['userid' => $id]);

        if(!$usercompany) {
            $result['status'] = 'The user does not belong to any company';
            return $result;
        }

        $companyid = $usercompany->companyid;
        // Get company info
        $companyrecord = $DB->get_record('company', ['id' => $companyid], 'id, name, shortname');
        if ($companyrecord) {
            $result['company']['name'] = $companyrecord->name;
            $result['company']['code'] = $companyrecord->shortname;
        }
        $hostname = '';
        if (class_exists('company')) {
            $company = new company($companyid);
            $hostname = $company->get_wwwroot();
            // get_wwwroot() có thể trả về đối tượng URL (moodle_url / \core\url)
            // tuỳ phiên bản Moodle/IOMAD, chứ không phải luôn là string.
            if (is_object($hostname)) {
                $hostname = method_exists($hostname, 'out') ? $hostname->out(false) : (string) $hostname;
            }
        }
        if (empty($hostname)) {
            $hostname = $CFG->wwwroot;
        }
        $result['company']['url'] = (string)$hostname;
        // Get theme colors config
        $th_config = get_config('theme_th_lambda_st');
        $syscontext = context_system::instance();
        $themerev = theme_get_revision();

        // Get company logos from system context (core_admin, filearea = logo{companyid})
        $logocompact = get_config('core_admin', 'logocompact' . $companyid);
        if (!empty($logocompact)) {
            $logourl = moodle_url::make_webservice_pluginfile_url(
                $syscontext->id,
                'core_admin',
                'logocompact' . $companyid,
                '0x0/',
                $themerev,
                $logocompact
            );

            $wstoken = optional_param('wstoken', '', PARAM_ALPHANUM);
            if (empty($wstoken)) {
                $wstoken = optional_param('token', '', PARAM_ALPHANUM);
            }

            if (!empty($wstoken)) {
                $logourl->param('token', $wstoken);
            }

            $result['company']['logo'] = $logourl->out(false);
        }

        $config_key = 'maincolor' . $companyid;
        if (!empty($th_config->$config_key)) {
            $result['company']['color'] = $th_config->$config_key;
        }

        $config_key = 'text_mobile_color' . $companyid;
        if (!empty($th_config->$config_key)) {
            $result['company']['primary_shade'] = $th_config->$config_key;
        }

        // URL file CSS tuỳ biến cho mobile app (đã được local_mobilecssedit
        // cho phép chỉnh sửa trực tiếp nội dung file trỏ tới bởi URL này).
        $config_key = 'mobilecssurl' . $companyid;
        if (!empty($th_config->$config_key)) {
            $cssurl = trim($th_config->$config_key);

            if (!preg_match('#^https?://#i', $cssurl)) {
                $base = $hostname ? rtrim($hostname, '/') : rtrim($CFG->wwwroot, '/');
                $cssurl = $base . '/' . ltrim($cssurl, '/');
            }

            // Cache-bust theo thời điểm sửa file thật (không đổi liên tục như time()).
            $cssfilepath = null;
            $parsedpath = parse_url($cssurl, PHP_URL_PATH);
            if ($parsedpath) {
                $relative = preg_replace('#^.*?/theme/#', '/theme/', $parsedpath);
                if ($relative) {
                    $candidate = $CFG->dirroot . $relative;
                    if (is_file($candidate)) {
                        $cssfilepath = $candidate;
                    }
                }
            }

            $version = $cssfilepath ? filemtime($cssfilepath) : $themerev;
            $cssurl .= (strpos($cssurl, '?') === false ? '?' : '&') . 'v=' . $version;

            $result['company']['css_url'] = $cssurl;
        }

        $result['status'] = 'success!';
        return $result;
    }

    public static function brand_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_TEXT, 'Result status'),
            'company' => new external_single_structure([
                'name' => new external_value(PARAM_TEXT, 'Company name'),
                'code' => new external_value(PARAM_TEXT, 'Company code'),
                'url' => new external_value(PARAM_TEXT, 'Company hostname'),
                'logo' => new external_value(PARAM_TEXT, 'Logo URL'),
                'color' => new external_value(PARAM_TEXT, 'Main theme color'),
                'primary_shade' => new external_value(PARAM_TEXT, 'Text color for mobile applications'),
                'css_url' => new external_value(PARAM_TEXT, 'Custom mobile CSS file URL', VALUE_OPTIONAL),
            ])
        ]);
    }

    // lấy logo company 
    public static function company_logo_parameters()
    {
        return new external_function_parameters([
            'id' => new external_value(
                PARAM_INT,
                'User id. Default: authenticated user',
                VALUE_DEFAULT,
                0
            ),
        ]);
    }

    public static function company_logo($id = 0)
    {
        global $DB, $USER;

        $params = self::validate_parameters(
            self::company_logo_parameters(),
            ['id' => $id]
        );

        $context = context_system::instance();
        self::validate_context($context);

        // Lấy người dùng đã xác thực bằng token.
        $userid = $params['id'] ?: (int) $USER->id;

        // API này chỉ lấy branding của chính người đang đăng nhập.
        if ($userid !== (int) $USER->id) {
            throw new invalid_parameter_exception(
                'Only the authenticated user is allowed'
            );
        }

        // Tái sử dụng thông tin company, màu và css_url từ API brand.
        $result = self::brand($userid);

        // Không dùng logo compact làm logo thay thế.
        $result['company']['logo'] = '';

        $usercompany = $DB->get_record(
            'company_users',
            ['userid' => $userid],
            'companyid'
        );

        if (!$usercompany) {
            return $result;
        }

        $companyid = (int) $usercompany->companyid;

        // Company logo: logo{companyid}, thay vì logocompact{companyid}.
        $filearea = 'logo' . $companyid;
        $filename = get_config('core_admin', $filearea);

        if (empty($filename)) {
            $result['status'] = 'Company logo is not configured';

            return $result;
        }

        // Dạng URL tương ứng logo trên trang login:
        // /core_admin/logo3/0x200/<revision>/<filename>
        $logourl = moodle_url::make_webservice_pluginfile_url(
            $context->id,
            'core_admin',
            $filearea,
            null,
            '/0x200/' . theme_get_revision() . '/',
            $filename
        );

        $wstoken = optional_param('wstoken', '', PARAM_ALPHANUM);

        if (empty($wstoken)) {
            $wstoken = optional_param('token', '', PARAM_ALPHANUM);
        }

        if (!empty($wstoken)) {
            $logourl->param('token', $wstoken);
        }

        $result['company']['logo'] = $logourl->out(false);
        $result['status'] = 'success!';

        return $result;
    }

    public static function company_logo_returns()
    {
        return self::brand_returns();
    }

public static function get_course_company_parameters(): external_function_parameters {
    return new external_function_parameters([
        'userid' => new external_value(PARAM_INT, 'User ID', VALUE_REQUIRED),
    ]);
}

public static function get_course_company(int $userid): array {
    global $DB;

    $context = context_system::instance();
    self::validate_context($context);

    $params = self::validate_parameters(
        self::get_course_company_parameters(),
        ['userid' => $userid]
    );
    $dbman = $DB->get_manager();
    if (!$dbman->table_exists('company_users')) {
        return []; // Không phải IOMAD, trả về rỗng
    }

    // Bước 1: Tìm company của user
    $companyuser = $DB->get_record(
        'company_users',
        ['userid' => $params['userid']],
        'companyid'
    );

    if (!$companyuser) {
        return []; // User không thuộc company nào
    }

    $companyid = $companyuser->companyid;


$sql = "
    SELECT 
        c.id              AS courseid,
        c.fullname        AS coursename,
        c.shortname,
        co.id             AS companyid,
        co.name           AS companyname,
        COALESCE(ic.shared, 0) AS shared
    FROM {course} c
    JOIN {company_course} cc ON cc.courseid = c.id
    JOIN {company} co ON co.id = cc.companyid
    LEFT JOIN {iomad_courses} ic ON ic.courseid = c.id
    WHERE c.id != :frontpage
    AND (
        cc.companyid = :companyid        
        OR ic.shared = 1                 
    )
    ORDER BY c.fullname
";

    $records = $DB->get_records_sql($sql, [
        'companyid' => $companyid,
        'frontpage' => 1,
    ]);

    $result = [];
    foreach ($records as $record) {
        $result[] = [
            'courseid'    => (int) $record->courseid,
            'coursename'  => $record->coursename,
            'shortname'   => $record->shortname,
            'companyid'   => (int) $record->companyid,
            'companyname' => $record->companyname,
            'shared'      => (int) $record->shared,
        ];
    }

    return $result;
}

public static function get_course_company_returns(): external_multiple_structure {
    return new external_multiple_structure(
        new external_single_structure([
            'courseid'    => new external_value(PARAM_INT,  'Course ID'),
            'coursename'  => new external_value(PARAM_TEXT, 'Course name'),
            'shortname'   => new external_value(PARAM_TEXT, 'Short name'),
            'companyid'   => new external_value(PARAM_INT,  'Company ID'),
            'companyname' => new external_value(PARAM_TEXT, 'Company name'),
            'shared'      => new external_value(PARAM_INT,  'Shared status'),
        ])
    );
}

    /**
     * Assign courses and keep an audit log of the API request and result.
     *
     * @param array $data
     * @return array
     */
    public static function enrolcourse($data) {
        $startedat = microtime(true);

        try {
            $result = self::enrolcourse_internal($data);
            self::write_enrolcourse_log($data, $result, null, $startedat);
            return $result;
        } catch (Throwable $exception) {
            self::write_enrolcourse_log($data, null, $exception, $startedat);
            throw $exception;
        }
    }

    /**
     * Write an enrolment API log without affecting the API response if logging fails.
     *
     * @param array $request
     * @param array|null $response
     * @param Throwable|null $exception
     * @param float $startedat
     */
    private static function write_enrolcourse_log($request, $response, $exception, $startedat) {
        global $DB;

        try {
            $status = 'success';
            if ($exception) {
                $status = 'error';
                $response = [
                    'exception' => get_class($exception),
                    'message' => $exception->getMessage(),
                ];
            } else {
                $coursestatuses = [];
                $userstatuses = [];
                $hascompanyerror = false;
                foreach (($response['data'] ?? []) as $item) {
                    if (isset($item['company']) && $item['company'] !== '' && $item['company'] !== 'Đơn vị hợp lệ.') {
                        $hascompanyerror = true;
                    }
                    if (isset($item['userinfor']['status']) && $item['userinfor']['status'] !== '') {
                        $userstatuses[] = $item['userinfor']['status'];
                    }
                    foreach (($item['courses'] ?? []) as $course) {
                        if (isset($course['status']) && $course['status'] !== '') {
                            $coursestatuses[] = $course['status'];
                        }
                    }
                }
                $statuses = array_merge($coursestatuses, $userstatuses);
                $haserror = $hascompanyerror || in_array('error', $statuses, true) || in_array('failed', $statuses, true);
                $hassuccess = in_array('success', $statuses, true);
                if ($haserror && $hassuccess) {
                    $status = 'partial';
                } else if ($haserror || !$hassuccess) {
                    $status = 'error';
                } else {
                    $status = 'success';
                }
            }

            $firstitem = reset($request);
            $userinfo = is_array($firstitem) ? ($firstitem['userinfo'] ?? []) : [];
            $courses = is_array($firstitem) ? ($firstitem['courses_combo'] ?? []) : [];
            $firstcourse = reset($courses);
            $comboshortname = '';
            if (is_array($firstcourse) && !empty($firstcourse['course_combo_shortname'])) {
                $comboshortname = (string)$firstcourse['course_combo_shortname'];
            } else if (is_array($firstitem) && !empty($firstitem['combo_test'])) {
                $combotest = reset($firstitem['combo_test']);
                if (is_array($combotest) && !empty($combotest['course_combo_shortname'])) {
                    $comboshortname = (string)$combotest['course_combo_shortname'];
                }
            }

            $DB->insert_record('th_bundleassign_api_log', (object)[
                'action' => 'enrol',
                'username' => (string)($userinfo['username'] ?? ''),
                'combo_shortname' => $comboshortname,
                'status' => $status,
                'requestdata' => json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'responsedata' => json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'durationms' => (int)round((microtime(true) - $startedat) * 1000),
                'timecreated' => time(),
            ]);
        } catch (Throwable $loggingexception) {
            debugging('Unable to write bundle assignment API log: ' . $loggingexception->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Run an API operation and persist its request/response for auditing.
     * Logging errors never change the web service response.
     *
     * @param string $action
     * @param mixed $request
     * @param callable $callback
     * @return mixed
     */
    private static function run_logged_operation($action, $request, callable $callback) {
        $startedat = microtime(true);
        try {
            $response = $callback();
            self::write_operation_log($action, $request, $response, null, $startedat);
            return $response;
        } catch (Throwable $exception) {
            self::write_operation_log($action, $request, null, $exception, $startedat);
            throw $exception;
        }
    }

    /** Write a non-enrol API audit record. */
    private static function write_operation_log($action, $request, $response, $exception, $startedat) {
        global $DB;

        try {
            $status = 'success';
            if ($exception) {
                $status = 'error';
                $response = ['exception' => get_class($exception), 'message' => $exception->getMessage()];
            } else {
                if ($action === 'unenrol') {
                    $hascompanyerror = isset($response['company']) && $response['company'] !== '' && $response['company'] !== 'Đơn vị hợp lệ.';
                    $items = $response['course_combo'] ?? [];
                    $statuses = array_column($items, 'status');
                    $haserror = $hascompanyerror || in_array('error', $statuses, true) || in_array('failed', $statuses, true);
                    $hassuccess = in_array('success', $statuses, true);
                    $status = ($haserror && $hassuccess) ? 'partial' : (($haserror || !$hassuccess) ? 'error' : 'success');
                } else if ($action === 'company') {
                    $status = (isset($response['status']) && $response['status'] === 'success') ? 'success' : 'error';
                } else {
                    $items = $response['data'] ?? [];
                    $statuses = array_column($items, 'status');
                    $haserror = in_array('error', $statuses, true) || in_array('failed', $statuses, true);
                    $hassuccess = in_array('success', $statuses, true);
                    $status = ($haserror && $hassuccess) ? 'partial' : (($haserror || !$hassuccess) ? 'error' : 'success');
                }
            }

            $username = '';
            $comboshortname = '';
            if ($action === 'unenrol') {
                $username = (string)($request['username'] ?? '');
                $comboshortname = (string)($request['course_combo_shortname'] ?? '');
            } else if ($action === 'company') {
                $comboshortname = (string)($request['company_code'] ?? '');
            } else {
                $first = reset($request);
                $comboshortname = is_array($first)
                    ? (string)($first['shortname'] ?? $first['shortname_new'] ?? '') : (string)$first;
            }

            $DB->insert_record('th_bundleassign_api_log', (object)[
                'action' => $action,
                'username' => $username,
                'combo_shortname' => $comboshortname,
                'status' => $status,
                'requestdata' => json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'responsedata' => json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'durationms' => (int)round((microtime(true) - $startedat) * 1000),
                'timecreated' => time(),
            ]);
        } catch (Throwable $loggingexception) {
            debugging('Unable to write API operation log: ' . $loggingexception->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Return the additional review period used by service combos.
     *
     * @return int Number of months.
     */
    private static function get_service_review_months() {
        $configuredmonths = get_config('local_th_bundleassign_api', 'service_review_months');

        return $configuredmonths === false ? 6 : max(0, (int)$configuredmonths);
    }

    /**
     * Find when the learner first started Stage 1 / Slot 1 via manual enrolment.
     *
     * This is used only for a new Service assignment without an incoming date_assign.
     * It preserves the real start date when E2 creates a compensating order after
     * Slot 1 was already assigned manually. Existing enrolment dates are not changed.
     *
     * @param int $userid Moodle user id.
     * @param string $comboshortname Combo shortname.
     * @return int Unix timestamp, or 0 when no matching Slot 1 enrolment exists.
     */
    private static function get_existing_first_slot_start(int $userid, string $comboshortname): int {
        global $DB;

        $comboshortname = trim($comboshortname);
        if ($userid <= 0 || $comboshortname === '') {
            return 0;
        }

        $sql = "SELECT MIN(
                           CASE
                               WHEN ue.timestart > 0 THEN ue.timestart
                               ELSE ue.timecreated
                           END
                       )
                  FROM {user_enrolments} ue
                  JOIN {enrol} e
                    ON e.id = ue.enrolid
                   AND e.enrol = :enrolmethod
                  JOIN {th_combo_slot_course} sc
                    ON sc.courseid = e.courseid
                  JOIN {th_combo_slot} s
                    ON s.id = sc.slotid
                   AND s.sequence = 1
                  JOIN {th_combo_stage} st
                    ON st.id = s.stageid
                   AND st.sequence = 1
                  JOIN {th_combo} co
                    ON co.id = st.comboid
                 WHERE ue.userid = :userid
                   AND co.shortname = :comboshortname";

        $start = $DB->get_field_sql($sql, [
            'enrolmethod' => 'manual',
            'userid' => $userid,
            'comboshortname' => $comboshortname,
        ]);

        return $start === false || $start === null ? 0 : max(0, (int)$start);
    }


    /**
     * Common description for a combo stage.
     *
     * @return external_single_structure
     */
    private static function combo_stage_structure() {
        return new external_single_structure([
            'stage' => new external_value(PARAM_TEXT, 'Stage name'),
            'sequence' => new external_value(PARAM_INT, 'Stage sequence'),
            'slot' => new external_multiple_structure(
                new external_single_structure([
                    'name' => new external_value(PARAM_TEXT, 'Slot name'),
                    'study_time' => new external_value(PARAM_FLOAT, 'Slot study time'),
                    'sequence' => new external_value(PARAM_INT, 'Slot sequence'),
                    'courses' => new external_multiple_structure(
                        new external_value(PARAM_TEXT, 'Course shortname'),
                        'Course shortnames'
                    ),
                ]),
                'Stage slots'
            ),
        ]);
    }

    /**
     * Common response description for combo operations.
     *
     * @return external_single_structure
     */
    private static function combo_operation_returns() {
        return new external_single_structure([
            'data' => new external_multiple_structure(
                new external_single_structure([
                    'shortname' => new external_value(PARAM_TEXT, 'Combo shortname'),
                    'status' => new external_value(PARAM_TEXT, 'success or error'),
                    'message' => new external_value(PARAM_TEXT, 'Result message'),
                ])
            ),
        ]);
    }

    /**
     * Delete the normalized stage, slot and course rows of a combo.
     *
     * @param int $comboid
     */
    private static function delete_combo_structure($comboid) {
        global $DB;

        $stageids = $DB->get_fieldset_select('th_combo_stage', 'id', 'comboid = :comboid', [
            'comboid' => $comboid,
        ]);
        if (!$stageids) {
            return;
        }

        list($stagesql, $stageparams) = $DB->get_in_or_equal($stageids, SQL_PARAMS_NAMED, 'stage');
        $slotids = $DB->get_fieldset_select('th_combo_slot', 'id', "stageid $stagesql", $stageparams);
        if ($slotids) {
            $DB->delete_records_list('th_combo_slot_course', 'slotid', $slotids);
            $DB->delete_records_list('th_combo_slot', 'id', $slotids);
        }
        $DB->delete_records_list('th_combo_stage', 'id', $stageids);
    }

    /**
     * Store stages, slots and courses for a combo.
     *
     * Course shortnames from the web service payload are resolved to Moodle course IDs.
     *
     * @param int $comboid
     * @param array $stages
     * @throws invalid_parameter_exception
     */
    private static function insert_combo_structure($comboid, array $stages) {
        global $DB;

        $stagesequences = [];
        foreach ($stages as $stage) {
            $stagename = trim($stage['stage']);
            $stagesequence = (int)$stage['sequence'];
            if ($stagename === '') {
                throw new invalid_parameter_exception('Stage name cannot be empty.');
            }
            if (isset($stagesequences[$stagesequence])) {
                throw new invalid_parameter_exception('Duplicate stage sequence: ' . $stagesequence);
            }
            $stagesequences[$stagesequence] = true;

            $stageid = $DB->insert_record('th_combo_stage', (object)[
                'comboid' => $comboid,
                'name' => $stagename,
                'sequence' => $stagesequence,
            ]);

            $slotsequences = [];
            foreach ($stage['slot'] as $slot) {
                $slotname = trim($slot['name']);
                $slotsequence = (int)$slot['sequence'];
                if ($slotname === '') {
                    throw new invalid_parameter_exception('Slot name cannot be empty.');
                }
                if (isset($slotsequences[$slotsequence])) {
                    throw new invalid_parameter_exception(
                        'Duplicate slot sequence ' . $slotsequence . ' in stage ' . $stagesequence . '.'
                    );
                }
                $slotsequences[$slotsequence] = true;

                $slotid = $DB->insert_record('th_combo_slot', (object)[
                    'stageid' => $stageid,
                    'name' => $slotname,
                    'study_time' => $slot['study_time'],
                    'sequence' => $slotsequence,
                ]);

                $seeninstances = [];
                foreach (array_values($slot['courses']) as $courseindex => $courseshortname) {
                    $courseshortname = trim($courseshortname);
                    if ($courseshortname === '') {
                        throw new invalid_parameter_exception('Course shortname cannot be empty.');
                    }
                    if (isset($seeninstances[$courseshortname])) {
                        throw new invalid_parameter_exception(
                            'Duplicate course ' . $courseshortname . ' in slot ' . $slotname . '.'
                        );
                    }
                    $seeninstances[$courseshortname] = true;

                    $courseid = $DB->get_field('course', 'id', ['shortname' => $courseshortname]);
                    if (!$courseid) {
                        throw new invalid_parameter_exception('Course not found: ' . $courseshortname);
                    }
                    $DB->insert_record('th_combo_slot_course', (object)[
                        'slotid' => $slotid,
                        'courseid' => $courseid,
                        'sequence' => $courseindex + 1,
                    ]);
                }
            }
        }
    }

    public static function create_combo_parameters() {
        return new external_function_parameters([
            'combo' => new external_multiple_structure(
                new external_single_structure([
                    'shortname' => new external_value(PARAM_TEXT, 'Combo shortname'),
                    'name' => new external_value(PARAM_TEXT, 'Combo name'),
                    'study_time' => new external_value(PARAM_FLOAT, 'Combo study time'),
                    'type' => new external_value(PARAM_TEXT, 'Combo type'),
                    'stages' => new external_multiple_structure(self::combo_stage_structure(), 'Combo stages'),
                ]),
                'Combos to create'
            ),
        ]);
    }

    public static function create_combo($combo) {
        return self::run_logged_operation('combo_create', $combo, function() use ($combo) {
            return self::create_combo_internal($combo);
        });
    }

    private static function create_combo_internal($combo) {
        global $DB;

        $params = self::validate_parameters(self::create_combo_parameters(), ['combo' => $combo]);
        $results = [];

        foreach ($params['combo'] as $item) {
            $shortname = trim($item['shortname']);
            if ($shortname === '' || trim($item['name']) === '') {
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('combonamerequired', 'local_th_bundleassign_api')];
                continue;
            }
            if ($DB->record_exists('th_combo', ['shortname' => $shortname])) {
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('comboexists', 'local_th_bundleassign_api')];
                continue;
            }

            $transaction = null;
            try {
                $transaction = $DB->start_delegated_transaction();
                $comboid = $DB->insert_record('th_combo', (object)[
                    'shortname' => $shortname,
                    'name' => trim($item['name']),
                    'study_time' => $item['study_time'],
                ]);
                self::insert_combo_structure($comboid, $item['stages']);
                $transaction->allow_commit();
                $results[] = ['shortname' => $shortname, 'status' => 'success',
                    'message' => get_string('combocreated', 'local_th_bundleassign_api')];
            } catch (Exception $e) {
                if ($transaction) {
                    try {
                        $transaction->rollback($e);
                    } catch (Exception $ignored) {
                        // The original exception is returned in the operation result below.
                    }
                }
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('combocreatefailed', 'local_th_bundleassign_api', $e->getMessage())];
            }
        }

        return ['data' => $results];
    }

    public static function create_combo_returns() {
        return self::combo_operation_returns();
    }

    public static function update_combo_parameters() {
        return new external_function_parameters([
            'combo' => new external_multiple_structure(
                new external_single_structure([
                    'shortname_new' => new external_value(PARAM_TEXT, 'New combo shortname'),
                    'shortname' => new external_value(PARAM_TEXT, 'Current combo shortname'),
                    'name' => new external_value(PARAM_TEXT, 'Combo name'),
                    'study_time' => new external_value(PARAM_FLOAT, 'Combo study time'),
                    'type' => new external_value(PARAM_TEXT, 'Combo type'),
                    'stages' => new external_multiple_structure(self::combo_stage_structure(), 'Combo stages'),
                ]),
                'Combos to update'
            ),
        ]);
    }

    public static function update_combo($combo) {
        return self::run_logged_operation('combo_update', $combo, function() use ($combo) {
            return self::update_combo_internal($combo);
        });
    }

    private static function update_combo_internal($combo) {
        global $DB;

        $params = self::validate_parameters(self::update_combo_parameters(), ['combo' => $combo]);
        $results = [];

        foreach ($params['combo'] as $item) {
            $shortname = trim($item['shortname']);
            $newshortname = trim($item['shortname_new']);
            $record = $DB->get_record('th_combo', ['shortname' => $shortname]);

            if (!$record) {
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('combonotfound', 'local_th_bundleassign_api')];
                continue;
            }
            if ($newshortname === '' || trim($item['name']) === '') {
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('newcombonamerequired', 'local_th_bundleassign_api')];
                continue;
            }
            if ($newshortname !== $shortname && $DB->record_exists('th_combo', ['shortname' => $newshortname])) {
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('newcomboexists', 'local_th_bundleassign_api')];
                continue;
            }

            $transaction = null;
            try {
                $transaction = $DB->start_delegated_transaction();
                $record->shortname = $newshortname;
                $record->name = trim($item['name']);
                $record->study_time = $item['study_time'];
                $DB->update_record('th_combo', $record);
                self::delete_combo_structure($record->id);
                self::insert_combo_structure($record->id, $item['stages']);
                $transaction->allow_commit();
                $results[] = ['shortname' => $newshortname, 'status' => 'success',
                    'message' => get_string('comboupdated', 'local_th_bundleassign_api')];
            } catch (Exception $e) {
                if ($transaction) {
                    try {
                        $transaction->rollback($e);
                    } catch (Exception $ignored) {
                        // The original exception is returned in the operation result below.
                    }
                }
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('comboupdatefailed', 'local_th_bundleassign_api', $e->getMessage())];
            }
        }

        return ['data' => $results];
    }

    public static function update_combo_returns() {
        return self::combo_operation_returns();
    }

    public static function delete_combo_parameters() {
        return new external_function_parameters([
            'combo' => new external_multiple_structure(
                new external_value(PARAM_TEXT, 'Combo shortname'),
                'Combo shortnames to delete'
            ),
        ]);
    }

    public static function delete_combo($combo) {
        return self::run_logged_operation('combo_delete', $combo, function() use ($combo) {
            return self::delete_combo_internal($combo);
        });
    }

    private static function delete_combo_internal($combo) {
        global $DB;

        $params = self::validate_parameters(self::delete_combo_parameters(), ['combo' => $combo]);
        $results = [];

        foreach ($params['combo'] as $value) {
            $shortname = trim($value);
            $record = $DB->get_record('th_combo', ['shortname' => $shortname], 'id, shortname');
            if (!$record) {
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('combonotfound', 'local_th_bundleassign_api')];
                continue;
            }

            $transaction = null;
            try {
                $transaction = $DB->start_delegated_transaction();
                self::delete_combo_structure($record->id);
                $DB->delete_records('th_combo', ['id' => $record->id]);
                $transaction->allow_commit();
                $results[] = ['shortname' => $shortname, 'status' => 'success',
                    'message' => get_string('combodeleted', 'local_th_bundleassign_api')];
            } catch (Exception $e) {
                if ($transaction) {
                    try {
                        $transaction->rollback($e);
                    } catch (Exception $ignored) {
                        // The original exception is returned in the operation result below.
                    }
                }
                $results[] = ['shortname' => $shortname, 'status' => 'error',
                    'message' => get_string('combodeletefailed', 'local_th_bundleassign_api', $e->getMessage())];
            }
        }

        return ['data' => $results];
    }

    public static function delete_combo_returns() {
        return self::combo_operation_returns();
    }


}

