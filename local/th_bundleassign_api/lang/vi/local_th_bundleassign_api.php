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

$string['pluginname'] = 'TH th_bundleassign_api';
$string['companymapping'] = 'Cấu hình đơn vị IOMAD';
$string['th_bundleassign_api:view'] = 'Quản lý cấu hình đơn vị IOMAD';
$string['th_bundleassign_api:seeallthings'] = 'see all things permission';
$string['select_company'] = 'Chọn đơn vị';
$string['company_sambala_id'] = 'ID đơn vị Sambala';
$string['company_name'] = 'Tên đơn vị';
$string['company_code'] = 'Mã đơn vị';
$string['is_original_company'] = 'Đơn vị tự do?';
$string['lms_company_id'] = 'Đơn vị LMS';
$string['company_fallback_label'] = 'Đơn vị #{$a}';
$string['invalid_submitted_data'] = 'Dữ liệu gửi lên không hợp lệ.';
$string['selected_iomad_company_not_exist'] = 'Đơn vị IOMAD được chọn không tồn tại.';
$string['company_select_once'] = 'Lỗi đơn vị IOMAD chỉ được chọn một lần.';
$string['saved_successfully'] = 'Lưu dữ liệu thành công.';
$string['no_data_in_th_company'] = 'Không có dữ liệu trong bảng th_company.';
$string['missing_company'] = 'Không tồn tại đơn vị ({$a})';
$string['save'] = 'Lưu';

$string['missingusername'] = 'Không có Username!';
$string['firstnametoolong'] = 'Tên dài hơn 100 ký tự!';
$string['lastnametoolong'] = 'Họ dài hơn 100 ký tự!';
$string['fullnametoolong'] = 'Họ và tên dài hơn 200 ký tự!';
$string['missingfullname'] = 'Không có họ và tên!';
$string['invalidphone'] = 'Số điện thoại không hợp lệ!';
$string['phonetoolong'] = 'Số điện thoại dài hơn 20 ký tự!';
$string['missingphone'] = 'Không có số điện thoại!';
$string['invalidemail'] = 'Email không hợp lệ!';
$string['missingemail'] = 'Email không tồn tại!';
$string['missingcrmcode'] = 'Mã khách hàng không tồn tại!';
$string['missingbuyerinfo'] = 'Không có thông tin người mua.';
$string['invalidcourselist'] = 'Danh sách khóa học không đúng định dạng!';
$string['missingcourses'] = 'Không nhận được khóa học!';
$string['accountexists'] = 'Tài khoản đã tồn tại!';
$string['phoneexists'] = 'Số điện thoại đã tồn tại!';
$string['emailexists'] = 'Email đã tồn tại!';
$string['usercreated'] = 'Người dùng đã được tạo thành công!';
$string['usercreatefailed'] = 'Không thể tạo người dùng: {$a}';
$string['userunsuspended'] = 'Người dùng đang bị tạm ngưng, đã mở tạm ngưng thành công!';
$string['coursenotfound'] = 'Không tìm thấy khóa học!';
$string['courseprograminvalid'] = 'Khóa học hợp lệ nhưng chưa thể gán do có khóa lỗi trong chương trình học!';
$string['alreadyenrolled'] = 'Người dùng đã đăng ký khóa học này!';
$string['waitingenrolment'] = 'Người dùng chờ đăng ký vào khóa học này!';
$string['waitingforcompletion'] = 'Chờ gán khi đạt đủ điều kiện hoàn thành.';
$string['enrolsuccess'] = 'Đăng ký thành công!';
$string['enrolfailed'] = 'Đăng ký không thành công: {$a}';
$string['manualenrolnotfound'] = 'Không tìm thấy phương thức ghi danh thủ công!';
$string['introductorynotassigned'] = 'Chưa gán khóa học nhập môn!';
$string['fieldnotfound'] = 'Không tìm thấy trường ({$a}).';
$string['nochangeinfo'] = 'Không có thông tin thay đổi.';
$string['emailtoolong'] = 'Email dài hơn 100 ký tự.';
$string['invaliddob'] = 'Ngày sinh không đúng định dạng YYYY-MM-DD.';
$string['institutiontoolong'] = 'Đơn vị dài hơn 40 ký tự.';
$string['studentcodetoolong'] = 'Mã học viên dài hơn 255 ký tự.';
$string['studentclasstoolong'] = 'Lớp học dài hơn 255 ký tự.';
$string['cohorttoolong'] = 'Khóa tuyển sinh dài hơn 255 ký tự.';
$string['crmfieldnotfound'] = 'Không tìm thấy trường CRM (th_crm_code).';
$string['userbycrmnotfound'] = 'Không tìm thấy người dùng với mã CRM này.';
$string['rolefieldnotfound'] = 'Không tìm thấy trường vai trò (th_user_role).';
$string['studentonlyusername'] = 'Chỉ cập nhật username cho người dùng có vai trò Học viên.';
$string['usernameexists'] = 'Username (số điện thoại) đã tồn tại trong hệ thống.';
$string['updatesuccess'] = 'Cập nhật thành công.';
$string['missingcomboparam'] = 'Thiếu tham số course_combo_shortname hoặc giá trị rỗng.';
$string['crmcustomfieldnotfound'] = 'Không tìm thấy trường hồ sơ tùy chỉnh th_crm_code trong hệ thống.';
$string['nodataforcombo'] = 'Không có dữ liệu cho course_combo_shortname = {$a}.';
$string['getdatasuccess'] = 'Lấy dữ liệu thành công.';
$string['missingcrm'] = 'Thiếu th_crm_code.';
$string['invalidcoursescombo'] = 'Thiếu courses_combo hoặc sai định dạng.';
$string['usercrmnotfound'] = 'Không tìm thấy người dùng theo th_crm_code.';
$string['missingcomboshortname'] = 'Không xác định được course_combo_shortname trong courses_combo.';
$string['bundleassignrecordnotfound'] = 'Không tìm thấy bản ghi th_bundleassign_api theo userid và combo_shortname.';
$string['remotecourseupdatesuccess'] = 'Cập nhật all_remote_course thành công.';
$string['updatefailed'] = 'Lỗi cập nhật: {$a}';
$string['combonamerequired'] = 'Mã combo và tên combo không được để trống.';
$string['comboexists'] = 'Mã combo đã tồn tại.';
$string['combocreated'] = 'Tạo combo thành công.';
$string['combocreatefailed'] = 'Không thể tạo combo: {$a}';
$string['combonotfound'] = 'Không tìm thấy combo.';
$string['newcombonamerequired'] = 'Mã combo mới và tên combo không được để trống.';
$string['newcomboexists'] = 'Mã combo mới đã tồn tại.';
$string['comboupdated'] = 'Cập nhật combo thành công.';
$string['comboupdatefailed'] = 'Không thể cập nhật combo: {$a}';
$string['combodeleted'] = 'Xóa combo thành công.';
$string['combodeletefailed'] = 'Không thể xóa combo: {$a}';
$string['profilefieldheading'] = 'Shortname các trường thông tin người dùng';
$string['profilefieldheading_desc'] = 'Cấu hình các trường thông tin người dùng tùy chỉnh được API sử dụng. Tên trường trong request API không thay đổi.';
$string['profileshortnamedesc'] = 'Nhập shortname đã khai báo tại Quản trị hệ thống > Người dùng > Các trường thông tin người dùng.';
$string['setting_th_crm_code_shortname'] = 'Shortname trường mã CRM';
$string['setting_th_dob_shortname'] = 'Shortname trường ngày sinh';
$string['setting_th_user_role_shortname'] = 'Shortname trường vai trò người dùng';
$string['setting_th_student_code_shortname'] = 'Shortname trường mã học viên';
$string['setting_th_student_class_shortname'] = 'Shortname trường lớp học';
$string['setting_th_student_cohort_shortname'] = 'Shortname trường khóa tuyển sinh';
$string['setting_service_review_months'] = 'Thời gian học viên ôn tập thêm (tháng)';
$string['setting_service_review_months_desc'] = 'Số tháng được cộng thêm vào thời hạn học khi gán combo loại service. Mặc định là 6 tháng.';
$string['apilogs'] = 'TH Nhật ký API gán khóa học';
$string['apilogdetail'] = 'Chi tiết nhật ký API #{$a}';
$string['backtolist'] = 'Quay lại danh sách';
$string['comboshortname'] = 'Mã combo';
$string['duration'] = 'Thời gian xử lý';
$string['requestdata'] = 'Dữ liệu gửi lên';
$string['responsedata'] = 'Kết quả trả về';
$string['viewdetails'] = 'Xem chi tiết';
$string['logstatus_success'] = 'Thành công';
$string['logstatus_partial'] = 'Thành công một phần';
$string['logstatus_error'] = 'Thất bại';
$string['th_bundleassign_api:viewlogs'] = 'Xem nhật ký API gán khóa học';
$string['logaction'] = 'Thao tác';
$string['allactions'] = 'Tất cả thao tác';
$string['logaction_enrol'] = 'Gán đơn';
$string['logaction_unenrol'] = 'Hủy đơn';
$string['logaction_combo_create'] = 'Thêm combo';
$string['logaction_combo_update'] = 'Sửa combo';
$string['logaction_combo_delete'] = 'Xóa combo';
$string['logaction_company'] = 'Đồng bộ đơn vị';

$string['eventserviceassignmentready'] = 'Combo Dịch vụ đã sẵn sàng theo dõi';

$string['invalidgradingturns'] = 'Số lượt chấm phải lớn hơn hoặc bằng 0.';
$string['missingusername'] = 'Tên đăng nhập là bắt buộc.';
$string['usernotfound'] = 'Không tìm thấy người dùng.';
$string['gradingturnsaddedsuccess'] = 'Đã thêm lượt chấm thành công.';

$string['noactiontoprocess'] = 'Không có khóa học hoặc lượt chấm nào cần xử lý.';
$string['invalidcourseshortname'] = 'Tên viết tắt của khóa học không được để trống.';
$string['unenrolsuccess'] = 'Đã hủy ghi danh người dùng khỏi khóa học thành công.';
$string['novalidenrolmentinstances'] = 'Không tìm thấy phương thức ghi danh hợp lệ.';
$string['enrolpluginnotfound'] = 'Không tìm thấy phương thức ghi danh thủ công.';

$string['nogradingturnstoremove'] = 'Người dùng không còn lượt chấm nào để hủy.';
$string['requestedgradingturnsexceedremaining'] =
    'Số lượt chấm yêu cầu hủy vượt quá số lượt chưa sử dụng còn lại. Số lượt chấm của học viên chỉ còn {$a->remaining} nên hệ thống chỉ hủy {$a->processed} lượt.';
$string['gradingturnsremovedsuccess'] = 'Đã hủy lượt chấm thành công.';

$string['service_time_settings'] = 'Cấu hình thời gian Combo';
$string['service_time_settings_desc'] = 'Cấu hình đơn vị thời gian học áp dụng cho các đơn Combo được tạo mới. Các đơn đã tồn tại giữ nguyên đơn vị đã lưu khi được tạo.';
$string['service_study_time_unit'] = 'Đơn vị thời gian học Combo';
$string['service_study_time_unit_help'] = 'Đơn vị được chọn chỉ áp dụng cho các đơn Combo tạo mới. Các đơn đã tồn tại giữ nguyên đơn vị đã lưu.';
$string['timeunit_day'] = 'Ngày';
$string['timeunit_week'] = 'Tuần';
$string['timeunit_month'] = 'Tháng';
$string['timeunit_year'] = 'Năm';
$string['th_bundleassign_api:manageservicetime'] = 'Quản lý cấu hình thời gian học Combo';
$string['study_time_settings'] = 'Cấu hình đơn vị thời gian học tập của Combo (bao gồm Combo thông thường và Combo Dịch vụ)';
$string['study_time_settings_desc'] = 'Cấu hình đơn vị thời gian học áp dụng cho các đơn Combo được xử lý mới. Các đơn đã được xử lý trước đó giữ nguyên đơn vị đã lưu.';
$string['study_time_unit'] = 'Đơn vị thời gian học Combo';
$string['study_time_unit_help'] = 'Đơn vị được chọn chỉ áp dụng cho các đơn được xử lý mới. Các đơn đã tồn tại giữ nguyên đơn vị đã lưu.';
$string['usernamenotfound'] = 'Không tìm thấy người dùng có tên đăng nhập "{$a}".';
