<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_th_tnuapi
 * @category    string
 * @copyright   2020 phamleminh1812@gmail.com
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'TH bundleassign API';
$string['companymapping'] = 'IOMAD company mapping';
$string['th_bundleassign_api:view'] = 'Manage IOMAD company mapping';
$string['th_bundleassign_api:seeallthings'] = 'see all things permission';
$string['select_company'] = 'Select company';
$string['company_sambala_id'] = 'Company Sambala ID';
$string['company_name'] = 'Company Name';
$string['company_code'] = 'Company Code';
$string['is_original_company'] = 'Is Original Company?';
$string['lms_company_id'] = 'LMS Company ID';
$string['company_fallback_label'] = 'Company #{$a}';
$string['invalid_submitted_data'] = 'Invalid submitted data.';
$string['selected_iomad_company_not_exist'] = 'Selected IOMAD company does not exist.';
$string['company_select_once'] = 'Each IOMAD company can only be selected once.';
$string['saved_successfully'] = 'Saved successfully.';
$string['no_data_in_th_company'] = 'No data found in th_company table.';
$string['missing_company'] = 'Missing company ({$a})';
$string['save'] = 'Save';

$string['missingusername'] = 'Username is required!';
$string['firstnametoolong'] = 'The first name exceeds 100 characters!';
$string['lastnametoolong'] = 'The last name exceeds 100 characters!';
$string['fullnametoolong'] = 'The full name exceeds 200 characters!';
$string['missingfullname'] = 'Full name is required!';
$string['invalidphone'] = 'The phone number is invalid!';
$string['phonetoolong'] = 'The phone number exceeds 20 characters!';
$string['missingphone'] = 'Phone number is required!';
$string['invalidemail'] = 'The email address is invalid!';
$string['missingemail'] = 'Email address is required!';
$string['missingcrmcode'] = 'The customer code is required!';
$string['missingbuyerinfo'] = 'Buyer information is required.';
$string['invalidcourselist'] = 'The course list has an invalid format!';
$string['missingcourses'] = 'No courses were provided!';
$string['accountexists'] = 'The account already exists!';
$string['phoneexists'] = 'The phone number already exists!';
$string['emailexists'] = 'The email address already exists!';
$string['usercreated'] = 'The user was created successfully!';
$string['usercreatefailed'] = 'Unable to create the user: {$a}';
$string['userunsuspended'] = 'The user was suspended and has been unsuspended successfully!';
$string['coursenotfound'] = 'Course not found!';
$string['courseprograminvalid'] = 'The course is valid but cannot be assigned because the programme contains an invalid course!';
$string['alreadyenrolled'] = 'The user is already enrolled in this course!';
$string['waitingenrolment'] = 'The user is waiting to be enrolled in this course!';
$string['waitingforcompletion'] = 'Waiting for assignment after the completion requirements are met.';
$string['enrolsuccess'] = 'Enrolment successful!';
$string['enrolfailed'] = 'Enrolment failed: {$a}';
$string['manualenrolnotfound'] = 'Manual enrolment method not found!';
$string['introductorynotassigned'] = 'The introductory course has not been assigned!';
$string['fieldnotfound'] = 'Field ({$a}) not found.';
$string['nochangeinfo'] = 'No changes were provided.';
$string['emailtoolong'] = 'The email address exceeds 100 characters.';
$string['invaliddob'] = 'Date of birth must use the YYYY-MM-DD format.';
$string['institutiontoolong'] = 'The institution exceeds 40 characters.';
$string['studentcodetoolong'] = 'The student code exceeds 255 characters.';
$string['studentclasstoolong'] = 'The student class exceeds 255 characters.';
$string['cohorttoolong'] = 'The admission cohort exceeds 255 characters.';
$string['crmfieldnotfound'] = 'CRM field (th_crm_code) not found.';
$string['userbycrmnotfound'] = 'No user was found with this CRM code.';
$string['rolefieldnotfound'] = 'Role field (th_user_role) not found.';
$string['studentonlyusername'] = 'The username can only be updated for users with the Student role.';
$string['usernameexists'] = 'The username (phone number) already exists.';
$string['updatesuccess'] = 'Updated successfully.';
$string['missingcomboparam'] = 'course_combo_shortname is missing or empty.';
$string['crmcustomfieldnotfound'] = 'Custom profile field th_crm_code was not found.';
$string['nodataforcombo'] = 'No data found for course_combo_shortname = {$a}.';
$string['getdatasuccess'] = 'Data retrieved successfully.';
$string['missingcrm'] = 'th_crm_code is required.';
$string['invalidcoursescombo'] = 'courses_combo is missing or has an invalid format.';
$string['usercrmnotfound'] = 'No user was found for th_crm_code.';
$string['missingcomboshortname'] = 'Unable to determine course_combo_shortname from courses_combo.';
$string['bundleassignrecordnotfound'] = 'No th_bundleassign_api record was found for the userid and combo_shortname.';
$string['remotecourseupdatesuccess'] = 'all_remote_course updated successfully.';
$string['updatefailed'] = 'Update failed: {$a}';
$string['combonamerequired'] = 'Combo shortname and name are required.';
$string['comboexists'] = 'The combo shortname already exists.';
$string['combocreated'] = 'Combo created successfully.';
$string['combocreatefailed'] = 'Unable to create combo: {$a}';
$string['combonotfound'] = 'Combo not found.';
$string['newcombonamerequired'] = 'The new combo shortname and name are required.';
$string['newcomboexists'] = 'The new combo shortname already exists.';
$string['comboupdated'] = 'Combo updated successfully.';
$string['comboupdatefailed'] = 'Unable to update combo: {$a}';
$string['combodeleted'] = 'Combo deleted successfully.';
$string['combodeletefailed'] = 'Unable to delete combo: {$a}';
$string['profilefieldheading'] = 'User profile field shortnames';
$string['profilefieldheading_desc'] = 'Configure the custom user profile fields used by the API. API request field names do not change.';
$string['profileshortnamedesc'] = 'Enter the shortname defined in Site administration > Users > User profile fields.';
$string['setting_th_crm_code_shortname'] = 'CRM code field shortname';
$string['setting_th_dob_shortname'] = 'Date of birth field shortname';
$string['setting_th_user_role_shortname'] = 'User role field shortname';
$string['setting_th_student_code_shortname'] = 'Student code field shortname';
$string['setting_th_student_class_shortname'] = 'Student class field shortname';
$string['setting_th_student_cohort_shortname'] = 'Student cohort field shortname';
$string['setting_service_review_months'] = 'Additional student review period (months)';
$string['setting_service_review_months_desc'] = 'Months added to the enrolment duration when assigning a service combo. The default is 6 months.';
$string['apilogs'] = 'TH Assignment API logs';
$string['apilogdetail'] = 'API log #{$a}';
$string['backtolist'] = 'Back to log list';
$string['comboshortname'] = 'Combo shortname';
$string['duration'] = 'Duration';
$string['requestdata'] = 'Request data';
$string['responsedata'] = 'Response data';
$string['viewdetails'] = 'View details';
$string['logstatus_success'] = 'Success';
$string['logstatus_partial'] = 'Partially successful';
$string['logstatus_error'] = 'Error';
$string['th_bundleassign_api:viewlogs'] = 'View bundle assignment API logs';
$string['logaction'] = 'Action';
$string['allactions'] = 'All actions';
$string['logaction_enrol'] = 'Assign order';
$string['logaction_unenrol'] = 'Cancel order';
$string['logaction_combo_create'] = 'Create combo';
$string['logaction_combo_update'] = 'Update combo';
$string['logaction_combo_delete'] = 'Delete combo';
$string['logaction_company'] = 'Company sync';

$string['eventserviceassignmentready'] = 'Service assignment ready';

$string['invalidgradingturns'] = 'The number of grading turns must be greater than or equal to 0.';
$string['missingusername'] = 'Username is required.';
$string['usernotfound'] = 'User not found.';
$string['gradingturnsaddedsuccess'] = 'Grading turns added successfully.';

$string['noactiontoprocess'] = 'No course or grading turns to process.';
$string['invalidcourseshortname'] = 'Course shortname cannot be empty.';
$string['unenrolsuccess'] = 'User unenrolled successfully.';
$string['novalidenrolmentinstances'] = 'No valid enrolment instances found.';
$string['enrolpluginnotfound'] = 'Manual enrolment plugin not found.';

$string['nogradingturnstoremove'] = 'User has no grading turns to remove.';
$string['requestedgradingturnsexceedremaining'] =
    'The requested number of grading turns to remove exceeds the remaining unused turns. The student only has {$a->remaining} grading turns remaining, so the system removed only {$a->processed} turns.';
$string['gradingturnsremovedsuccess'] = 'Grading turns removed successfully.';

$string['service_time_settings'] = 'Combo time settings';
$string['service_time_settings_desc'] = 'Configure the study-time unit used by newly-created Combo assignments. Existing assignments keep the unit saved when they were created.';
$string['service_study_time_unit'] = 'Combo study-time unit';
$string['service_study_time_unit_help'] = 'The selected unit applies only to newly-created service assignments. Existing assignments keep their saved unit.';
$string['timeunit_day'] = 'Day';
$string['timeunit_week'] = 'Week';
$string['timeunit_month'] = 'Month';
$string['timeunit_year'] = 'Year';
$string['th_bundleassign_api:manageservicetime'] = 'Manage Combo study-time settings';
$string['study_time_settings'] = 'Configure the study-time unit for Combo assignments (including regular and service Combos)';
$string['study_time_settings_desc'] = 'Configure the study-time unit used by newly processed Combo assignments. Existing assignments keep the unit saved when they were processed.';
$string['study_time_unit'] = 'Combo study-time unit';
$string['study_time_unit_help'] = 'The selected unit applies only to newly processed assignments. Existing assignments keep their saved unit.';
$string['usernamenotfound'] = 'User with username "{$a}" not found.';
