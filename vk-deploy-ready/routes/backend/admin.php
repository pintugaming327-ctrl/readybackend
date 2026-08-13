<?php

use App\Handlers\CustomHandler;
use App\Http\Controllers\Backend\Admin\LearningController;
use App\Http\Controllers\Backend\Admin\LearningPathController;
use App\Http\Controllers\Backend\Admin\MaintainanceModeController;
use App\Http\Controllers\Backend\Admin\NicDigitalDataController;
use App\Http\Controllers\Backend\Admin\OfficeorderController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\HogDashboardController;
use App\Http\Controllers\Backend\SioDashboardController;
use App\Http\Controllers\Backend\Auth\User\AccountController;
use App\Http\Controllers\Backend\Auth\User\ProfileController;
use \App\Http\Controllers\Backend\Auth\User\UpdatePasswordController;
use App\Http\Controllers\Backend\Admin\TrainingCopyController;
use App\Http\Controllers\Backend\Admin\TrainingSessionController;
use App\Http\Controllers\Backend\Admin\LogisticsController;
use App\Http\Controllers\Backend\Admin\AgendaController;
use App\Http\Controllers\Backend\Admin\BudgetHeadController;
use App\Http\Controllers\Backend\Admin\FileUploadMaxSizeController;
use App\Http\Controllers\Backend\Admin\MasterFeedbackController;
use App\Http\Controllers\Backend\Admin\ESignController;
use App\Http\Middleware\GateAllows;
use BeyondCode\LaravelWebSockets\Facades\WebSocketsRouter;
use App\Http\Controllers\Backend\Admin\MandatoryCoursesExpireDateController;
use App\Http\Controllers\Backend\Admin\TrainingController;
use App\Http\Controllers\Backend\Admin\TrainingReportController;
use App\Http\Controllers\Backend\Admin\TrainingCurriculumController;
use App\Http\Controllers\Backend\Admin\MandatoryCoursesFreshController;
use App\Http\Controllers\Backend\Admin\MandatoryCoursesRequirementController;
use App\Http\Controllers\Backend\Admin\MarqueeController;
use App\Http\Controllers\Backend\Admin\TrainingOfficeOrderMasterMailController;
use App\Http\Controllers\Backend\Admin\TrainingGroupPhotoController;
use App\Http\Controllers\Backend\Admin\UpdateBannerController;
use App\Http\Controllers\Backend\Admin\WorkOrderController;
use App\Http\Controllers\Backend\Admin\TrainingconductedController;
use App\Http\Controllers\Backend\Admin\ReimburseController;
use App\Http\Controllers\Backend\Admin\FeatureController;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
/*
* All route names are prefixed with 'admin.'.
*/
// Route::get('course-test', ['uses' => 'Admin\MycourseController@courseTest', 'as' => 'course-test']);
// Route::get('mail-test', ['uses' => 'Admin\MailCrt@testmail', 'as' => 'mail-test']);
//Route::get('live-user-logs', [AdminDashboardController::class, 'liveUserReport'])->name('user-logs');
// Route::get('live-user-logs', ['uses' => 'AdminDashboardController@liveUserReport', 'as' => 'live-user-logs']);

// Route::get('/test-mail', function () {
// 	$emails = ['vidya.kosh@nic.in', 'singhluckysingh2@gmail.com'];

// 	foreach ($emails as $email) {
// 		try {
// 			Mail::raw('This is a test email from Laravel 9.', function ($message) use ($email) {
// 				$message->to($email)
// 					->subject('Test Mail from Laravel 9');
// 			});

// 			echo "Mail sent to: $email\n";
// 		} catch (\Exception $e) {
// 			echo "Failed to send to $email. Error: " . $e->getMessage() . "\n";
// 		}
// 	}
// });
// Route::get('/send-test-mail', function () {
// 	$to = 'vidya.kosh@nic.in'; // Replace with your test email
// 	$message = 'This email is sent using the queue.';

// 	try {
// 		Mail::to($to)->queue(new TestMail($message));
// 		return 'Mail queued successfully!';
// 	} catch (\Exception $e) {
// 		return 'Mail failed: ' . $e->getMessage();
// 	}
// });

//===== General Routes =====// 
Route::redirect('/', '/user/dashboard', 301);

Route::get('hogdashboard', [HogDashboardController::class, 'index'])->name('hogdashboard');
Route::get('siodashboard', [SioDashboardController::class, 'index'])->name('siodashboard');

//Maintenance Page
Route::get('maintenance', ['uses' => 'Admin\LearningPathController@maintenance', 'as' => 'maintenance']);
// ======================== Live user status code updated==============================
WebSocketsRouter::webSocket('/vidyakosh-presence/{token}', CustomHandler::class);
Route::post('/websocket/auth', [LearningPathController::class, 'generateWebsocketToken'])->name('websocket.presence.auth');
Route::post('liveAjax', ['uses' => 'Admin\LearningPathController@onlineAjax', 'as' => 'liveAjax'])->middleware(GateAllows::class . ':user-is-hq-admin');
Route::get('live', ['uses' => 'Admin\LearningPathController@online', 'as' => 'live'])->middleware(GateAllows::class . ':user-is-hq-admin');
// ==========================Live user status end ====================================
Route::get('dashboard', [DashboardController::class, 'index2'])->name('dashboard2');

Route::get('dashboard2', [DashboardController::class, 'index'])->name('dashboard');

//Route::get('admin-dashboard', [DashboardController::class, 'adminDashboard'])->name('admin-dashboard');
Route::get('superadmin-dashboard', [DashboardController::class, 'superAdminDashboard'])->name('superadmin-dashboard');

///Route::get('search-dashboards', [DashboardController::class, 'searchDashboard'])->name('search-dashboards');
Route::get('search-dashboards', 'DashboardController@searchDashboard');

Route::get('search-dashboard', 'PanindiaController@panIndiaSearch');
Route::get('filter-dashboard', 'SearchDashboardController@searchFilterDashboard');
Route::get('role-dashboard', 'SearchDashboardController@searchRoleDashboard');

Route::get('user-search-dashboard', 'UserDashboardController@userSearchDashboard');
Route::get('admin-search-dashboard', 'AdminDashboardController@adminSearchDashboard');

Route::get('admin-dashboard', 'AdminDashboardController@adminDashboard');
////////////////////////Route Created get data for admin dashboard ///////////////////////////////////
Route::post('admin_dashboard_dashboard_topperformers', ['uses' => 'Admin\AdminDashboardDataController@dashboardTopperformers', 'as' => 'admin_dashboard_dashboard_topperformers.get_data']);

Route::post('admin_dashboard_get-live-training-data', ['uses' => 'Admin\AdminDashboardDataController@getLiveTrainingData', 'as' => 'admin_dashboard_live_training.get_data']);

Route::post('admin_dashboard_get-total-training-data', ['uses' => 'Admin\AdminDashboardDataController@getTotalTrainingData', 'as' => 'admin_dashboard_total_training.total_data']);
Route::post('admin_dashboard_get-online-training-data', ['uses' => 'Admin\AdminDashboardDataController@getOnlineTrainingData', 'as' => 'admin_dashboard_online_training.online_data']);
Route::post('admin_dashboard_get-classroom-training-data', ['uses' => 'Admin\AdminDashboardDataController@getClassroomTrainingData', 'as' => 'admin_dashboard_classroom_training.classroom_data']);

Route::post('admin_dashboard_get-completed-training-data', ['uses' => 'Admin\AdminDashboardDataController@getCompletedTrainingData', 'as' => 'admin_dashboard_completed_training.get_data']);

Route::post('admin_dashboard_get-upcoming-training-data', ['uses' => 'Admin\AdminDashboardDataController@getUpcomingTrainingData', 'as' => 'admin_dashboard_upcoming_training.get_data']);

Route::post('admin_dashboard_get-live-seminar-data', ['uses' => 'Admin\AdminDashboardDataController@getLiveSeminarData', 'as' => 'admin_dashboard_live_seminar.get_data']);
Route::post('admin_dashboard_get-completed-seminar-data', ['uses' => 'Admin\AdminDashboardDataController@getCompletedSeminarData', 'as' => 'admin_dashboard_completed_seminar.get_data']);
Route::post('admin_dashboard_get-upcoming-seminar-data', ['uses' => 'Admin\AdminDashboardDataController@getUpcomingSeminarData', 'as' => 'admin_dashboard_upcoming_seminar.get_data']);
Route::post('admin_dashboard_get-total-seminar-data', ['uses' => 'Admin\AdminDashboardDataController@getTotalSeminarData', 'as' => 'admin_dashboard_total_seminar.get_data']);
Route::post('admin_dashboard_get-online-seminar-data', ['uses' => 'Admin\AdminDashboardDataController@getOnlineSeminarData', 'as' => 'admin_dashboard_online_seminar.get_data']);
Route::post('admin_dashboard_get-classroom-seminar-data', ['uses' => 'Admin\AdminDashboardDataController@getClassroomSeminarData', 'as' => 'admin_dashboard_classroom_seminar.get_data']);

Route::post('admin_dashboard_get-live-briefing-data', ['uses' => 'Admin\AdminDashboardDataController@getLiveBriefingData', 'as' => 'admin_dashboard_live_briefing.get_data']);
Route::post('admin_dashboard_get-completed-briefing-data', ['uses' => 'Admin\AdminDashboardDataController@getCompletedBriefingData', 'as' => 'admin_dashboard_completed_briefing.get_data']);
Route::post('admin_dashboard_get-upcoming-briefing-data', ['uses' => 'Admin\AdminDashboardDataController@getUpcomingBriefingData', 'as' => 'admin_dashboard_upcoming_briefing.get_data']);
Route::post('admin_dashboard_get-toal-briefing-data', ['uses' => 'Admin\AdminDashboardDataController@getTotalBriefingData', 'as' => 'admin_dashboard_total_briefing.get_data']);
Route::post('admin_dashboard_get-online-briefing-data', ['uses' => 'Admin\AdminDashboardDataController@getOnlineBriefingData', 'as' => 'admin_dashboard_online_briefing.get_data']);
Route::post('admin_dashboard_get-classroom-briefing-data', ['uses' => 'Admin\AdminDashboardDataController@getClassroomBriefingData', 'as' => 'admin_dashboard_classroom_briefing.get_data']);

Route::post('admin_dashboard_dashboard_get-live-admin-data', ['uses' => 'Admin\AdminDashboardDataController@getLiveUserData', 'as' => 'admin_dashboard_live_user.get_data']);
Route::post('admin_dashboard_get-dashboard-totaluser-data', ['uses' => 'Admin\AdminDashboardDataController@getTotaluserData', 'as' => 'admin_dashboard_dashboard_totaluser.get_data']);
Route::post('admin_dashboard_get-dashboard-activeuser-data', ['uses' => 'Admin\AdminDashboardDataController@getActiveuserData', 'as' => 'admin_dashboard_dashboard_activeuser.get_data']);
Route::post('admin_dashboard_get-dashboard-courses-data', ['uses' => 'Admin\AdminDashboardDataController@getCoursesData', 'as' => 'admin_dashboard_dashboard_courses.get_data']);

Route::post('admin_dashboard_get-dashboard-niche-courses-data', ['uses' => 'Admin\AdminDashboardDataController@getNicheCoursesData', 'as' => 'admin_dashboard_dashboard_niche_courses.get_data']);

Route::post('admin_dashboard_get-dashboard-niche-courses-data-state', ['uses' => 'Admin\DashboardDataController@getNicheCoursesDataState', 'as' => 'admin_dashboard_dashboard_niche_courses_state.get_data']);

Route::post('admin_dashboard_get-dashboard-courses-data_accessed', ['uses' => 'Admin\AdminDashboardDataController@getCoursesDataAccessed', 'as' => 'admin_dashboard_dashboard_courses_accessed.get_data']);

Route::post('admin_dashboard_get-dashboard-topcourses-data', ['uses' => 'Admin\AdminDashboardDataController@getTopCoursesData', 'as' => 'admin_dashboard_dashboard_topcourses.get_data']);
Route::post('admin-get-dashboard-crt-user', ['uses' => 'Admin\AdminDashboardDataController@getCrtUser']);
Route::post('admin-get-dashboard-user-courses', ['uses' => 'Admin\AdminDashboardDataController@getUserCourses', 'as' => 'admin_courses.get_data']);
Route::post('admin-get-dashboard-user-courses-list', ['uses' => 'Admin\AdminDashboardDataController@getUserCoursesList', 'as' => 'admin_courses_list.get_data']);


Route::get('user-dashboard', 'UserDashboardController@userDashboard');
////////////////////////Route Created get data for user dashboard ///////////////////////////////////
Route::post('user_dashboard_dashboard_topperformers', ['uses' => 'Admin\UserDashboardDataController@dashboardTopperformers', 'as' => 'user_dashboard_dashboard_topperformers.get_data']);

Route::post('user_dashboard_get-live-training-data', ['uses' => 'Admin\UserDashboardDataController@getLiveTrainingData', 'as' => 'user_dashboard_live_training.get_data']);

Route::post('user_dashboard_get-total-training-data', ['uses' => 'Admin\UserDashboardDataController@getTotalTrainingData', 'as' => 'user_dashboard_total_training.get_data']);
Route::post('user_dashboard_get-online-training-data', ['uses' => 'Admin\UserDashboardDataController@getOnlineTrainingData', 'as' => 'user_dashboard_online_training.get_data']);
Route::post('user_dashboard_get-classroom-training-data', ['uses' => 'Admin\UserDashboardDataController@getClassroomTrainingData', 'as' => 'user_dashboard_classroom_training.get_data']);

Route::post('user_dashboard_get-completed-training-data', ['uses' => 'Admin\UserDashboardDataController@getCompletedTrainingData', 'as' => 'user_dashboard_completed_training.get_data']);
Route::post('user_dashboard_get-upcoming-training-data', ['uses' => 'Admin\UserDashboardDataController@getUpcomingTrainingData', 'as' => 'user_dashboard_upcoming_training.get_data']);

Route::post('user_dashboard_get-live-seminar-data', ['uses' => 'Admin\UserDashboardDataController@getLiveSeminarData', 'as' => 'user_dashboard_live_seminar.get_data']);

Route::post('user_dashboard_get-total-seminar-data', ['uses' => 'Admin\UserDashboardDataController@getTotalSeminarData', 'as' => 'user_dashboard_total_seminar.get_data']);
Route::post('user_dashboard_get-online-seminar-data', ['uses' => 'Admin\UserDashboardDataController@getOnlineSeminarData', 'as' => 'user_dashboard_online_seminar.get_data']);
Route::post('user_dashboard_get-classroom-seminar-data', ['uses' => 'Admin\UserDashboardDataController@getClassroomSeminarData', 'as' => 'user_dashboard_classroom_seminar.get_data']);

Route::post('user_dashboard_get-completed-seminar-data', ['uses' => 'Admin\UserDashboardDataController@getCompletedSeminarData', 'as' => 'user_dashboard_completed_seminar.get_data']);
Route::post('user_dashboard_get-upcoming-seminar-data', ['uses' => 'Admin\UserDashboardDataController@getUpcomingSeminarData', 'as' => 'user_dashboard_upcoming_seminar.get_data']);

Route::post('user_dashboard_get-live-briefing-data', ['uses' => 'Admin\UserDashboardDataController@getLiveBriefingData', 'as' => 'user_dashboard_live_briefing.get_data']);

Route::post('user_dashboard_get-total-briefing-data', ['uses' => 'Admin\UserDashboardDataController@getTotalBriefingData', 'as' => 'user_dashboard_total_briefing.get_data']);
Route::post('user_dashboard_get-online-briefing-data', ['uses' => 'Admin\UserDashboardDataController@getOnlineBriefingData', 'as' => 'user_dashboard_online_briefing.get_data']);
Route::post('user_dashboard_get-classroom-briefing-data', ['uses' => 'Admin\UserDashboardDataController@getClassroomBriefingData', 'as' => 'user_dashboard_classroom_briefing.get_data']);

Route::post('user_dashboard_get-completed-briefing-data', ['uses' => 'Admin\UserDashboardDataController@getCompletedBriefingData', 'as' => 'user_dashboard_completed_briefing.get_data']);
Route::post('user_dashboard_get-upcoming-briefing-data', ['uses' => 'Admin\UserDashboardDataController@getUpcomingBriefingData', 'as' => 'user_dashboard_upcoming_briefing.get_data']);

Route::post('user_dashboard_dashboard_get-live-user-data', ['uses' => 'Admin\UserDashboardDataController@getLiveUserData', 'as' => 'user_dashboard_live_user.get_data']);
Route::post('user_dashboard_get-dashboard-totaluser-data', ['uses' => 'Admin\UserDashboardDataController@getTotaluserData', 'as' => 'user_dashboard_dashboard_totaluser.get_data']);
Route::post('user_dashboard_get-dashboard-activeuser-data', ['uses' => 'Admin\UserDashboardDataController@getActiveuserData', 'as' => 'user_dashboard_dashboard_activeuser.get_data']);
Route::post('user_dashboard_get-dashboard-courses-data', ['uses' => 'Admin\UserDashboardDataController@getCoursesData', 'as' => 'user_dashboard_dashboard_courses.get_data']);
Route::post('user_dashboard_get-dashboard-topcourses-data', ['uses' => 'Admin\UserDashboardDataController@getTopCoursesData', 'as' => 'user_dashboard_dashboard_topcourses.get_data']);
Route::post('user-get-dashboard-crt-user', ['uses' => 'Admin\UserDashboardDataController@getCrtUser']);
Route::post('user-get-dashboard-user-courses', ['uses' => 'Admin\UserDashboardDataController@getUserCourses']);
Route::post('user-get-dashboard-user-courses-list', ['uses' => 'Admin\UserDashboardDataController@getUserCoursesList', 'as' => 'user_courses_list.get_data']);

Route::get('login-user-designation-ajax/{id}', 'DashboardController@loginUserDesignation');
Route::get('login-user-tabs-ajax/{id}', 'DashboardController@loginUsertabs');
Route::get('crtDetails-ajax/{id}', 'DashboardController@crtDetails');

/** Training group photo for logged in user */
Route::get('traininggroupphotoview/{groupphoto}', [TrainingGroupPhotoController::class, 'getDoc'])->name('traininggroupphoto.document');

// Super Admin Routes
Route::group(['middleware' => 'role:administrator'], function () {
	//------------designations-----//
	Route::resource('designations', 'Admin\DesignationsController');
	Route::get('get-designations-data', ['uses' => 'Admin\DesignationsController@getData', 'as' => 'designations.get_data']);
	Route::get('designations/department-ajax/{id}', ['uses' => 'Admin\DesignationsController@departmentFilter', 'as' => 'designations.department-ajax']);
	Route::get('designations/office-ajax/{id}', ['uses' => 'Admin\DesignationsController@officeFilter', 'as' => 'designations.office-ajax']);

	Route::get('designations/unpublish/{id}', ['uses' => 'Admin\DesignationsController@unpublish', 'as' => 'designations.unpublish']);
	Route::get('designations/publish/{id}', ['uses' => 'Admin\DesignationsController@publish', 'as' => 'designations.publish']);
	Route::get('designations/designation_ajax/{id}', ['uses' => 'Admin\DesignationsController@designation_ajax', 'as' => 'designations.designation_ajax']);
	Route::get('designations/{designationid}/filterdesignation/{id}', ['uses' => 'Admin\DesignationsController@filterdesignation', 'as' => 'designations.filterdesignation']);

	//===== Settings Routes =====//
	Route::get('settings/general', ['uses' => 'Admin\ConfigController@getGeneralSettings', 'as' => 'general-settings']);
	Route::post('settings/general', ['uses' => 'Admin\ConfigController@saveGeneralSettings']);
	Route::get('settings/usermanual', ['uses' => 'Admin\ConfigController@userManual'])->name('usermanual');

	Route::get('settings/social', ['uses' => 'Admin\ConfigController@getSocialSettings'])->name('social-settings');
	Route::post('settings/social', ['uses' => 'Admin\ConfigController@saveSocialSettings']);

	Route::get('contact', ['uses' => 'Admin\ConfigController@getContact'])->name('contact-settings');
	Route::get('footer', ['uses' => 'Admin\ConfigController@getFooter'])->name('footer-settings');

	Route::get('settings/feedback', ['uses' => 'Admin\ConfigController@feedback'])->name('feedback');

	////////////////////////addtional default setting///////////////////////

	Route::get('settings/default', ['uses' => 'Admin\ConfigController@getDefaultSettings', 'as' => 'default-settings']);
	Route::post('settings/default', ['uses' => 'Admin\ConfigController@saveDefaultSettings']);

	Route::get('settings/department-ajax/{id}', ['uses' => 'Admin\ConfigController@departmentFilter', 'as' => 'default-settings.department-ajax']);

	////////////////////////addtional self course expiry///////////////////////

	Route::get('settings/self-course', ['uses' => 'Admin\ConfigController@selfCourse', 'as' => 'self-course']);
	Route::post('settings/expiry-day-course', ['uses' => 'Admin\ConfigController@expiryDayCourse'])->name('expiry-day-course');

	Route::get('troubleshoot', 'Admin\ConfigController@troubleshoot')->name('troubleshoot');
	/**
	 * 
	 * Maintainance Mode routes Rishabh 20-04-2023
	 * 
	 */
	Route::get('admin/maintainance', [MaintainanceModeController::class, 'index'])->name('maintainance.index');
	Route::post('admin/maintainance', [MaintainanceModeController::class, 'toggleMaintainance'])->name('maintainance.toggle');
	/**
	 * 
	 * Digital Data Sync routes Rishabh 26-04-2023
	 * 
	 */
	Route::get('admin/digital-data-sync', [NicDigitalDataController::class, 'index'])->name('digitaldata.index');
	Route::post('admin/digital-data-sync', [NicDigitalDataController::class, 'syncDigitalData'])->name('digitaldata.sync')->middleware('throttle:digital_data_sync');
	Route::post('admin/switch-provider', [NicDigitalDataController::class, 'setProvider'])->name('digitaldata.setProvider');

	/**
	 * 
	 * Webinar Data Sync routes
	 * 
	 */
	Route::get('admin/webinar-data-sync', [NicDigitalDataController::class, 'webinarindex'])->name('webinardata.index');
	Route::post('admin/webinar-data-sync', [NicDigitalDataController::class, 'syncWebinarData'])->name('webinardata.sync');

	// iGot Data Fatch
	Route::get('enrolment-report', ['uses' => 'Admin\IGotController@fetchEnrolmentReport'])->name('igot.enrolment-report');
	// Route::get('user-report', ['uses' => 'Admin\IGotController@fetchUserReport']);
	Route::get('user-report', ['uses' => 'Admin\IGotController@fetchUserReport'])->name('igot.user-report');

	//------------banners-----//

	Route::resource('banners', 'Admin\BannersController');
	Route::get('get-banners-data', ['uses' => 'Admin\BannersController@getData', 'as' => 'banners.get_data']);
	Route::get('banners/publish/{id}', ['uses' => 'Admin\BannersController@publish', 'as' => 'banners.publish']);
	Route::get('banners/unpublish/{id}', ['uses' => 'Admin\BannersController@unpublish', 'as' => 'banners.unpublish']);

	//===== Teachers Routes =====//
	Route::resource('teachers', 'Admin\TeachersController');
	Route::get('get-teachers-data', ['uses' => 'Admin\TeachersController@getData', 'as' => 'teachers.get_data']);
	Route::post('teachers_mass_destroy', ['uses' => 'Admin\TeachersController@massDestroy', 'as' => 'teachers.mass_destroy']);
	Route::post('teachers_restore/{id}', ['uses' => 'Admin\TeachersController@restore', 'as' => 'teachers.restore']);
	Route::delete('teachers_perma_del/{id}', ['uses' => 'Admin\TeachersController@perma_del', 'as' => 'teachers.perma_del']);

	//------------locations-----//

	Route::resource('locations', 'Admin\LocationsController');
	Route::get('get-locations-data', ['uses' => 'Admin\LocationsController@getData', 'as' => 'locations.get_data']);
	Route::get('locations/department-ajax/{id}', ['uses' => 'Admin\LocationsController@departmentFilter', 'as' => 'locations.department-ajax']);
	Route::get('locations/cities-ajax/{id}', ['uses' => 'Admin\LocationsController@citiesFilter', 'as' => 'locations.cities-ajax']);

	Route::get('locations/unpublish/{id}', ['uses' => 'Admin\LocationsController@unpublish', 'as' => 'locations.unpublish']);
	Route::get('locations/publish/{id}', ['uses' => 'Admin\LocationsController@publish', 'as' => 'locations.publish']);

	//---------Difficulty Routes------//

	Route::resource('difficulty', 'Admin\DifficultyController');
	Route::get('get-difficulty-data', ['uses' => 'Admin\DifficultyController@getData', 'as' => 'difficulty.get_data']);
	Route::get('difficulty/unpublish/{id}', ['uses' => 'Admin\DifficultyController@unpublish', 'as' => 'difficulty.unpublish']);
	Route::get('difficulty/publish/{id}', ['uses' => 'Admin\DifficultyController@publish', 'as' => 'difficulty.publish']);

	//---------Ministry Routes------//

	Route::resource('ministry', 'Admin\MinistryController');
	Route::get('get-ministry-data', ['uses' => 'Admin\MinistryController@getData', 'as' => 'ministry.get_data']);
	Route::get('ministry/unpublish/{id}', ['uses' => 'Admin\MinistryController@unpublish', 'as' => 'ministry.unpublish']);
	Route::get('ministry/publish/{id}', ['uses' => 'Admin\MinistryController@publish', 'as' => 'ministry.publish']);

	//---------Crt Batch Routes------//

	Route::resource('crtbatch', 'Admin\CrtbatchController');
	Route::get('get-crtbatch-data', ['uses' => 'Admin\CrtbatchController@getData', 'as' => 'crtbatch.get_data']);
	Route::get('crtbatch/unpublish/{id}', ['uses' => 'Admin\CrtbatchController@unpublish', 'as' => 'crtbatch.unpublish']);
	Route::get('crtbatch/publish/{id}', ['uses' => 'Admin\CrtbatchController@publish', 'as' => 'crtbatch.publish']);


	//---------Crt Tier Routes------//

	Route::resource('crttier', 'Admin\CrttierController');
	Route::get('get-crttier-data', ['uses' => 'Admin\CrttierController@getData', 'as' => 'crttier.get_data']);
	Route::get('crttier/unpublish/{id}', ['uses' => 'Admin\CrttierController@unpublish', 'as' => 'crttier.unpublish']);
	Route::get('crttier/publish/{id}', ['uses' => 'Admin\CrttierController@publish', 'as' => 'crttier.publish']);

	//---------training_competency_level Routes------//

	Route::resource('trainingcompetencylevel', 'Admin\TrainingcompetencylevelController');
	Route::get('get-trainingcompetencylevel-data', ['uses' => 'Admin\TrainingcompetencylevelController@getData', 'as' => 'trainingcompetencylevel.get_data']);
	Route::get('trainingcompetencylevel/unpublish/{id}', ['uses' => 'Admin\TrainingcompetencylevelController@unpublish', 'as' => 'trainingcompetencylevel.unpublish']);
	Route::get('trainingcompetencylevel/publish/{id}', ['uses' => 'Admin\TrainingcompetencylevelController@publish', 'as' => 'trainingcompetencylevel.publish']);


	// ---------Year-----------------------//
	Route::resource('year', 'Admin\YearController');
	Route::get('get-year-data', ['uses' => 'Admin\YearController@getData', 'as' => 'year.get_data']);
	Route::get('year/department-ajax/{id}', ['uses' => 'Admin\YearController@departmentFilter', 'as' => 'years.department-ajax']);
	Route::get('year/office-ajax/{id}', ['uses' => 'Admin\YearController@officeFilter', 'as' => 'years.office-ajax']);

	Route::get('year/unpublish/{id}', ['uses' => 'Admin\YearController@unpublish', 'as' => 'year.unpublish']);
	Route::get('year/publish/{id}', ['uses' => 'Admin\YearController@publish', 'as' => 'year.publish']);

	// ---------Organization Departments-----------------------//
	Route::resource('organization_departments', 'Admin\OrganizationDepartmentsController');
	Route::get('get-organization_departments-data', ['uses' => 'Admin\OrganizationDepartmentsController@getData', 'as' => 'organization_departments.get_data']);
	Route::get('organization_departments/office-ajax/{id}', ['uses' => 'Admin\OrganizationDepartmentsController@officeFilter', 'as' => 'organization_departments.office-ajax']);
	Route::get('organization_departments/unpublish/{organization_department}', ['uses' => 'Admin\OrganizationDepartmentsController@unpublish', 'as' => 'organization_departments.unpublish']);
	Route::get('organization_departments/publish/{organization_department}', ['uses' => 'Admin\OrganizationDepartmentsController@publish', 'as' => 'organization_departments.publish']);

	// ---------Subject-----------------------// 
	Route::resource('subject', 'Admin\SubjectController');
	Route::get('get-subject-data', ['uses' => 'Admin\SubjectController@getData', 'as' => 'subject.get_data']);
	Route::get('subject/office-ajax/{id}', ['uses' => 'Admin\SubjectController@officeFilter', 'as' => 'subject.office-ajax']);
	Route::get('subject/selectinstitute/{id}', ['uses' => 'Admin\SubjectController@selectinstitute', 'as' => 'subject.selectinstitute']);
	Route::get('subject/unpublish/{subject}', ['uses' => 'Admin\SubjectController@unpublish', 'as' => 'subject.unpublish']);
	Route::get('subject/publish/{subject}', ['uses' => 'Admin\SubjectController@publish', 'as' => 'subject.publish']);

	// ---------Training types-----------------------//
	Route::resource('training_types', 'Admin\Training_typesController');
	Route::get('get-training_types-data', ['uses' => 'Admin\Training_typesController@getData', 'as' => 'training_types.get_data']);
	Route::get('training_types/publish/{training_type}', ['uses' => 'Admin\Training_typesController@publish', 'as' => 'training_types.publish']);
	Route::get('training_types/unpublish/{training_type}', ['uses' => 'Admin\Training_typesController@unpublish', 'as' => 'training_types.unpublish']);

	//------------States-----//

	Route::resource('states', 'Admin\StatesController');
	Route::get('get-states-data', ['uses' => 'Admin\StatesController@getData', 'as' => 'states.get_data']);
	Route::get('states/unpublish/{id}', ['uses' => 'Admin\StatesController@unpublish', 'as' => 'states.unpublish']);
	Route::get('states/publish/{id}', ['uses' => 'Admin\StatesController@publish', 'as' => 'states.publish']);

	//------------Cities-----//

	Route::resource('cities', 'Admin\CitiesController');
	Route::get('get-cities-data', ['uses' => 'Admin\CitiesController@getData', 'as' => 'cities.get_data']);
	Route::get('cities/unpublish/{id}', ['uses' => 'Admin\CitiesController@unpublish', 'as' => 'cities.unpublish']);
	Route::get('cities/publish/{id}', ['uses' => 'Admin\CitiesController@publish', 'as' => 'cities.publish']);


	// ---------Department Role-----------------------//
	Route::resource('department_role', 'Admin\DepartmentRoleController');
	Route::get('get-department_role-data', ['uses' => 'Admin\DepartmentRoleController@getData', 'as' => 'department_role.get_data']);
	Route::get('department_role/office-ajax/{id}', ['uses' => 'Admin\DepartmentRoleController@officeFilter', 'as' => 'department_role.office-ajax']);
	Route::get('department_role/parent-department-ajax/{id}', ['uses' => 'Admin\DepartmentRoleController@parentDepartmentFilter', 'as' => 'department_role.parent-department-ajax']);
	Route::get('department_role/unpublish/{id}', ['uses' => 'Admin\DepartmentRoleController@unpublish', 'as' => 'department_role.unpublish']);
	Route::get('department_role/publish/{id}', ['uses' => 'Admin\DepartmentRoleController@publish', 'as' => 'department_role.publish']);



	// ---------Track-----------------------//
	Route::resource('track', 'Admin\TrackController');
	Route::get('get-track-data', ['uses' => 'Admin\TrackController@getData', 'as' => 'track.get_data']);
	Route::get('track/department-ajax/{id}', ['uses' => 'Admin\TrackController@departmentFilter', 'as' => 'tracks.department-ajax']);
	Route::get('track/office-ajax/{id}', ['uses' => 'Admin\TrackController@officeFilter', 'as' => 'track.office-ajax']);

	Route::get('track/unpublish/{id}', ['uses' => 'Admin\TrackController@unpublish', 'as' => 'track.unpublish']);
	Route::get('track/publish/{id}', ['uses' => 'Admin\TrackController@publish', 'as' => 'track.publish']);


	// ---------Training-Type-----------------------//

	//Route::resource('training-types', 'Admin\TrainingTypeController');
	//Route::get('get-institutes-industries-data', ['uses' => 'Admin\TrainingTypeController@getData', 'as' => 'training-types.get_data']);


	//Route::resource('trainingtype', 'Admin\TrainingtypeController');
	//Route::get('get-trainingtype-data', ['uses' => 'Admin\TrainingtypeController@getData', 'as' => 'trainingtypes.get_data']);


	/*Route::get('get/department-ajax/{id}', ['uses' => 'Admin\TrainingtypeController@departmentFilter', 'as' => 'trainingtypes.department-ajax']);
	Route::get('trainingtype/unpublish/{id}', ['uses' => 'Admin\TrainingtypeController@unpublish', 'as' => 'trainingtypes.unpublish']);
	Route::get('trainingtype/publish/{id}', ['uses' => 'Admin\TrainingtypeController@publish', 'as' => 'trainingtypes.publish']); */



	// ---------Section-----------------------//
	Route::resource('section', 'Admin\SectionofficerController');
	Route::get('get-section-data', ['uses' => 'Admin\SectionofficerController@getData', 'as' => 'section.get_data']);
	Route::get('get/section-ajax/{id}', ['uses' => 'Admin\SectionofficerController@departmentFilter', 'as' => 'sections.section-ajax']);
	Route::get('venue/section-ajax/{id}', ['uses' => 'Admin\SectionofficerController@officeFilter', 'as' => 'section.office-ajax']);
	Route::get('section/publish/{id}', ['uses' => 'Admin\SectionofficerController@publish', 'as' => 'section.publish']);
	Route::get('section/unpublish/{id}', ['uses' => 'Admin\SectionofficerController@unpublish', 'as' => 'section.unpublish']);





	// ---------Crt-----------------------//
	//Route::resource('crt', 'Admin\CrtController');
	//Route::get('get-crt-data', ['uses' => 'Admin\CrtController@getData', 'as' => 'crt.get_data']);
	//Route::get('get/crt-ajax/{id}', ['uses' => 'Admin\CrtController@departmentFilter', 'as' => 'crts.section-ajax']);
	//Route::get('crt/section-ajax/{id}', ['uses' => 'Admin\CrtController@officeFilter', 'as' => 'crt.office-ajax']);
	//Route::get('crt/office-ajax/{id}', ['uses' => 'Admin\CrtController@officeFilter', 'as' => 'crt.office-ajax']);
	//Route::get('crt/category-ajax/{id}', ['uses' => 'Admin\CrtController@categoryFilter', 'as' => 'crt.category-ajax']);
	//Route::get('crt/city-ajax/{id}', ['uses' => 'Admin\CrtController@cityFilter', 'as' => 'crt.city-ajax']);
	//Route::get('crt/training_for-ajax/{id}', ['uses' => 'Admin\CrtController@trainingForFilter', 'as' => 'crt.training_for-ajax']);
	//Route::get('crt/faculty-ajax/{id}', ['uses' => 'Admin\CrtController@facultyFilter', 'as' => 'crt.faculty-ajax']); 
	//Route::get('crt/unpublish/{id}', ['uses' => 'Admin\CrtController@unpublish', 'as' => 'crt.unpublish']); 
	//Route::get('crt/publish/{id}', ['uses' => 'Admin\CrtController@publish', 'as' => 'crt.publish']);

	///////////////////////Route Created get data role dashboard ///////////////////////////////////


	Route::post('role_dashboard_get-live-training-data', ['uses' => 'Admin\AjaxController@rolegetLiveTrainingData', 'as' => 'role_dashboard_live_training.get_data']);
	Route::post('role_dashboard_get-completed-training-data', ['uses' => 'Admin\AjaxController@rolegetCompletedTrainingData', 'as' => 'role_dashboard_completed_training.get_data']);
	Route::post('role_dashboard_get-upcoming-training-data', ['uses' => 'Admin\AjaxController@rolegetUpcomingTrainingData', 'as' => 'role_dashboard_upcoming_training.get_data']);


	Route::post('role_dashboard_get-live-seminar-data', ['uses' => 'Admin\AjaxController@rolegetLiveSeminarData', 'as' => 'role_dashboard_live_seminar.get_data']);
	Route::post('role_dashboard_get-completed-seminar-data', ['uses' => 'Admin\AjaxController@getCompletedSeminarData', 'as' => 'role_dashboard_completed_seminar.get_data']);
	Route::post('role_dashboard_get-upcoming-seminar-data', ['uses' => 'Admin\AjaxController@getUpcomingSeminarData', 'as' => 'role_dashboard_upcoming_seminar.get_data']);


	Route::post('role_dashboard_get-live-briefing-data', ['uses' => 'Admin\AjaxController@rolegetLiveBriefingData', 'as' => 'role_dashboard_live_briefing.get_data']);
	Route::post('role_dashboard_get-completed-briefing-data', ['uses' => 'Admin\AjaxController@rolegetCompletedBriefingData', 'as' => 'role_dashboard_completed_briefing.get_data']);
	Route::post('role_dashboard_get-upcoming-briefing-data', ['uses' => 'Admin\AjaxController@rolegetUpcomingBriefingData', 'as' => 'role_dashboard_upcoming_briefing.get_data']);

	Route::post('role_dashboard_get-live-user-data', ['uses' => 'Admin\AjaxController@rolegetLiveUserData', 'as' => 'role_dashboard_live_user.get_data']);

	Route::post('role_dashboard_get-dashboard-courses-data', ['uses' => 'Admin\AjaxController@rolegetCoursesData', 'as' => 'role_dashboard_dashboard_courses.get_data']);

	Route::post('role_dashboard_get-dashboard-totaluser-data', ['uses' => 'Admin\AjaxController@rolegetTotaluserData', 'as' => 'role_dashboard_dashboard_totaluser.get_data']);
	Route::post('role_dashboard_get-dashboard-activeuser-data', ['uses' => 'Admin\AjaxController@rolegetActiveuserData', 'as' => 'role_dashboard_dashboard_activeuser.get_data']);

	Route::post('role_dashboard_get-dashboard-topcourses-data', ['uses' => 'Admin\AjaxController@rolegetTopCoursesData', 'as' => 'role_dashboard_dashboard_topcourses.get_data']);



	Route::get('/searchcategory/{id}', ['uses' => 'Admin\AjaxController@searchcategory', 'as' => 'searchcategory']);


	////////////////////////Route Created get data by dashboard ///////////////////////////////////
	Route::post('dashboard_dashboard_topperformers', ['uses' => 'Admin\DashboardDataController@dashboardTopperformers', 'as' => 'dashboard_dashboard_topperformers.get_data']);
	Route::post('state_dashboard_dashboard_topperformers', ['uses' => 'Admin\DashboardDataController@dashboardTopperformersState', 'as' => 'states_dashboard_dashboard_topperformers.get_data']);

	Route::post('search_dashboard_dashboard_topperformers', ['uses' => 'Admin\AjaxController@dashboardTopperformers', 'as' => 'search_dashboard_dashboard_topperformers.get_data']);
	Route::post('search_state_dashboard_dashboard_topperformers', ['uses' => 'Admin\AjaxController@dashboardTopperformersState', 'as' => 'search_state_dashboard_dashboard_topperformers.get_data']);
	Route::post('search_dashboard_dashboard_topperformers_role', ['uses' => 'Admin\AjaxController@dashboardTopperformersRole', 'as' => 'search_dashboard_dashboard_topperformers_role.get_data']);

	Route::post('get-dashboard-performeruser-courses-list', ['uses' => 'Admin\DashboardDataController@dashboardTopperformersCourse', 'as' => 'state_dashboard_dashboard_topperformers.get_data']);

	//PAN India Live Event Route	
	Route::post('dashboard_get-live-training-data', ['uses' => 'Admin\DashboardDataController@getLiveTrainingData', 'as' => 'dashboard_live_training.get_data']);
	Route::post('dashboard_get-total-training-data', ['uses' => 'Admin\DashboardDataController@getTotalTrainingData', 'as' => 'dashboard_total_training.get_data']);
	Route::post('dashboard_get-completed-training-data', ['uses' => 'Admin\DashboardDataController@getCompletedTrainingData', 'as' => 'dashboard_completed_training.get_data']);
	Route::post('dashboard_get-online-training-data', ['uses' => 'Admin\DashboardDataController@getOnlineTrainingData', 'as' => 'dashboard_online_training.get_data']);
	Route::post('dashboard_get-classroom-training-data', ['uses' => 'Admin\DashboardDataController@getClassroomTrainingData', 'as' => 'dashboard_classroom_training.get_data']);
	Route::post('dashboard_get-upcoming-training-data', ['uses' => 'Admin\DashboardDataController@getUpcomingTrainingData', 'as' => 'dashboard_upcoming_training.get_data']);
	Route::post('dashboard_get-ongoing-training-data', ['uses' => 'Admin\DashboardDataController@getOngoingTrainingData', 'as' => 'dashboard_ongoing_training.get_data']);
	//Crt Training Route HQ

	Route::post('dashboard_get-HQ-total-training-data', ['uses' => 'Admin\DashboardDataController@getTotalTrainingDataHQ', 'as' => 'dashboard_total_training.get_dataHQ']);
	Route::post('dashboard_get-HQ-completed-training-data', ['uses' => 'Admin\DashboardDataController@getCompletedTrainingDataHQ', 'as' => 'dashboard_completed_training.get_dataHQ']);
	Route::post('dashboard_get-HQ-online-training-data', ['uses' => 'Admin\DashboardDataController@getOnlineTrainingDataHQ', 'as' => 'dashboard_online_training.get_dataHQ']);
	Route::post('dashboard_get-HQ-classroom-training-data', ['uses' => 'Admin\DashboardDataController@getClassroomTrainingDataHQ', 'as' => 'dashboard_classroom_training.get_dataHQ']);
	Route::post('dashboard_get-HQ-upcoming-training-data', ['uses' => 'Admin\DashboardDataController@getUpcomingTrainingDataHQ', 'as' => 'dashboard_upcoming_training.get_dataHQ']);

	//Crt Training Route By State 
	Route::post('dashboard_get-live-training-data-state', ['uses' => 'Admin\DashboardDataController@getLiveTrainingStateData', 'as' => 'dashboard_live_training_state.get_data']);
	Route::post('dashboard_get-total-training-data-state', ['uses' => 'Admin\DashboardDataController@getTotalTrainingStateData', 'as' => 'dashboard_total_training_state.get_data']);
	Route::post('dashboard_get-completed-training-data-state', ['uses' => 'Admin\DashboardDataController@getCompletedTrainingStateData', 'as' => 'dashboard_completed_training_state.get_data']);
	Route::post('dashboard_get-upcoming-training-data-state', ['uses' => 'Admin\DashboardDataController@getUpcomingTrainingStateData', 'as' => 'dashboard_upcoming_training_state.get_data']);
	Route::post('dashboard_get-online-training-data-state', ['uses' => 'Admin\DashboardDataController@getOnlineTrainingStateData', 'as' => 'dashboard_online_training_state.get_data']);
	Route::post('dashboard_get-classroom-training-data-state', ['uses' => 'Admin\DashboardDataController@getClassroomTrainingStateData', 'as' => 'dashboard_classroom_training_state.get_data']);


	Route::post('dashboard_get-live-seminar-data', ['uses' => 'Admin\DashboardDataController@getLiveSeminarData', 'as' => 'dashboard_live_seminar.get_data']);
	Route::post('dashboard_get-total-seminar-data', ['uses' => 'Admin\DashboardDataController@getTotalSeminarData', 'as' => 'dashboard_total_seminar.get_data']);
	Route::post('dashboard_get-completed-seminar-data', ['uses' => 'Admin\DashboardDataController@getTotalSeminarData', 'as' => 'dashboard_completed_seminar.get_data']);
	Route::post('dashboard_get-upcoming-seminar-data', ['uses' => 'Admin\DashboardDataController@getUpcomingSeminarData', 'as' => 'dashboard_upcoming_seminar.get_data']);
	Route::post('dashboard_get-online-seminar-data', ['uses' => 'Admin\DashboardDataController@getOnlineSeminarData', 'as' => 'dashboard_online_seminar.get_data']);
	Route::post('dashboard_get-classroom-seminar-data', ['uses' => 'Admin\DashboardDataController@getClassroomSeminarData', 'as' => 'dashboard_classroom_seminar.get_data']);

	//Seminar List By State
	Route::post('dashboard_get-live-seminar-data-state', ['uses' => 'Admin\DashboardDataController@getLiveSeminarStateData', 'as' => 'dashboard_live_seminar_state.get_data']);
	Route::post('dashboard_get-total-seminar-data-state', ['uses' => 'Admin\DashboardDataController@getTotalSeminarStateData', 'as' => 'dashboard_total_seminar_state.get_data']);
	Route::post('dashboard_get-completed-seminar-data-state', ['uses' => 'Admin\DashboardDataController@getCompletedSeminarStateData', 'as' => 'dashboard_completed_seminar_state.get_data']);
	Route::post('dashboard_get-upcoming-seminar-data-state', ['uses' => 'Admin\DashboardDataController@getUpcomingSeminarStateData', 'as' => 'dashboard_upcoming_seminar_state.get_data']);
	Route::post('dashboard_get-online-seminar-data-state', ['uses' => 'Admin\DashboardDataController@getOnlineSeminarStateData', 'as' => 'dashboard_online_seminar_state.get_data']);
	Route::post('dashboard_get-classroom-seminar-data-state', ['uses' => 'Admin\DashboardDataController@getClassroomSeminarStateData', 'as' => 'dashboard_classroom_seminar_state.get_data']);

	Route::post('dashboard_get-live-briefing-data', ['uses' => 'Admin\DashboardDataController@getLiveBriefingData', 'as' => 'dashboard_live_briefing.get_data']);
	Route::post('dashboard_get-total-briefing-data', ['uses' => 'Admin\DashboardDataController@getTotalBriefingData', 'as' => 'dashboard_total_briefing.get_data']);
	Route::post('dashboard_get-completed-briefing-data', ['uses' => 'Admin\DashboardDataController@getCompletedBriefingData', 'as' => 'dashboard_completed_briefing.get_data']);
	Route::post('dashboard_get-upcoming-briefing-data', ['uses' => 'Admin\DashboardDataController@getUpcomingBriefingData', 'as' => 'dashboard_upcoming_briefing.get_data']);
	Route::post('dashboard_get-online-briefing-data', ['uses' => 'Admin\DashboardDataController@getOnlineBriefingData', 'as' => 'dashboard_online_briefing.get_data']);
	Route::post('dashboard_get-classroom-briefing-data', ['uses' => 'Admin\DashboardDataController@getClassroomBriefingData', 'as' => 'dashboard_classroom_briefing.get_data']);

	//Brefing list By State
	Route::post('dashboard_get-live-briefing-data-state', ['uses' => 'Admin\DashboardDataController@getLiveBriefingStateData', 'as' => 'dashboard_live_briefing_state.get_data']);
	Route::post('dashboard_get-total-briefing-data-state', ['uses' => 'Admin\DashboardDataController@getTotalBriefingStateData', 'as' => 'dashboard_total_briefing_state.get_data']);
	Route::post('dashboard_get-completed-briefing-data-state', ['uses' => 'Admin\DashboardDataController@getCompletedBriefingStateData', 'as' => 'dashboard_completed_briefing_state.get_data']);
	Route::post('dashboard_get-upcoming-briefing-data-state', ['uses' => 'Admin\DashboardDataController@getUpcomingBriefingStateData', 'as' => 'dashboard_upcoming_briefing_state.get_data']);
	Route::post('dashboard_get-online-briefing-data-state', ['uses' => 'Admin\DashboardDataController@getOnlineBriefingStateData', 'as' => 'dashboard_online_briefing_state.get_data']);
	Route::post('dashboard_get-classroom-briefing-data-state', ['uses' => 'Admin\DashboardDataController@getClassroomBriefingStateData', 'as' => 'dashboard_classroom_briefing_state.get_data']);

	Route::post('dashboard_get-dashboard-courses-data', ['uses' => 'Admin\DashboardDataController@getCoursesData', 'as' => 'dashboard_dashboard_courses.get_data']);
	Route::post('dashboard_get-dashboard-topcourses-data', ['uses' => 'Admin\DashboardDataController@getTopCoursesData', 'as' => 'dashboard_dashboard_topcourses.get_data']);

	Route::post('dashboard_dashboard_get-live-user-data', ['uses' => 'Admin\DashboardDataController@getLiveUserData', 'as' => 'dashboard_live_user.get_data']);

	//HQ data from HOG
	Route::post('dashboard_get-dashboard-hq-courses-data', ['uses' => 'Admin\DashboardDataController@getHQCoursesData', 'as' => 'dashboard_dashboard_hq_courses.get_data']);
	Route::post('get-dashboard-hq-category-courses', ['uses' => 'Admin\AjaxController@getHQCategoryCourses', 'as' => 'category_hq_courses.get_data']);
	Route::post('get-dashboard-hq-courses', ['uses' => 'Admin\AjaxController@getHQSubCategoryCourses', 'as' => 'subcategory_hq_courses.get_data']);

	Route::post('dashboard_get-dashboard-hq-totaluser-data', ['uses' => 'Admin\DashboardDataController@getHQTotaluserData', 'as' => 'dashboard_dashboard_hq_totaluser.get_data']);
	Route::post('get-dashboard-user-hq-courses', ['uses' => 'Admin\AjaxController@getHQUserCourses', 'as' => 'user_hq_courses.get_data']);
	Route::post('dashboard_get-dashboard-hq-activeuser-data', ['uses' => 'Admin\DashboardDataController@getHQActiveuserData', 'as' => 'dashboard_dashboard_hq_activeuser.get_data']);
	Route::post('dashboard_get-dashboard--hq-topcourses-data', ['uses' => 'Admin\DashboardDataController@getHQTopCoursesData', 'as' => 'dashboard_dashboard_hq_topcourses.get_data']);
	Route::post('get-dashboard-user-hq-courses-list', ['uses' => 'Admin\AjaxController@getHQUserCoursesList', 'as' => 'user_hq_courses_list.get_data']);
	Route::post('dashboard_dashboard_hq_topperformers', ['uses' => 'Admin\DashboardDataController@dashboardHQTopperformers', 'as' => 'dashboard_dashboard_hq_topperformers.get_data']);
	Route::post('dashboard-get-dashboard-niche-hq-courses-data', ['uses' => 'Admin\DashboardDataController@getHQNicheCoursesData', 'as' => 'dashboard_dashboard_niche_hq_courses.get_data']);
	Route::post('get-dashboard-niche-courses-hq-list', ['uses' => 'Admin\AjaxController@getHQNicheCoursesList', 'as' => 'subcategory_niche_courses_hq_list.get_data']);
	Route::post('subcategory_niche_user_hq_list', ['uses' => 'Admin\AjaxController@getHQNicheUserList', 'as' => 'subcategory_niche_user_hq_list.get_data']);
	Route::post('get-dashboard-niche-hq-courses', ['uses' => 'Admin\AjaxController@getHQNicheSubCategoryCourses', 'as' => 'subcategory_niche_hq_courses.get_data']);


	//Live User List By State
	Route::post('dashboard_get-live-user-data-state', ['uses' => 'Admin\DashboardDataController@getLiveUserStateData', 'as' => 'dashboard_live_user_state.get_data']);

	Route::post('dashboard_get-dashboard-totaluser-data', ['uses' => 'Admin\DashboardDataController@getTotaluserData', 'as' => 'dashboard_dashboard_totaluser.get_data']);
	Route::post('dashboard_get-dashboard-activeuser-data', ['uses' => 'Admin\DashboardDataController@getActiveuserData', 'as' => 'dashboard_dashboard_activeuser.get_data']);
	//By State User List	
	Route::post('dashboard_get-dashboard-totaluser-data-state', ['uses' => 'Admin\DashboardDataController@getTotaluserStateData', 'as' => 'dashboard_dashboard_totaluser_state.get_data']);
	Route::post('dashboard_get-dashboard-activeuser-data-state', ['uses' => 'Admin\DashboardDataController@getActiveuserStateData', 'as' => 'dashboard_dashboard_activeuser_state.get_data']);


	//////////////////////// Route Start created by Sudhir Singh //////////////////////////////////


	Route::post('get-live-training-data', ['uses' => 'Admin\AjaxController@getLiveTrainingData', 'as' => 'live_training.get_data']);
	Route::post('get-total-training-data', ['uses' => 'Admin\AjaxController@getTotalTrainingData', 'as' => 'total_training.get_data']);
	Route::post('get-online-training-data', ['uses' => 'Admin\AjaxController@getOnlineTrainingData', 'as' => 'online_training.get_data']);
	Route::post('get-classroom-training-data', ['uses' => 'Admin\AjaxController@getClassroomTrainingData', 'as' => 'classroom_training.get_data']);

	Route::post('get-completed-training-data', ['uses' => 'Admin\AjaxController@getCompletedTrainingData', 'as' => 'completed_training.get_data']);
	Route::post('get-upcoming-training-data', ['uses' => 'Admin\AjaxController@getUpcomingTrainingData', 'as' => 'upcoming_training.get_data']);

	//Crt Training Route By State 
	Route::post('get-live-training-data-state', ['uses' => 'Admin\AjaxController@getLiveTrainingStateData', 'as' => 'live_training_state.get_data']);
	Route::post('get-completed-training-data-state', ['uses' => 'Admin\AjaxController@getCompletedTrainingStateData', 'as' => 'completed_training_state.get_data']);
	Route::post('get-upcoming-training-data-state', ['uses' => 'Admin\AjaxController@getUpcomingTrainingStateData', 'as' => 'upcoming_training_state.get_data']);

	Route::post('get-live-seminar-data', ['uses' => 'Admin\AjaxController@getLiveSeminarData', 'as' => 'live_seminar.get_data']);
	Route::post('get-completed-seminar-data', ['uses' => 'Admin\AjaxController@getCompletedSeminarData', 'as' => 'completed_seminar.get_data']);
	Route::post('get-upcoming-seminar-data', ['uses' => 'Admin\AjaxController@getUpcomingSeminarData', 'as' => 'upcoming_seminar.get_data']);

	//Seminar List By State
	Route::post('get-live-seminar-data-state', ['uses' => 'Admin\AjaxController@getLiveSeminarStateData', 'as' => 'live_seminar_state.get_data']);
	Route::post('get-completed-seminar-data-state', ['uses' => 'Admin\AjaxController@getCompletedSeminarStateData', 'as' => 'completed_seminar_state.get_data']);
	Route::post('get-upcoming-seminar-data-state', ['uses' => 'Admin\AjaxController@getUpcomingSeminarStateData', 'as' => 'upcoming_seminar_state.get_data']);

	Route::post('get-live-briefing-data', ['uses' => 'Admin\AjaxController@getLiveBriefingData', 'as' => 'live_briefing.get_data']);
	Route::post('get-completed-briefing-data', ['uses' => 'Admin\AjaxController@getCompletedBriefingData', 'as' => 'completed_briefing.get_data']);
	Route::post('get-upcoming-briefing-data', ['uses' => 'Admin\AjaxController@getUpcomingBriefingData', 'as' => 'upcoming_briefing.get_data']);

	//Brefing list By State
	Route::post('get-live-briefing-data-state', ['uses' => 'Admin\AjaxController@getLiveBriefingStateData', 'as' => 'live_briefing_state.get_data']);
	Route::post('get-completed-briefing-data-state', ['uses' => 'Admin\AjaxController@getCompletedBriefingStateData', 'as' => 'completed_briefing_state.get_data']);
	Route::post('get-upcoming-briefing-data-state', ['uses' => 'Admin\AjaxController@getUpcomingBriefingStateData', 'as' => 'upcoming_briefing_state.get_data']);

	Route::post('get-dashboard-courses-data', ['uses' => 'Admin\AjaxController@getCoursesData', 'as' => 'dashboard_courses.get_data']);

	Route::post('get-dashboard-topcourses-data', ['uses' => 'Admin\AjaxController@getTopCoursesData', 'as' => 'dashboard_topcourses.get_data']);

	Route::post('get-live-user-data', ['uses' => 'Admin\AjaxController@getLiveUserData', 'as' => 'live_user.get_data']);
	//Live User List By State
	Route::post('get-live-user-data-state', ['uses' => 'Admin\AjaxController@getLiveUserStateData', 'as' => 'live_user_state.get_data']);

	Route::post('get-dashboard-totaluser-data', ['uses' => 'Admin\AjaxController@getTotaluserData', 'as' => 'dashboard_totaluser.get_data']);
	Route::post('get-dashboard-activeuser-data', ['uses' => 'Admin\AjaxController@getActiveuserData', 'as' => 'dashboard_activeuser.get_data']);

	Route::post('pan_get-dashboard-activeuser-data', ['uses' => 'Admin\AjaxController@pangetActiveuserData', 'as' => 'pan_dashboard_activeuser.get_data']);
	Route::post('pan_get-live-user-data', ['uses' => 'Admin\AjaxController@pangetLiveUserData', 'as' => 'pan_live_user.get_data']);
	Route::post('pan_get-dashboard-totaluser-data', ['uses' => 'Admin\AjaxController@pangetTotaluserData', 'as' => 'pan_dashboard_totaluser.get_data']);
	//By State User List	
	Route::post('get-dashboard-totaluser-data-state', ['uses' => 'Admin\AjaxController@getTotaluserStateData', 'as' => 'dashboard_totaluser_state.get_data']);
	Route::post('get-dashboard-activeuser-data-state', ['uses' => 'Admin\AjaxController@getActiveuserStateData', 'as' => 'dashboard_activeuser_state.get_data']);

	Route::post('get-dashboard-top-courses', ['uses' => 'Admin\AjaxController@getTopCourses', 'as' => 'top_courses.get_data']);


	Route::post('get-dashboard-category-courses', ['uses' => 'Admin\AjaxController@getCategoryCourses', 'as' => 'category_courses.get_data']);

	Route::post('get-dashboard-category-courses-access', ['uses' => 'Admin\AjaxController@getCategoryCoursesAccess', 'as' => 'category_courses_access.get_data']);

	Route::post('get-dashboard-courses', ['uses' => 'Admin\AjaxController@getSubCategoryCourses', 'as' => 'subcategory_courses.get_data']);
	Route::post('get-dashboard-courses-access', ['uses' => 'Admin\AjaxController@getSubCategoryCoursesAccess', 'as' => 'subcategory_courses_access.get_data']);

	Route::post('get-dashboard-niche-courses', ['uses' => 'Admin\AjaxController@getNicheSubCategoryCourses', 'as' => 'subcategory_niche_courses.get_data']);
	Route::post('get-dashboard-niche-courses-list', ['uses' => 'Admin\AjaxController@getNicheCoursesList', 'as' => 'subcategory_niche_courses_list.get_data']);
	Route::post('get-dashboard-niche-courses-list-state', ['uses' => 'Admin\DashboardDataController@getNicheCoursesListState', 'as' => 'subcategory_niche_courses_list_state.get_data']);

	Route::post('get-dashboard-niche-courses-user', ['uses' => 'Admin\AjaxController@getNicheCoursesUserList', 'as' => 'subcategory_niche_courses_user_list.get_data']);

	Route::post('subcategory_niche_user_list', ['uses' => 'Admin\AjaxController@getNicheUserList', 'as' => 'subcategory_niche_user_list.get_data']);
	Route::post('subcategory_niche_user_list_state', ['uses' => 'Admin\DashboardDataController@getNicheUserListState', 'as' => 'subcategory_niche_user_list_state.get_data']);

	Route::post('get-dashboard-niche-user-courses', ['uses' => 'Admin\AjaxController@getNicheCourseUserList', 'as' => 'get-dashboard-niche-user-courses.get_data']);

	Route::post('get-dashboard-user-courses', ['uses' => 'Admin\AjaxController@getUserCourses', 'as' => 'user_courses.get_data']);

	Route::post('get-dashboard-crt-user', ['uses' => 'Admin\AjaxController@getCrtUser']);
	Route::post('get-dashboard-user-courses-list', ['uses' => 'Admin\AjaxController@getUserCoursesList']);


	//------------newsflash-----//


	Route::get('get-newsflash-data', ['uses' => 'Admin\NewsFlashController@getData', 'as' => 'newsflash.get_data']);

	Route::get('newsflash/unpublish/{id}', ['uses' => 'Admin\NewsFlashController@unpublish', 'as' => 'newsflash.unpublish']);
	Route::get('newsflash/publish/{id}', ['uses' => 'Admin\NewsFlashController@publish', 'as' => 'newsflash.publish']);
	Route::resource('newsflash', 'Admin\NewsFlashController');

	/////  Feature Allow /disallow
	Route::resource('features', 'Admin\FeatureController');
	Route::put('/{feature}', [FeatureController::class, 'update'])->name('features.update');
});

/******** User Crt */
Route::get('get-nomination-training', [TrainingController::class, 'getUpcomingTraining'])->name('training.nomination.index');;
Route::get('get-nomination-unplublish-training', [TrainingController::class, 'getUplublishTraining'])->name('training.nomination.unpublish');
Route::get('training-nominate-yourself/{crt}', [TrainingController::class, 'nominateYourself'])->name('training.nominate.yourself');
// HQ Admin Routes
Route::group(['middleware' => GateAllows::class . ':user-is-hq-admin'], function () {

	//financialamount

	Route::get('financialamount', ['uses' => 'Admin\FinancialamountController@financialamount_list', 'as' => 'financialamount.index']);
	Route::post('financialamount-data', ['uses' => 'Admin\FinancialamountController@getfinancialamountData', 'as' => 'financialamount-data']);
	Route::get('financialamount_edit/{id}', ['uses' => 'Admin\FinancialamountController@uploadfinancialamount_edit', 'as' => 'financialamount_edit']);
	Route::post('update-financialamount-data', ['uses' => 'Admin\FinancialamountController@updatefinancialamountData', 'as' => 'update-financialamount-data']);

	//expenditure-financial-year
	Route::get('expenditure-financial-year-search', ['uses' => 'Admin\FinancialamountController@expenditureDateListSearch', 'as' => 'expenditure-financial-year-search']);
	Route::get('expenditurefinancialtrainingTrackList', ['uses' => 'Admin\FinancialamountController@expenditurefinancialtrainingTrackList', 'as' => 'expenditurefinancialtrainingTrackList']);
	Route::post('expenditure-financial-year-total', ['uses' => 'Admin\FinancialamountController@getexpenditurefinancialData', 'as' => 'expenditure-financial-year-total']);



	Route::get('trainings-conducted-financial-year', ['uses' => 'Admin\TrainingconductedController@officerstrained_list', 'as' => 'trainings-conducted-financial-year']);
	Route::post('get_officerstrained_data', ['uses' => 'Admin\TrainingconductedController@get_officerstrained_data', 'as' => 'officerstrained.get_officerstrained_data']);
	Route::get('all-conducted-category', ['uses' => 'Admin\TrainingconductedController@allCategory', 'as' => 'officerstrained.all-conducted-category']);

	Route::get('other-trainings-nomination', ['uses' => 'Admin\TrainingReportController@othertrainings_list', 'as' => 'other-trainings-nomination']);
Route::post('other-training-date-listajax', ['uses' => 'Admin\TrainingReportController@othertrainingDateListAjax', 'as' => 'other-training-date-listajax']);


	Route::get('summary-of-designation-wise-participation', ['uses' => 'Admin\TrainingReportController@GropStateELearningListReport', 'as' => 'summary-of-designation-wise-participation-search']);
	Route::get('getCategoryTrainingStatusOne', ['uses' => 'Admin\TrainingReportController@getCategoryTrainingStatusOne', 'as' => 'getCategoryTrainingStatusOne']);
	Route::get('trainingTitle', ['uses' => 'Admin\TrainingReportController@trainingTitle', 'as' => 'trainingTitle']);
	Route::post('summary-of-designation-wise-participation-listajax', ['uses' => 'Admin\TrainingReportController@completedDesignationByTraiingListAjax', 'as' => 'summary-of-designation-wise-participation-listajax']);
	Route::get('get-total-list-show-modal', ['uses' => 'Admin\TrainingReportController@getTotalListShowModalListAjax', 'as' => 'get-total-list-show-modal']);


	/// ------ Report -------//
	Route::get('estimated-expenditure-training', [TrainingReportController::class, 'estimatedExpenditureTraining'])->name('training.report.estimated_expenditure');
	Route::get('get-training-by-track/{track}/{year}/', [TrainingReportController::class, 'getTrainingBytrackId'])->name('get.training.by.track');
	Route::get('get-estimated-expenditure-training-ajax/{training}/{type}', [TrainingReportController::class, 'getEstimatedExpenditureAjax'])->name('get.all.estimated.ajax');
	Route::get('get-category-by-track/{track}/', [TrainingReportController::class, 'getCategoryBytrackId'])->name('get.category.by.track');
	Route::get('get-training-by-category/{category}/{from_date}/{to_date}/{type}', [TrainingReportController::class, 'getTrainingByCategory'])->name('get.training.by.category');
	Route::get('get-track/{from_date}/{to_date}', [TrainingReportController::class, 'getTrack'])->name('get.track.by.date');
	Route::get('year-wise-training-name-ajax/{trainingId}', [TrainingReportController::class, 'trainingFilterName'])->name('year-wise-training-name-ajax');

	// Training Details Year Wise
	Route::get('training-details-yearwise', ['uses' => 'Admin\TrainingReportController@trainingDetailsYearWise', 'as' => 'training_report.training-details-yearwise']);
	Route::get('getTrainingData', ['uses' => 'Admin\TrainingReportController@getTrainingData', 'as' => 'getTrainingData']);
	Route::post('training-data-yearwise', ['uses' => 'Admin\TrainingReportController@getTrainingDataAjax', 'as' => 'training-data-yearwise']);

	Route::get('attendees-hog-users-list', ['uses' => 'Admin\TrainingReportController@trainingAttendedHogUserList', 'as' => 'attendees-hog-users-list']);
	Route::post('attendees-hog-users-listajax', ['uses' => 'Admin\TrainingReportController@trainingAttendedHogUserListAjax', 'as' => 'attendees-hog-users-listajax']);

	Route::get('trainingh-date-search', ['uses' => 'Admin\TrainingReportController@trainingDateListSearch', 'as' => 'trainingh-date-search']);
	Route::get('training-date-listajax/{track}/{from_date}/{to_date}', ['uses' => 'Admin\TrainingReportController@trainingDateListAjax', 'as' => 'training-date-listajax']);



	// Bill & Sanction
	Route::get('bill-sanction-record', ['uses' => 'Admin\BillSanctionController@index', 'as' => 'bill-sanction-record']);
	Route::post('bill-sanction-record-data', ['uses' => 'Admin\BillSanctionController@getData', 'as' => 'bill-sanction-record-data']);
	// Route::get('upload-bill-sanction/{id}', ['uses' => 'Admin\BillSanctionController@uploadBillSanction', 'as' => 'upload-bill-sanction']);
	Route::post('upload-bill-sanction-data', ['uses' => 'Admin\BillSanctionController@uploadBillSanctionData', 'as' => 'upload-bill-sanction-data']);
	Route::get('bill-view/{billDoc}', ['uses' => 'Admin\BillSanctionController@viewBillDocument', 'as' => 'bill-view']);
	Route::get('sanction-view/{sanctionDoc}', ['uses' => 'Admin\BillSanctionController@viewSanctionDocument', 'as' => 'sanction-view']);
	Route::get('upload-bill-sanction/{id}/{SectionId}', ['uses' => 'Admin\BillSanctionController@uploadBillSanction', 'as' => 'upload-bill-sanction']);

	Route::get('bill-sanction-rpt', ['uses' => 'Admin\BillSanctionController@rptIndex', 'as' => 'bill-sanction-rpt']);
	Route::post('bill-sanction-rpt-data', ['uses' => 'Admin\BillSanctionController@getRPTData', 'as' => 'bill-sanction-rpt-data']);
	Route::get('trainingTrackList', ['uses' => 'Admin\BillSanctionController@trainingTrackList', 'as' => 'trainingTrackList']);

	Route::get('summary-of-participation', ['uses' => 'Admin\SummaryParticipationController@summaryindex', 'as' => 'summary-of-participation']);
	Route::get('ParticipationtrainingTrackList', ['uses' => 'Admin\SummaryParticipationController@participationtrainingTrackList', 'as' => 'ParticipationtrainingTrackList']);
	Route::post('summary-total-participation', ['uses' => 'Admin\SummaryParticipationController@getparticipationData', 'as' => 'summary-total-participation']);
	Route::post('get-total-list', ['uses' => 'Admin\SummaryParticipationController@getParticipants', 'as' => 'get-total-list']);

	// ---------PDF-----------------------// 
	Route::resource('agendaPDF', 'Admin\PdfController');

	// ---------Documents-----------------------// 
	Route::resource('documents', 'Admin\DocumentController');
	Route::get('get-documents-data', ['uses' => 'Admin\DocumentController@getData', 'as' => 'documents.get_data']);

	// ---------Agenda-----------------------// 
	Route::resource('agenda', 'Admin\AgendaController');
	Route::get('get-agenda-data', ['uses' => 'Admin\AgendaController@getData', 'as' => 'agenda.get_data']);
	Route::get('agenda/speaker-ajax/{id}', ['uses' => 'Admin\AgendaController@speakerFilter', 'as' => 'agenda.speaker-ajax']);
	Route::get('agenda/removefile/{id}', ['uses' => 'Admin\AgendaController@removefile', 'as' => 'agenda.removefile']);
	Route::get('agenda/removeCourse/{id}', ['uses' => 'Admin\AgendaController@removeCourse', 'as' => 'agenda.removeCourse']);
	Route::get('agenda/removeagenda/{id}', ['uses' => 'Admin\AgendaController@removeagenda', 'as' => 'agenda.removeagenda']);

	//===== Tests Routes =====//
	Route::resource('tests', 'Admin\TestsController');
	Route::get('get-tests-data', ['uses' => 'Admin\TestsController@getData', 'as' => 'tests.get_data']);
	Route::post('tests_mass_destroy', ['uses' => 'Admin\TestsController@massDestroy', 'as' => 'tests.mass_destroy']);
	Route::post('tests_restore/{id}', ['uses' => 'Admin\TestsController@restore', 'as' => 'tests.restore']);
	Route::delete('tests_perma_del/{id}', ['uses' => 'Admin\TestsController@perma_del', 'as' => 'tests.perma_del']);

	//===== Lessons Routes =====//
	Route::resource('lessons', 'Admin\LessonsController');
	Route::get('modechange/{id}', ['uses' => 'Admin\LessonsController@modeChange', 'as' => 'lessons.modechange']);
	Route::get('get-lessons-data', ['uses' => 'Admin\LessonsController@getData', 'as' => 'lessons.get_data']);
	Route::post('lessons_mass_destroy', ['uses' => 'Admin\LessonsController@massDestroy', 'as' => 'lessons.mass_destroy']);
	Route::post('lessons_restore/{id}', ['uses' => 'Admin\LessonsController@restore', 'as' => 'lessons.restore']);
	Route::delete('lessons_perma_del/{id}', ['uses' => 'Admin\LessonsController@perma_del', 'as' => 'lessons.perma_del']);
	Route::post('lesson_bulk_actions', ['uses' => 'Admin\LessonsController@bulkActions', 'as' => 'lessons.bulk_actions']);
	Route::post('upload_video_chunk', ['uses' => 'Admin\ChunkVideoUploadController@uploadVideoChunk']);

	//===== Questions Routes =====//
	Route::resource('questions', 'Admin\QuestionsController');
	Route::get('get-questions-data', ['uses' => 'Admin\QuestionsController@getData', 'as' => 'questions.get_data']);
	Route::post('questions_mass_destroy', ['uses' => 'Admin\QuestionsController@massDestroy', 'as' => 'questions.mass_destroy']);
	Route::post('questions_restore/{id}', ['uses' => 'Admin\QuestionsController@restore', 'as' => 'questions.restore']);
	Route::delete('questions_perma_del/{id}', ['uses' => 'Admin\QuestionsController@perma_del', 'as' => 'questions.perma_del']);

	//===== Questions Bulk Upload Routes =====//
	Route::get('bulk-upload', ['uses' => 'Admin\QuestionsController@bulkUpload', 'as' => 'questions.bulk-upload']);
	Route::post('bulk-upload-file', ['uses' => 'Admin\QuestionsController@bulkUploadFile', 'as' => 'questions.bulk-upload-file']);

	//===== Course Allotment Routes =====//
	Route::resource('course_allotment', 'Admin\CourseAllotmentController');
	Route::get('get-course-allotment', ['uses' => 'Admin\CourseAllotmentController@getCourseAllotment', 'as' => 'course_allotment.get_course_allotment']);
	Route::get('course_allotment/track-ajax/{id}', ['uses' => 'Admin\CourseAllotmentController@trackFilter', 'as' => 'courses.track-ajax']);
	Route::get('course_allotment/category-ajax/{id}', ['uses' => 'Admin\CourseAllotmentController@categoryFilter', 'as' => 'courses.category-ajax']);
	Route::get('course_allotment/subcat-ajax/{id}', ['uses' => 'Admin\CourseAllotmentController@subcatFilter']);
	Route::get('course_allotment/course-ajax/{departmentID}/{trackID}/{categoryID}/{subcatID}/{levelID}', ['uses' => 'Admin\CourseAllotmentController@courseFilter']);
	Route::get('course_allotment/dept-users-ajax/{id}', ['uses' => 'Admin\CourseAllotmentController@deptusersFilter', 'as' => 'dept-users.subcat-ajax']);
	Route::post('course_allotment/store', 'Admin\CourseAllotmentController@store')->name('courseallotment.store');
	Route::get('course_allotment/dept-designation-ajax/{id}', ['uses' => 'Admin\CourseAllotmentController@deptdesignationFilter', 'as' => 'courses.deptdesignation-ajax']);
	//----------------TDP Coordinator----------------------//
	// TRACK ADMIN Routes
	Route::any('stateadmin', ['uses' => 'Admin\NewAdminController@index', 'as' => 'stateadmin.index']);
	Route::post('getAdminData', ['uses' => 'Admin\NewAdminController@getAdminData'])->name('stateadmin.getAdminData');
	Route::post('stateadmin/update', ['uses' => 'Admin\NewAdminController@update', 'as' => 'stateadmin.update']);
	Route::put('stateadmin/deactivate', ['uses' => 'Admin\NewAdminController@deactivate', 'as' => 'stateadmin.deactivate']);

	// dii reports
	Route::get('dii-project-details', ['uses' => 'Admin\InternshipStatusController@diiprojectreport', 'as' => 'dii-project-details']);
	Route::get('dii-project-report', ['uses' => 'Admin\InternshipStatusController@projectreport', 'as' => 'dii-project-report']);
	Route::post('project-report-data', ['uses' => 'Admin\InternshipStatusController@projectreportdata', 'as' => 'project-report-data']);
	Route::get('viewprojectreport', ['uses' => 'Admin\InternshipStatusController@viewprojectreport', 'as' => 'viewprojectreport']);

	//======================== Reset Lesson Attempts Admin
	Route::get('resetAttempts', ['uses' => 'ResetController@resetAttemptsView', 'as' => 'resetAttemptsView']);
	Route::post('resetLessonAttempts', ['uses' => 'ResetController@resetAttemptsController', 'as' => 'resetAttemptsController']);
	Route::post('resetLessonAttemptsUser', ['uses' => 'ResetController@resetLessonAttemptsUser', 'as' => 'resetLessonAttemptsUser']);
	Route::post('getResetUsers', ['uses' => 'ResetController@getResetUsers', 'as' => 'getResetUsers']);
	Route::post('getCourses', ['uses' => 'ResetController@getCourses', 'as' => 'getCourses']);
	Route::post('getLessons', ['uses' => 'ResetController@getLessons', 'as' => 'getLessons']);
	Route::post('getLessonsByUsers', ['uses' => 'ResetController@getLessonsByUsers', 'as' => 'getLessonsByUsers']);
	Route::post('getCoursesByUsers', ['uses' => 'ResetController@getCoursesByUsers', 'as' => 'getCoursesByUsers']);
	//=========================Reset Routes End ========================================//



	//////////////////////// Route End created by Sudhir Singh //////////////////////////////////

	//------------Departments-----//
	Route::resource('departments', 'Admin\DepartmentsController');
	Route::get('get-departments-data', ['uses' => 'Admin\DepartmentsController@getData', 'as' => 'departments.get_data']);
	Route::get('departments/unpublish/{id}', ['uses' => 'Admin\DepartmentsController@unpublish', 'as' => 'departments.unpublish']);
	Route::get('departments/publish/{id}', ['uses' => 'Admin\DepartmentsController@publish', 'as' => 'departments.publish']);

	//===== Categories Routes =====//
	Route::resource('categories', 'Admin\CategoriesController');

	Route::get('bulk-create', ['uses' => 'Admin\CategoriesController@massCreate', 'as' => 'categories.bulk_create']);
	Route::post('bulk-store', ['uses' => 'Admin\CategoriesController@massStore', 'as' => 'categories.bulk_store']);
	Route::post('mass-actions', ['uses' => 'Admin\CategoriesController@massActions', 'as' => 'categories.mass-actions']);

	Route::get('get-categories-data', ['uses' => 'Admin\CategoriesController@getData', 'as' => 'categories.get_data']);
	Route::post('categories_mass_destroy', ['uses' => 'Admin\CategoriesController@massDestroy', 'as' => 'categories.mass_destroy']);
	Route::post('categories_restore/{id}', ['uses' => 'Admin\CategoriesController@restore', 'as' => 'categories.restore']);
	Route::delete('categories_perma_del/{id}', ['uses' => 'Admin\CategoriesController@perma_del', 'as' => 'categories.perma_del']);


	Route::get('categories/unpublish/{id}', ['uses' => 'Admin\CategoriesController@unpublish', 'as' => 'categories.unpublish']);
	Route::get('categories/publish/{id}', ['uses' => 'Admin\CategoriesController@publish', 'as' => 'categories.publish']);

	Route::get('categories/office-ajax/{id}', ['uses' => 'Admin\CategoriesController@officeFilter', 'as' => 'categories.office-ajax']);
	//Route::get('categories/track-ajax/{id}', ['uses' => 'Admin\CategoriesController@trackFilter', 'as' => 'categories.track-ajax']);

	//------------SubCategories-----// 

	Route::resource('subcategories', 'Admin\SubCategoriesController')->except(['index']);
	Route::get('get-subcategories-data', ['uses' => 'Admin\SubCategoriesController@getData', 'as' => 'subcategories.get_data']);
	Route::get('subcategories/index/{id}', ['uses' => 'Admin\SubCategoriesController@index', 'as' => 'subcategories.index']);
	//Route::get('subcategories/create1/{id}', ['uses' => 'Admin\SubCategoriesController@create1', 'as' => 'subcategories.create1']);
	Route::get('subcategories/unpublish/{id}', ['uses' => 'Admin\SubCategoriesController@unpublish', 'as' => 'subcategories.unpublish']);
	Route::get('subcategories/publish/{id}', ['uses' => 'Admin\SubCategoriesController@publish', 'as' => 'subcategories.publish']);

	//==============================Any User Login=======================================//
	Route::get('loginUserAny', ['uses' => 'LoginAnyUserController@loginAnyUser', 'as' => 'loginAnyUser']);
	Route::post('loginAs', ['uses' => 'LoginAnyUserController@loginAsUser', 'as' => 'loginAs']);

	/// ======================   Master for Feedback ===============//
	Route::resource('masterFeedback', 'Admin\MasterFeedbackController');
	Route::get('get-masterFeedback-data', ['uses' => 'Admin\MasterFeedbackController@getData', 'as' => 'masterFeedback.get_data']);
	Route::get('masterFeedback/unpublish/{id}', ['uses' => 'Admin\MasterFeedbackController@unpublish', 'as' => 'masterFeedback.unpublish']);
	Route::get('masterFeedback/publish/{id}', ['uses' => 'Admin\MasterFeedbackController@publish', 'as' => 'masterFeedback.publish']);
	Route::get('masterFeedback/get-feedback-sub-type/{feedBackType}', ['uses' => 'Admin\MasterFeedbackController@getSubType', 'as' => 'masterFeedback.subtype']);

	/// ======================   Master for Feedback Type ===============//
	Route::resource('masterFeedbackTypes', 'Admin\MasterFeedbackTypesController');
	Route::get('get-masterFeedbackTypes-data', ['uses' => 'Admin\MasterFeedbackTypesController@getData', 'as' => 'masterFeedbackTypes.get_data']);
	Route::get('masterFeedbackTypes/unpublish/{id}', ['uses' => 'Admin\MasterFeedbackTypesController@unpublish', 'as' => 'masterFeedbackTypes.unpublish']);
	Route::get('masterFeedbackTypes/publish/{id}', ['uses' => 'Admin\MasterFeedbackTypesController@publish', 'as' => 'masterFeedbackTypes.publish']);

	/// ======================   Master for Feedback Sub Type ===============//
	Route::resource('masterFeedbackSubTypes', 'Admin\MasterFeedbackSubTypesController');
	Route::get('get-masterFeedbackSubTypes-data', ['uses' => 'Admin\MasterFeedbackSubTypesController@getData', 'as' => 'masterFeedbackSubTypes.get_data']);
	Route::get('masterFeedbackSubTypes/unpublish/{id}', ['uses' => 'Admin\MasterFeedbackSubTypesController@unpublish', 'as' => 'masterFeedbackSubTypes.unpublish']);
	Route::get('masterFeedbackSubTypes/publish/{id}', ['uses' => 'Admin\MasterFeedbackSubTypesController@publish', 'as' => 'masterFeedbackSubTypes.publish']);

	// ============= Submission Feedback report =================//
	Route::get('feedback/report',[MasterFeedbackController::class,'feedbackReport'])->name('training.feedback.report');
	Route::get('get-category-by-track/{track}',[MasterFeedbackController::class,'getCategoryByTrack'])->name('get.category.by.track');
	Route::get('get-traning-by-year-category/{financialyear}/{category}',[MasterFeedbackController::class,'getTraningByCategoryYear'])->name('get.tranining.by.category.year');
	Route::get('get-candidate-by-training/{training}/',[MasterFeedbackController::class,'getCandidateBytraining'])->name('get.candidate.by.training');


	/// ======================   Master for Mode of Training ===============//
	Route::resource('masterMode_of_training', 'Admin\MasterMode_of_trainingController');
	Route::get('get-masterMode_of_training-data', ['uses' => 'Admin\MasterMode_of_trainingController@getData', 'as' => 'masterMode_of_training.get_data']);
	Route::get('masterMode_of_training/unpublish/{id}', ['uses' => 'Admin\MasterMode_of_trainingController@unpublish', 'as' => 'masterMode_of_training.unpublish']);
	Route::get('masterMode_of_training/publish/{id}', ['uses' => 'Admin\MasterMode_of_trainingController@publish', 'as' => 'masterMode_of_training.publish']);

	/// ======================   Master for Training Withdraw Reason ===============//
	Route::resource('masterTrainingWithdrawReason', 'Admin\MasterTrainingWithdrawReasonController');
	Route::get('get-masterTrainingWithdrawReason-data', ['uses' => 'Admin\MasterTrainingWithdrawReasonController@getData', 'as' => 'masterTrainingWithdrawReason.get_data']);
	Route::get('masterTrainingWithdrawReason/unpublish/{id}', ['uses' => 'Admin\MasterTrainingWithdrawReasonController@unpublish', 'as' => 'masterTrainingWithdrawReason.unpublish']);
	Route::get('masterTrainingWithdrawReason/publish/{id}', ['uses' => 'Admin\MasterTrainingWithdrawReasonController@publish', 'as' => 'masterTrainingWithdrawReason.publish']);

	/// ======================   Master for Training Withdraw Mode ===============//
	Route::resource('masterTrainingWithdrawMode', 'Admin\MasterTrainingWithdrawModeController');
	Route::get('get-masterTrainingWithdrawMode-data', ['uses' => 'Admin\MasterTrainingWithdrawModeController@getData', 'as' => 'masterTrainingWithdrawMode.get_data']);
	Route::get('masterTrainingWithdrawMode/unpublish/{id}', ['uses' => 'Admin\MasterTrainingWithdrawModeController@unpublish', 'as' => 'masterTrainingWithdrawMode.unpublish']);
	Route::get('masterTrainingWithdrawMode/publish/{id}', ['uses' => 'Admin\MasterTrainingWithdrawModeController@publish', 'as' => 'masterTrainingWithdrawMode.publish']);

	/// ======================   Master for Training Withdraw Type ===============//
	Route::resource('masterTrainingWithdrawType', 'Admin\MasterTrainingWithdrawTypeController');
	Route::get('get-masterTrainingWithdrawType-data', ['uses' => 'Admin\MasterTrainingWithdrawTypeController@getData', 'as' => 'masterTrainingWithdrawType.get_data']);
	Route::get('masterTrainingWithdrawType/unpublish/{id}', ['uses' => 'Admin\MasterTrainingWithdrawTypeController@unpublish', 'as' => 'masterTrainingWithdrawType.unpublish']);
	Route::get('masterTrainingWithdrawType/publish/{id}', ['uses' => 'Admin\MasterTrainingWithdrawTypeController@publish', 'as' => 'masterTrainingWithdrawType.publish']);

	//------------------------  Master for Enroll Mandantory Course  Expire date ------------------

	Route::resource('mandatoryCourseExpireDate', 'Admin\MandatoryCoursesExpireDateController');
	Route::get('mandatoryCourseExpireDate/get-data', [MandatoryCoursesExpireDateController::class, 'getData'])->name('mandatory-course-expire-Date.get_data');
	Route::get('mandatoryCourseExpireDate/unpublish/{id}', [MandatoryCoursesExpireDateController::class, 'unpublish'])->name('mandatoryCourseExpireDate.unpublish');
	Route::get('mandatoryCourseExpireDate/publish/{id}', [MandatoryCoursesExpireDateController::class, 'publish'])->name('mandatoryCourseExpireDate.publish');


	//------------------------  Master for fileUploadMaxSize ------------------
	Route::resource('fileUploadMaxSize', 'Admin\FileUploadMaxSizeController');
	Route::get('fileUploadMaxSize/get-data', [FileUploadMaxSizeController::class, 'getData'])->name('fileUploadMaxSize.get_data');
	Route::get('fileUploadMaxSize/unpublish/{id}', [FileUploadMaxSizeController::class, 'unpublish'])->name('fileUploadMaxSize.unpublish');
	Route::get('fileUploadMaxSize/publish/{id}', [FileUploadMaxSizeController::class, 'publish'])->name('fileUploadMaxSize.publish');

	//------------------------  Master for Marquee ------------------
	Route::resource('marquee', 'Admin\MarqueeController');
	Route::get('marquee/get-data', [MarqueeController::class, 'getData'])->name('marquee.get_data');
	Route::get('marquee/unpublish/{id}', [MarqueeController::class, 'unpublish'])->name('marquee.unpublish');
	Route::get('marquee/publish/{id}', [MarqueeController::class, 'publish'])->name('marquee.publish');

	//------------------------  Master for mandatorycoursesfresh ------------------
	Route::resource('mandatorycoursesfresh', 'Admin\MandatoryCoursesFreshController');
	Route::get('get_mandatory_courses_fresh', [MandatoryCoursesFreshController::class, 'getData'])->name('mandatorycoursesfresh.get_data');


	//------------------------  Master for mandatorycoursesfresh ------------------
	Route::resource('mandatorycourserequirement', 'Admin\MandatoryCoursesRequirementController');
	Route::get('get_mandatory_course_requirement', [MandatoryCoursesRequirementController::class, 'getData'])->name('mandatorycourserequirement.get_data');


	/****   Work Order  */
	Route::resource('workorder', 'Admin\WorkOrderController')->except(['create', 'edit']);
	Route::get('get-institute-workorder/{financialyear}', [WorkOrderController::class, 'getInstituteList'])->name('workorder.get_institute_data');
	Route::get('workorder/generate/{institute}', [WorkOrderController::class, 'createWorkOrder'])->name('workorder.generate');
	Route::get('workorder/generate/{training}', [OfficeOrderController::class, 'createWorkOrder'])->name('workorder.generate.training');
	Route::post('workorder/save-workorder/{workorder}', [WorkOrderController::class, 'storeWorkOrder'])->name('workorder.saveworkorder');
	Route::post('workorder/save/draft/', [WorkOrderController::class, 'saveWorkOrder'])->name('workorder.submit.draft');
	Route::post('workorder/load-draft/{workOrder}', [WorkOrderController::class, 'loadWorkOrderDraft'])->name('workorder.loaddraft');
	Route::post('workorder/savefinal/', [WorkOrderController::class, 'SaveAsFinalWorkOrder'])->name('workorder.savefinal');
	Route::get('workorderdocumentview/{document}', [WorkOrderController::class, 'getDocumentWorkorder'])->name('workorderdocument.document');
	Route::post('workorder/upload_workorder_file', [WorkOrderController::class, 'uploadWorkorder'])->name('workorder.upload_workorder_file');
	Route::get('workorder/get/mail/details/{workorder}', [WorkOrderController::class, 'getWorkOrderDeatils'])->name('workorder.mail.getdetails');
	Route::post('workorder/sendmail', [WorkOrderController::class, 'workOrderMailSend'])->name('workorder.mail.send');


	////	  //revise
		Route::get('workorder/generate/revise/{workorder}', [WorkOrderController::class, 'createWorkOrderRevise'])->name('workorder.revise.generate');
	Route::post('workorder/save-revise-workorder/{workorder}', [WorkOrderController::class, 'storeReviseWorkOrder'])->name('workorder.save.revise.workorder');
	Route::post('workorder/revise/save/draft/', [WorkOrderController::class, 'saveWorkOrderRevise'])->name('workorder.submit.revise.draft');
	Route::post('workorder/revise/load-draft/{workOrderRevise}', [WorkOrderController::class, 'loadWorkOrderReviseDraft'])->name('workorder.revise.loaddraft');
	Route::post('workorder/revise/savefinal/', [WorkOrderController::class, 'SaveAsFinalWorkOrderRevise'])->name('workorder.revise.savefinal');
	Route::post('workorder/upload/revise/file', [WorkOrderController::class, 'uploadRevise'])->name('workorder.upload_revise_file');
	Route::get('workorder/revise/document/view/{document}', [WorkOrderController::class, 'getDocumentRevise'])->name('revise.document');
	Route::get('workorder/revise/get/mail/details/{workorder}',[WorkOrderController::class,'getReviseMailDeatils'])->name('workorder.revise.mail.getdetails');
	Route::post('workorder/revise/sendmail',[WorkOrderController::class,'reviseMailSend'])->name('workorder.revise.mail.send');

	// Route::resource('features', 'Admin\FeatureController');
	// Route::put('/{feature}', [FeatureController::class, 'update'])->name('features.update');


});

Route::group(['middleware' => GateAllows::class . ':user-is-track-admin'], function () {

	Route::get('attendees-state-users-list', ['uses' => 'Admin\TrainingReportController@trainingAttendedStateUserList', 'as' => 'attendees-state-users-list']);
	Route::post('attendees-state-users-listajax', ['uses' => 'Admin\TrainingReportController@trainingAttendedStateUserListAjax', 'as' => 'attendees-state-users-listajax']);

	Route::get('nomination-attendees-state-users-list', ['uses' => 'Admin\TrainingReportController@nominationtrainingAttendedStateUserList', 'as' => 'nomination-attendees-state-users-list']);
	Route::post('nomination-attendees-state-users-listajax', ['uses' => 'Admin\TrainingReportController@nominationtrainingAttendedStateUserListAjax', 'as' => 'nomination-attendees-state-users-listajax']);

	// --- attendace --//
	Route::get('attendanceverify', ['uses' => 'Admin\TrainingController@attendanceverify', 'as' => 'trainings.attendanceverify']);
	Route::post('attendance-upload', [TrainingController::class, 'attendanceUpload'])->name('trainings.attendance.upload');
	Route::get('attendance-document/{attendanceDoc}', [TrainingController::class, 'getDoc'])->name('trainings.attendance.document');
	Route::get('get-document/{training}', [TrainingController::class, 'getDocmentDetails'])->name('trainings.attendance.getDocumentDetails');
	// --- attendace --//
	Route::get('show-dir-file/{dirname}/{filename}', [OfficeorderController::class, 'getDocByFolder'])->name('show.dir.file');


	// Courses Status Search
	Route::get('courses-status', ['uses' => 'Admin\coursesStatusReportController@courseStatusSearch', 'as' => 'courses-status']);
	Route::get('get-training/{year}', ['uses' => 'Admin\coursesStatusReportController@getTraining', 'as' => 'get-training']);
	Route::get('courses-status-ajax/{crtid}/{year_id}', ['uses' => 'Admin\coursesStatusReportController@courseStatusListAjax', 'as' => 'courses-status-ajax']);

	Route::get('e-learning-statistics', ['uses' => 'Admin\StateELearningReportController@ElearningStatistics', 'as' => 'e-learning-statistics']);
	Route::post('e-learning-statistics-listajax', ['uses' => 'Admin\StateELearningReportController@ElearningStatisticsAjax', 'as' => 'e-learning-statistics-listajax']);

	//===============================Office Order Routes=====================================//
	Route::resource('officeorder', 'Admin\OfficeorderController')->except(['create', 'edit']);
	Route::get('officeorder/generate/{training}', [OfficeorderController::class, 'create'])->name('officeorder.generate');
	Route::get('officeorder/generate-corrigendum/{training}', [OfficeorderController::class, 'createCorrigendum'])->name('officeorder.generate_corrigendum');
	Route::post('officeorder/save-corrigendum/{corrigendum}', [OfficeorderController::class, 'corrigendumStore'])->name('officeorder.savecorrigendum');
	Route::post('officeorder/save-officeorder/{officeorder}', [OfficeorderController::class, 'officeOrderStore'])->name('officeorder.saveofficeorder');
	Route::post('officeorder/new-generate', [OfficeorderController::class, 'NewGenerateOfficeOrder'])->name('officeorder.newgenerate');
	Route::post('officeorder/savedraft', [OfficeorderController::class, 'SaveAsDraft'])->name('officeorder.savedraft');
	Route::post('officeorder/save-corrigendum-draft/{corrigendum}', [OfficeorderController::class, 'SaveAsCorrigendumDraft'])->name('officeorder.savecorrigendumdraft');
	Route::post('officeorder/savefinal', [OfficeorderController::class, 'SaveAsFinal'])->name('officeorder.savefinal');
	Route::post('officeorder/savefinal-corrigendum', [OfficeorderController::class, 'SaveAsFinalCorrigendum'])->name('officeorder.savefinalcorrigendum');
	Route::post('officeorder/load-draft/{officeOrder}', [OfficeorderController::class, 'loadDraft'])->name('officeorder.loaddraft');
	Route::post('officeorder/load-corrigendum-draft/{corrigendum}', [OfficeorderController::class, 'loadCorrigendumDraft'])->name('officeorder.loadcorrigendumdraft');
	Route::get('get-training-officeorder/{financialyear}/{track}', ['uses' => 'Admin\OfficeorderController@getTrainingList', 'as' => 'officeorder.get_training_data']);
	Route::get('get-officeorder-data', ['uses' => 'Admin\OfficeorderController@getData', 'as' => 'officeorder.get_data']);
	Route::get('officeorderdocumentview/{document}', [OfficeorderController::class, 'getDocument'])->name('officeorderdocument.document');
	Route::get('corrigendumdocumentview/{corrigendumDoc}', [OfficeorderController::class, 'getCorrigendumDocument'])->name('corrigendumdocument.document');
	Route::post('officeorder/upload_officeorder_file', ['uses' => 'Admin\OfficeorderController@uploadOfficeorder', 'as' => 'officeorder.upload_officeorder_file']);
	Route::post('officeorder/upload_corrigendum_file', ['uses' => 'Admin\OfficeorderController@uploadCorrigendum', 'as' => 'officeorder.upload_corrigendum_file']);

	Route::get('officeorder/withdrwal-user/{training}', [OfficeorderController::class, 'getWithdrawnUser'])->name('officeorder.getWithdrawnUser');
	Route::post('officeorder/withdrawal-user-save/', [OfficeorderController::class, 'withdrawnUserSave'])->name('officeorder.saveWithdrawnUser');

	Route::get('officeorder/signing-ajax/{id}', ['uses' => 'Admin\OfficeorderController@signFilter', 'as' => 'officeorder.office-ajax']);
	Route::get('officeorder/empcode-ajax/{id}', ['uses' => 'Admin\OfficeorderController@empcodeFilter']);
	Route::get('officeorder/showRemove-ajax/{id}', ['uses' => 'Admin\OfficeorderController@showRemoveFilter', 'as' => 'officeorder.showRemove-ajax']);
	Route::get('officeorder/removeNomination-ajax/{id}', ['uses' => 'Admin\OfficeorderController@removeNominationFilter', 'as' => 'officeorder.removeNomination-ajax']);
	Route::get('officeorder/trainingid_ajax/{id}', ['uses' => 'Admin\OfficeorderController@trainingFilter', 'as' => 'officeorder.trainingid_ajax']);
	Route::get('officeorder/corrigendum_candidate_ajax/{training}', ['uses' => 'Admin\OfficeorderController@corrigendumCandidateFilter', 'as' => 'officeorder.corrigendum_candidate_ajax']);
	Route::get('officeorder/training_office_order_ajax/{id}', ['uses' => 'Admin\OfficeorderController@training_office_order_ajax', 'as' => 'officeorder.training_office_order_ajax']);
	Route::post('officeorder/update_ajax', ['uses' => 'Admin\OfficeorderController@update_ajax', 'as' => 'officeorder.update_ajax']);
	Route::post('officeorder/update_ajax_add', ['uses' => 'Admin\OfficeorderController@update_ajax_add', 'as' => 'officeorder.update_ajax_add']);
	Route::get('officeorder/partialadd_ajax/{id}', ['uses' => 'Admin\OfficeorderController@partialadd_ajax', 'as' => 'officeorder.partialadd_ajax']);
	Route::get('officeorder/partialsave/{deptid}/{trainingid}/{fileno}/{id}', ['uses' => 'Admin\OfficeorderController@partialsave', 'as' => 'officeorder.partialsave']);
	Route::get('officeorder/publish', ['uses' => 'Admin\OfficeorderController@publish', 'as' => 'officeorder.publish']);
	Route::get('officeorder/show/{id}', ['uses' => 'Admin\OfficeorderController@showorder', 'as' => 'officeorder.showorder']);
	// Route::get('officeorder/mail/{officeOrder}',['uses'=>'Admin\OfficeorderController@getOfficeorderDetails', 'as' =>'officeorder.mail.get-officeorder']);
	// Route::get('officeorder/sendmail/',['uses'=>'Admin\OfficeorderController@sendMail', 'as' =>'officeorder.mail.sendmail']);

	///    office  order mail
	Route::get('officeorder/mail/{officeOrder}', ['uses' => 'Admin\OfficeorderController@getOfficeorderDetails', 'as' => 'officeorder.mail.get-officeorder']);
	Route::get('officeorder/mail/get', ['uses' => 'Admin\OfficeorderController@sendMail', 'as' => 'officeorder.mail.sendmail']);
	Route::post('officeorder/sendmail', ['uses' => 'Admin\OfficeorderController@sendOfficeOrderMail', 'as' => 'officeorder.mail.send']);

	/// Corrigenndum mail
	Route::get('officeorder/mail-corrigendum/{corrigendum}', ['uses' => 'Admin\OfficeorderController@getCorrigendumDetails', 'as' => 'officeorder.mail.get-corrigendum']);
	Route::get('officeorder/mail-corrigendum/get-corrigendum-mail-data', ['uses' => 'Admin\OfficeorderController@getCorrigendumMailData', 'as' => 'officeorder.mail.sendCorrigendumMail']);
	Route::post('officeorder/sendmail/corrigendum', ['uses' => 'Admin\OfficeorderController@sendCorrigendumMail', 'as' => 'officeorder.mail.sendMailCorrigendum']);
	// Route::get('officeoreder/get-doc/{file_name}',[OfficeorderController::class,'getDoc'])->name('officeorder.get.doc');
	Route::get('officeoreder/get-doc/{year}/{file_name}', [OfficeorderController::class, 'getDoc'])->name('officeorder.get.doc');

	Route::get('officeorder/delete-merge-doc/{docname}', [OfficeorderController::class, 'deleteMergeDoc'])->name('officeorder.delete.mergedoc');

	Route::get('officeorder/delete-temp-file/{attendacefile}/{participantsfile}', [OfficeorderController::class, 'deleteTempFile'])->name('officeorder.delete.tempFile');

	///    office  order internal or external mail
	Route::get('officeorder/mail/officerorder/internalexternal/{training}', [OfficeorderController::class, 'getInternalExternalMailDetails'])->name('officeorder.mail.officeorder.internalexternal.get_details');
	Route::get('officeorder/mail/officerorder/internalexternal/get', ['uses' => 'Admin\OfficeorderController@sendMail', 'as' => 'officeorder.mail.officeorder.internalexternal.sendmail']);
	Route::post('officeorder/mail/officerorder/internalexternal/sendmail', ['uses' => 'Admin\OfficeorderController@sendOfficeOrderInternalExternalMail', 'as' => 'officeorder.mail.officeorder.internalexternal.send']);


	// --------------- Logistics ---------------------/
	Route::resource('logistics', 'Admin\LogisticsController');
	Route::get('logistics/get-data', [LogisticsController::class, 'getData'])->name('logistics.getdata');
	//Route::get('logistics/get-data', ['uses' => 'Admin\LogisticsController@getData', 'as'=>'logistics.getdata']);
	Route::get('logistics/unpublish/{id}', ['uses' => 'Admin\LogisticsController@unpublish', 'as' => 'logistics.unpublish']);
	Route::get('logistics/publish/{id}', ['uses' => 'Admin\LogisticsController@publish', 'as' => 'logistics.publish']);

	//------------------------  Master Budget Head for officer order ------------------

	Route::resource('budgethead', 'Admin\BudgetHeadController');
	Route::get('budgethead/get-data', [BudgetHeadController::class, 'getData'])->name('budgethead.get_data');
	Route::get('budgethead/unpublish/{id}', ['uses' => 'Admin\BudgetHeadController@unpublish', 'as' => 'budgethead.unpublish']);
	Route::get('budgethead/publish/{id}', ['uses' => 'Admin\BudgetHeadController@publish', 'as' => 'budgethead.publish']);


	//------------------------  Master  officer order  Mail id------------------

	Route::resource('masterofficeordermail', 'Admin\TrainingOfficeOrderMasterMailController');
	Route::get('masterofficeordermail/get-data', [TrainingOfficeOrderMasterMailController::class, 'getData'])->name('masterofficeordermail.get_data');
	Route::get('masterofficeordermail/unpublish/{id}', ['uses' => 'Admin\TrainingOfficeOrderMasterMailController@unpublish', 'as' => 'masterofficeordermail.unpublish']);
	Route::get('masterofficeordermail/publish/{id}', ['uses' => 'Admin\TrainingOfficeOrderMasterMailController@publish', 'as' => 'masterofficeordermail.publish']);

	//------------------------  Master  Training Group ------------------

	Route::resource('traininggroupphoto', 'Admin\TrainingGroupPhotoController');
	Route::get('training-group-photo/{training}', [TrainingGroupPhotoController::class, 'getTrainingPhoto'])->name('traininggroupphoto.get_photo');
	// Route::get('traininggroupphotoview/{groupphoto}', [TrainingGroupPhotoController::class, 'getDoc'])->name('traininggroupphoto.document');


	//------------------------  Master Training Copy for officer order ------------------

	Route::resource('trainingcopy', 'Admin\TrainingCopyController');
	Route::get('get-data', [TrainingCopyController::class, 'getData'])->name('trainingcopy.get_data');
	Route::get('get-training/{year}/{category}', ['uses' => 'Admin\TrainingCopyController@getTraining', 'as' => 'trainingcopy.get_training']);
	Route::get('trainingcopy/unpublish/{id}', ['uses' => 'Admin\TrainingCopyController@unpublish', 'as' => 'trainingcopy.unpublish']);
	Route::get('trainingcopy/publish/{id}', ['uses' => 'Admin\TrainingCopyController@publish', 'as' => 'trainingcopy.publish']);
	Route::get('get-venue/{cityid}/{stateid}', [TrainingCopyController::class, 'venueFilter'])->name('trainingcopy.venue');



	// ---------Faculty-----------------------// 
	Route::resource('faculty', 'Admin\FacultyController');
	Route::get('get-faculty-data', ['uses' => 'Admin\FacultyController@getData', 'as' => 'faculty.get_data']);
	Route::get('faculty/office-ajax/{id}', ['uses' => 'Admin\FacultyController@officeFilter', 'as' => 'faculty.office-ajax']);
	Route::get('faculty/selectinstitute/{id}', ['uses' => 'Admin\FacultyController@selectinstitute', 'as' => 'faculty.selectinstitute']);
	Route::get('faculty/unpublish/{id}', ['uses' => 'Admin\FacultyController@unpublish', 'as' => 'faculty.unpublish']);
	Route::get('faculty/publish/{id}', ['uses' => 'Admin\FacultyController@publish', 'as' => 'faculty.publish']);
	Route::get('newfaculty', ['uses' => 'Admin\FacultyController@newFaculty', 'as' => 'faculty.newFaculty']);
	Route::post('faculty/saveNICFaculty', ['uses' => 'Admin\FacultyController@saveNICFaculty', 'as' => 'faculty.saveNICFaculty']);
	Route::post('saveIndustry', ['uses' => 'Admin\FacultyController@saveIndustry', 'as' => 'faculty.saveIndustry']);
	Route::get('faculty/subcategory-ajax/{id}', ['uses' => 'Admin\FacultyController@subCategoryFilter', 'as' => 'faculty.subcategory-ajax']);
	Route::get('faculty/category-ajax/{id}', ['uses' => 'Admin\FacultyController@categoryFilter', 'as' => 'faculty.category-ajax']);
	Route::get('faculty/institute-ajax', ['uses' => 'Admin\FacultyController@industryFilter', 'as' => 'faculty.institute-ajax']);
	Route::get('resourceList/{id}', ['uses' => 'Admin\FacultyController@resourceList', 'as' => 'faculty.resourceList']);


	Route::resource('study_material', 'Admin\StudyMaterialController');
	Route::get('get-study_material-data', ['uses' => 'Admin\StudyMaterialController@getData', 'as' => 'study_material.get_data']);
	//Route::get('study_material/edit/{id}', ['uses' => 'Admin\StudyMaterialController@edit', 'as' => 'study_material.edit']);
	Route::post('study_material/update_ajax', ['uses' => 'Admin\StudyMaterialController@updateAjax', 'as' => 'study_material.update_ajax']);

	Route::get('study_material/unpublish/{id}', ['uses' => 'Admin\StudyMaterialController@unpublish', 'as' => 'study_material.unpublish']);
	Route::get('study_material/publish/{id}', ['uses' => 'Admin\StudyMaterialController@publish', 'as' => 'study_material.publish']);
	//Route::get('study_material/materialdocview/{materialDoc}', ['uses' => 'Admin\StudyMaterialController@getStudyMaterialDocument', 'as' =>'study_material.materialdocView']);
	Route::get('study_material/deleteDoc/{deleteDoc}', ['uses' => 'Admin\StudyMaterialController@deleteDoc', 'as' => 'study_material.deleteDoc']);
	Route::post('study_material/upload_study_material_file', ['uses' => 'Admin\StudyMaterialController@uploadStudyMaterial', 'as' => 'study_material.upload_study_material_file']);

	Route::get('study_material/upload_doc/{id}', ['uses' => 'Admin\StudyMaterialController@uploadStudyMaterialData', 'as' => 'study_material.upload_doc']);
	Route::get('study_material/upload_doc_view/{id}', ['uses' => 'Admin\StudyMaterialController@uploadStudyMaterialView', 'as' => 'study_material.upload_doc_view']);
	Route::get('get-study_material-doc/{study}', ['uses' => 'Admin\StudyMaterialController@getDataDocView', 'as' => 'study_material.get_data_doc']);
	Route::get('study_material/upload_doc_view/unpublish/{id}/{study_id}', ['uses' => 'Admin\StudyMaterialController@docUnPublish', 'as' => 'study_material.upload_doc_view.unpublish']);
	Route::get('study_material/upload_doc_view/publish/{id}/{study_id}', ['uses' => 'Admin\StudyMaterialController@docPublish', 'as' => 'study_material.upload_doc_view.publish']);
	Route::get('study_material/upload_doc_view/edit/{id}', ['uses' => 'Admin\StudyMaterialController@docEdit', 'as' => 'study_material.upload_doc_view.edit']);
	Route::get('study_material/upload_doc_view/destroy/{id}/{study_id}', ['uses' => 'Admin\StudyMaterialController@docDestroy', 'as' => 'study_material.upload_doc_view.destroy']);
	Route::post('study_material/upload_doc_view/update_study_material_file', ['uses' => 'Admin\StudyMaterialController@docUpdate', 'as' => 'study_material.upload_doc_view.update_study_material_file']);
	//===========End Study Material Route=======//

	// ---------Signing-----------------------//
	Route::resource('signing', 'Admin\SigningController');
	Route::get('get-signing-data', ['uses' => 'Admin\SigningController@getData', 'as' => 'signing.get_data']);
	Route::get('get/section-ajax/{id}', ['uses' => 'Admin\SigningController@departmentFilter', 'as' => 'signings.section-ajax']);
	Route::get('signing/section-ajax/{id}', ['uses' => 'Admin\SigningController@officeFilter']);
	Route::get('signing/publish/{id}', ['uses' => 'Admin\SigningController@publish', 'as' => 'signing.publish']);
	Route::get('signing/trash/{id}', ['uses' => 'Admin\SigningController@trash', 'as' => 'signing.trash']);
	Route::get('signing/unpublish/{id}', ['uses' => 'Admin\SigningController@unpublish', 'as' => 'signing.unpublish']);
	Route::get('signing/department-ajax/{id}', ['uses' => 'Admin\SigningController@departmentFilter', 'as' => 'signing.department-ajax']);
	Route::get('signing/office-ajax/{id}', ['uses' => 'Admin\SigningController@officeFilter', 'as' => 'signing.office-ajax']);
	Route::post('signing/restore', ['uses' => 'Admin\SigningController@restore', 'as' => 'signing.restore']);


	//------------institute-industry-----//
	Route::resource('institutes-industries', 'Admin\InstituteIndustryController');
	Route::get('get-institutes-industries-data', ['uses' => 'Admin\InstituteIndustryController@getData', 'as' => 'institutes-industries.get_data']);
	Route::get('institutes-industries/unpublish/{id}', ['uses' => 'Admin\InstituteIndustryController@unpublish', 'as' => 'institutes-industries.unpublish']);
	Route::get('institutes-industries/publish/{id}', ['uses' => 'Admin\InstituteIndustryController@publish', 'as' => 'institutes-industries.publish']);

	// ---------Venue-----------------------//
	Route::resource('venue', 'Admin\VenueController');
	Route::get('get-venue-data', ['uses' => 'Admin\VenueController@getData', 'as' => 'venue.get_data']);
	Route::get('get/department-ajax/{id}', ['uses' => 'Admin\VenueController@departmentFilter', 'as' => 'venues.department-ajax']);
	Route::get('venue/statecity-ajax/{id}', ['uses' => 'Admin\VenueController@statecityFilter', 'as' => 'venue.statecity-ajax']);
	Route::get('venue/office-ajax/{id}', ['uses' => 'Admin\VenueController@officeFilter', 'as' => 'venue.office-ajax']);
	Route::get('venue/unpublish/{id}', ['uses' => 'Admin\VenueController@unpublish', 'as' => 'venue.unpublish']);
	Route::get('venue/publish/{id}', ['uses' => 'Admin\VenueController@publish', 'as' => 'venue.publish']);
	Route::resource('nominations', 'Admin\NominationsController');
	Route::get('nominations/training-ajax/{id}', ['uses' => 'Admin\NominationsController@trainingFilter', 'as' => 'nominations.training-ajax']);

	// ---------officeorderdocument OLD NOT USED-----------------------//
	// Route::resource('officeorderdocument', 'Admin\OfficeOrderDocumentController')->except(['edit', 'create']);
	// Route::get('get-officeorderdocument-data', ['uses' => 'Admin\OfficeOrderDocumentController@getData', 'as' => 'officeorderdocument.get_data']);
	// Route::get('officeorderdocument/unpublish/{id}', ['uses' => 'Admin\OfficeOrderDocumentController@unpublish', 'as' => 'officeorderdocument.unpublish']);
	// Route::get('officeorderdocument/publish/{id}', ['uses' => 'Admin\OfficeOrderDocumentController@publish', 'as' => 'officeorderdocument.publish']);
	// Route::get('download1/{prisw}/{officeid}', ['uses' => 'Admin\OfficeorderController@corrdownload', 'as' => 'officeorder.download1']);
	// Route::get('download2/{prisw}/{officeid}', ['uses' => 'Admin\OfficeorderController@download2', 'as' => 'officeorder.download2']);
	// Route::post('officeorder/editor', ['uses' => 'Admin\OfficeorderController@download', 'as' => 'officeorder.editor']);
	// Route::get('download/{prisw}/{officeid}', ['uses' => 'Admin\OfficeorderController@download', 'as' => 'officeorder.download']);
	// Route::get('officeorder/office-ajax/{id}', ['uses' => 'Admin\OfficeorderController@officeFilter', 'as' => 'faculty.office-ajax']);
	// Route::get('download3/{prisw}/{officeid}', ['uses' => 'Admin\OfficeorderController@download3', 'as' => 'officeorder.download3']);

	// ---------Crt-----------------------//
	Route::resource('crt', 'Admin\CrtController');
	Route::get('get-crt-data', ['uses' => 'Admin\CrtController@getData', 'as' => 'crt.get_data']);
	Route::get('get/crt-ajax/{id}', ['uses' => 'Admin\CrtController@departmentFilter', 'as' => 'crts.section-ajax']);
	Route::get('crt/copytitle/{id}', ['uses' => 'Admin\CrtController@copyTitle', 'as' => 'crt.copytitle']);
	Route::get('crt/titlefilter/{id}', ['uses' => 'Admin\CrtController@titlefilter', 'as' => 'crt.titlefilter']);
	Route::get('crt/section-ajax/{id}', ['uses' => 'Admin\CrtController@officeFilter']);
	Route::get('crt/office-ajax/{id}', ['uses' => 'Admin\CrtController@officeFilter', 'as' => 'crt.office-ajax']);
	Route::get('crt/category-ajax/{id}', ['uses' => 'Admin\CrtController@categoryFilter', 'as' => 'crt.category-ajax']);
	Route::get('crt/sub-category-ajax/{id}', ['uses' => 'Admin\CrtController@subcategoryFilter', 'as' => 'crt.sub-category-ajax']);
	Route::get('crt/training-type-ajax/{id}', ['uses' => 'Admin\CrtController@trainingtypeFilter', 'as' => 'crt.training-type-ajax']);
	Route::get('crt/city-ajax/{id}', ['uses' => 'Admin\CrtController@cityFilter', 'as' => 'crt.city-ajax']);
	Route::get('crt/venue-ajax/{city}', ['uses' => 'Admin\CrtController@venuFilter']);
	Route::get('crt/training_for-ajax/{id}', ['uses' => 'Admin\CrtController@trainingForFilter', 'as' => 'crt.training_for-ajax']);
	Route::get('crt/faculty-ajax/{id}', ['uses' => 'Admin\CrtController@facultyFilter', 'as' => 'crt.faculty-ajax']);
	Route::get('crt/unpublish/{id}', ['uses' => 'Admin\CrtController@unpublish', 'as' => 'crt.unpublish']);
	Route::get('crt/publish/{id}', ['uses' => 'Admin\CrtController@publish', 'as' => 'crt.publish']);
	Route::get('crt/employeefilter/{id}', ['uses' => 'Admin\CrtController@employeefilter', 'as' => 'crt.employeefilter']);
	Route::get('crt/{crtid}/editemployeefilter/{id}', ['uses' => 'Admin\CrtController@editemployeefilter', 'as' => 'crt.editemployeefilter']);

	Route::get('crt/trainingfor/{trngf}', ['uses' => 'Admin\CrtController@trainingfor', 'as' => 'crt.trainingfor']);
	Route::get('crt/{crtid}/edittrainingfor/{id}', ['uses' => 'Admin\CrtController@edittrainingfor', 'as' => 'crt.edittrainingfor']);
	Route::get('crt/trainingsubmit/{sdate}/{edate}/{venueid}', ['uses' => 'Admin\CrtController@trainingsubmit', 'as' => 'crt.trainingsubmit']);

	Route::get('crt/resource-details/{crt_id}', ['uses' => 'Admin\CrtController@resourcePerson', 'as' => 'crt.resource-details']);
	Route::get('crt/designations-details/{crt_id}', ['uses' => 'Admin\CrtController@designationsDetails', 'as' => 'crt.designations-details']);
	Route::get('crt/roles-details/{crt_id}', ['uses' => 'Admin\CrtController@rolesDetails', 'as' => 'crt.roles-details']);
	Route::get('crt/nomination-limit/{crt_id}', ['uses' => 'Admin\CrtController@nominationLimit', 'as' => 'crt.nomination-limit']);
	Route::post('crt/crtfaculty', ['uses' => 'Admin\CrtController@submitcrtfaculty', 'as' => 'crt.crtfaculty']);
	Route::post('crt/check-short-title', ['uses' => 'Admin\CrtController@checkShortTrainingTitle', 'as' => 'crt.check-short-title']);



	/********** Agenda Training session *****************/
	Route::get('trainingsession/get-all-session/{crt}', [TrainingSessionController::class, 'getAllSessions'])->name('agenda.session.get_all_session');
	Route::get('get-session-type/', [TrainingSessionController::class, 'getSessionsType'])->name('agenda.session.get_session_type');
	Route::post('save-session/', [TrainingSessionController::class, 'storeSessions'])->name('agenda.session.saveSession');
	Route::get('get-time-sessiondate/{crt_id}/{date}', [TrainingSessionController::class, 'getLastTime'])->name('agenda.session.get_last_time');
	// Route::get('agenda/removesession/{id}', ['uses' => 'Admin\AgendaController@removeSession', 'as' => 'agenda.removesession']);
	Route::get('trainingsession/removesession/{id}', [TrainingSessionController::class, 'removeSession'])->name('training.session.removesession');
	Route::get('trainingsession/speaker/{crt}/{type}', [TrainingSessionController::class, 'getSpeaker'])->name('training.session.speaker');
	/********** Repeating Training Material for agenda *****************/
	Route::get('training/all-list-ajax/{training}', [TrainingSessionController::class, 'getTrainingList'])->name('agenda.repeating.getTrainingList'); ////////////
	Route::get('repeat/training/list-ajax/{Crt_idd}', [TrainingSessionController::class, 'getRepeatTrainingList'])->name('agenda.repeating.get_repeating_training'); ////////////
	Route::post('duplicate_trainingsession/dublicate_final_submit', [TrainingSessionController::class, 'duplicateTrainingSessionFinalSubmit'])->name('duplicate.training.session.finalsubmit');


	/********** Training Material for agenda *****************/
	Route::get('agenda/get-upload-material/{crt}', [TrainingSessionController::class, 'getUploadMaterials'])->name('agenda.session.get_upload_material');
	Route::post('agenda/upload-training-material-file/', [TrainingSessionController::class, 'uploadMaterial'])->name('agenda.session.upload_material_file');
	Route::get('agenda/removematerial/{materialDoc}', [TrainingSessionController::class, 'removeMaterial'])->name('agenda.session.removematerial');
	Route::get('trainingsession/finalsubmit/{crt}', [TrainingSessionController::class, 'trainingSessionFinalSubmit'])->name('training.session.finalsubmit');
	Route::get('trainingsession/pdf/{crt}', [TrainingSessionController::class, 'viewTrainingSessionPdf'])->name('training.session.pdfView');
	//Route::get('trainingsession/pdf/{crt}', [TrainingSessionController::class,'viewTrainingSessionPdf'])->name('training.session.pdfView');
	//Route::get('trianingsession/material-marge', [TrainingSessionController::class,'mergeMaterial'])->name('training.session.material.merge');
	Route::get('trainingsession/edit/{trainingsession}', [TrainingSessionController::class, 'trainingSessionEdit'])->name('training.session.edit');
	Route::post('trainingsession/update/', [TrainingSessionController::class, 'trainingSessionUpdate'])->name('training.session.update');

	/****************** Curriculum ********/
	Route::get('trainingcurriculum/get-all-curriculum/{crt}', [TrainingCurriculumController::class, 'getAllcurriculum'])->name('curriculum.curriculum_all_session');
	Route::post('upload_curriculum_file/', [TrainingCurriculumController::class, 'storeCurriculum'])->name('curriculum.upload_curriculum_file');
	// Route::get('curriculumView/{curriculumDoc}', ['uses' => 'Admin\TrainingCurriculumController@getcurriculumfile', 'as' =>'curriculumView']);
	Route::get('get-curriculum/{curriculum}', ['uses' => 'Admin\TrainingCurriculumController@getCurriculumDoc', 'as' => 'curriculum.view']);




	// check-trainings
	Route::get('check-trainings', ['uses' => 'Admin\TrainingReportController@checkTrainingsView', 'as' => 'training_report.check-trainings']);
	Route::post('upload-csv', ['uses' => 'Admin\TrainingReportController@checkTrainings', 'as' => 'training_report.upload-csv']);
	Route::get('get-training-details-individual/{empcode}', [TrainingReportController::class, 'getTrainingDetailsIndividual'])->name('training.get.details.individual');


	// Training Marks Upload

	Route::get('marks-upload', ['uses' => 'Admin\MarksUploadController@marksupload', 'as' => 'trainings.marks-upload']);
	Route::get('marksuploaddraft', ['uses' => 'Admin\MarksUploadController@marksuploaddraft', 'as' => 'trainings.marksuploaddraft']);
	Route::get('marksuploadcompleted', ['uses' => 'Admin\MarksUploadController@marksuploadcompleted', 'as' => 'trainings.marksuploadcompleted']);
	Route::post('uploadMarks', ['uses' => 'Admin\MarksUploadController@uploadMarks', 'as' => 'trainings.uploadMarks']);
	Route::post('updateStatus', ['uses' => 'Admin\MarksUploadController@updateStatus', 'as' => 'trainings.updateStatus']);
	Route::put('marks-upload/destroy', ['uses' => 'Admin\MarksUploadController@destroy', 'as' => 'trainings.marks-upload.destroy']);
	Route::get('getAllData', ['uses' => 'Admin\MarksUploadController@getAllData', 'as' => 'trainings.getAllData']);

	 //  PROBATION TEST SCORE
    Route::get('probation-marks-upload', ['uses' => 'Admin\ProbationMarksUploadController@marksUpload', 'as' => 'probation.probation-marks-upload']);
    Route::post('upload-score', ['uses' => 'Admin\ProbationMarksUploadController@uploadScore', 'as' => 'probation.upload-score']);
    Route::get('get-all-data','Admin\ProbationMarksUploadController@getAllData')->name('probation.getAllscore');

	/**    Training Report */
	Route::get('attendees-search', ['uses' => 'Admin\TrainingReportController@trainingAttendedListSearch', 'as' => 'attendees-search']);
	Route::get('attendees-track', ['uses' => 'Admin\TrainingReportController@alltrack', 'as' => 'attendees-track']);
	Route::get('training-attended-listajax/{crtid}/{from_date}/{to_date}/{track_id}/{category_id}', ['uses' => 'Admin\TrainingReportController@trainingAttendedListAjax', 'as' => 'training-attended-listajax']);
	Route::get('trainingYear/{crtid}', ['uses' => 'Admin\TrainingReportController@trainingYear', 'as' => 'trainingYear']);

	Route::get('trainingCategory/{category_id}/{from_date}/{to_date}/{track_id}', ['uses' => 'Admin\TrainingReportController@trainingCategory', 'as' => 'trainingCategory']);
	Route::get('getCategory', ['uses' => 'Admin\TrainingReportController@getCategory', 'as' => 'getCategory']);
	Route::get('attendees-search-tdp-mdp', ['uses' => 'Admin\TrainingReportController@trainingAttendedListSearchTdpMdp', 'as' => 'attendees-search-tdp-mdp']);
	Route::get('attendees-search-tdp-mdp-getdata', ['uses' => 'Admin\TrainingReportController@trainingAttendedListSearchTdpMdpGetData', 'as' => 'attendees-search-tdp-mdp-getdata']);

	// Feedback rep

	Route::get('feedbacksreport-search', ['uses' => 'Admin\FeedbacksReportController@feedbacksReportList', 'as' => 'trainings.feedbacksreport-search']);
	Route::get('feedbacktrainingTrack/{from_date}/{to_date}/{track_id}', ['uses' => 'Admin\FeedbacksReportController@feedbacktrainingtrack', 'as' => 'feedbacktrainingTrack']);
	Route::get('training-feedback-listajax/{crtid}/{from_date}/{to_date}/{track_id}', ['uses' => 'Admin\FeedbacksReportController@trainingfeedbackListAjax', 'as' => 'training-feedback-listajax']);
	Route::get('trainingfeedback/mail/trainingfeedbackofficer', ['uses' => 'Admin\FeedbacksReportController@getInternalExternalMailDetails'])->name('trainingfeedback.mail.trainingfeedbackofficer.get_details');


	// Course User Enroll
	Route::get('course-user-enroll', ['uses' => 'Admin\CourseUserEnrollController@courseuserenroll', 'as' => 'course.course-user-enroll']);
	Route::post('uploadenroll', ['uses' => 'Admin\CourseUserEnrollController@uploadenroll', 'as' => 'course.uploadenroll']);


	//ujjwal 
	Route::get('not-attendees-search', ['uses' => 'Admin\TrainingNotAttendeesController@trainingNotAttendedList', 'as' => 'not-attendees-search']);
	Route::post('training-not-attended-list', ['uses' => 'Admin\TrainingNotAttendeesController@trainingNotAttendedListAjax', 'as' => 'training-not-attended-list']);
	// Route::get('training-not-attended-list/{crtid}/{track_id}/{category_id}/{designfunct}/{designfunctid}/{state_id}', ['uses' => 'Admin\TrainingNotAttendeesController@trainingNotAttendedListAjax', 'as' => 'training-not-attended-list']);
	Route::get('all-category/{training_from}/{training_to}', ['uses' => 'Admin\TrainingNotAttendeesController@allCategory', 'as' => 'all-category']);
	Route::get('all-designation/{training_from}/{training_to}', ['uses' => 'Admin\TrainingNotAttendeesController@allDesignation', 'as' => 'all-designation']);
	//Route::get('all-track', ['uses' => 'Admin\TrainingNotAttendeesController@alltrack', 'as' => 'all-track']);
	Route::get('trainingallCategory/{catid}/{training_from}/{training_to}/{trackid}', ['uses' => 'Admin\TrainingNotAttendeesController@trainingallCategory', 'as' => 'trainingallCategory']);

	Route::get('nominate_list/{crt}', ['uses' => 'Admin\TrainingController@nominate_lists', 'as' => 'trainings.nominate_list']);
	Route::get('selected_list/{crt}', ['uses' => 'Admin\TrainingController@selected_lists', 'as' => 'trainings.selected_list']);
	Route::get('approved_list/{crt}', ['uses' => 'Admin\TrainingController@approved_lists', 'as' => 'trainings.approved_list']);
	Route::get('rejected_list/{crt}', ['uses' => 'Admin\TrainingController@rejected_lists', 'as' => 'trainings.rejected_list']);
	Route::get('withdraw_list/{crt}', ['uses' => 'Admin\TrainingController@withdraw_lists', 'as' => 'trainings.withdraw_list']);
	//Route::post('selected_list_data', ['uses' => 'Admin\TrainingController@selected_list', 'as' => 'trainings.selected_list_data']);
	Route::get('selected_list_data/{crt}', ['uses' => 'Admin\TrainingController@selected_list', 'as' => 'trainings.selected_list_data']);
	Route::get('check-selected-ajax/{id}', ['uses' => 'Admin\TrainingController@selected', 'as' => 'trainings.check-selected-ajax']);
	Route::get('check-allselected-ajax/{id}', ['uses' => 'Admin\TrainingController@allSelected', 'as' => 'trainings.check-allselected-ajax']);
	Route::get('check-alltrash-ajax/{id}', ['uses' => 'Admin\TrainingController@allTrash', 'as' => 'trainings.check-alltrash-ajax']);
	Route::get('selecteds', ['uses' => 'Admin\TrainingController@selected', 'as' => 'trainings.selecteds']);
	Route::post('viewSelected', ['uses' => 'Admin\TrainingController@viewSelected', 'as' => 'trainings.viewSelected']);
	Route::get('check-withdraw-ajax/{id}', ['uses' => 'Admin\TrainingController@withdraw', 'as' => 'trainings.check-withdraw-ajax']);
	Route::post('withdraw_training_ajax', ['uses' => 'Admin\TrainingController@withdraw_training_ajax', 'as' => 'trainings.withdraw_training_ajax']);
	Route::get('check-alltrainingmap-ajax/{id}', ['uses' => 'Admin\TrainingController@alltrainingmap', 'as' => 'trainings.check-alltrainingmap-ajax']);
	//end ujjwal




	/// Domain wise financial report total training and no.participants 
	Route::get('training-report/total-trainings-participants-by-domain', [TrainingconductedController::class, 'getDomainWiseReport'])->name('training.report.get.domain_name');
	Route::post('training-report/get-total-trainings-participants-by-domain', [TrainingconductedController::class, 'getDomainWiseReportData'])->name('training_report.get.domain_wise_data');
	Route::post('training-report/download-excel-total-trainings-participants-by-domain', [TrainingconductedController::class, 'downloadExcelDomainWiseReport'])->name('training.report.downloadExcelDomainWiseReport');
	Route::post('training-report/download-pdf-total-trainings-participants-by-domain', [TrainingconductedController::class, 'downloadPdfDomainWiseReport'])->name('training.report.downloadPdfDomainWiseReport');


	/// Esign Office Order,Corrigendum and Work Order
	Route::get('esign/', [ESignController::class, 'index']);
	Route::post('esign/submit', [ESignController::class, 'submit'])->name('esign.submit');
	Route::post('officeorder/esign/submit', [OfficeOrderController::class, 'eSignStoreOfficeOrder'])->name('officeorder.esign.submit');
	Route::post('workorder/esign/submit', [WorkOrderController::class, 'eSignStore'])->name('workorder.esign.submit');
	Route::post('workorder/revise/esign/submit', [WorkOrderController::class, 'eSignStoreRevise'])->name('workorder.revise.esign.submit');
	Route::post('corrigendum/esign/submit', [OfficeOrderController::class, 'eSignStoreCorrigendum'])->name('corrigendum.esign.submit');

	//------------------------  Master for home page banner ------------------
	Route::resource('updateBanner', UpdateBannerController::class);
		//------------------------  Master for courseraupGrad ------------------

	 Route::resource('courseraupgrad', 'Admin\CourseraupgradController');
	Route::get('get-courseraupgrad-data', ['uses' => 'Admin\CourseraupgradController@getData', 'as' => 'courseraupgrad.get_data']);
	Route::get('courseraupgrad/unpublish/{id}', ['uses' => 'Admin\CourseraupgradController@unpublish', 'as' => 'courseraupgrad.unpublish']);
	Route::get('courseraupgrad/publish/{id}', ['uses' => 'Admin\CourseraupgradController@publish', 'as' => 'courseraupgrad.publish']);
	Route::post('courseraupgrad/upload', ['uses' => 'Admin\CourseraupgradController@upload', 'as' => 'courseraupgrad.upload']);

	Route::get('reimburse/get-all/', [ReimburseController::class,'getAll'])->name('reimburse.getall');
	Route::get('reimburse/get-pending/', [ReimburseController::class,'pendingData'])->name('reimbursement.pending');
	Route::get('reimburse/get-approved/', [ReimburseController::class,'approvedData'])->name('reimbursement.approved');
	Route::get('reimburse/reimbursement/{id}', [ReimburseController::class,'getReimbursement'])->name('reimbursement.get');
	Route::get('reimburse/mail/{reimbursement}', [ReimburseController::class,'getReibursementMailDetails'])->name('reimbursement.get.mail.details');
	Route::post('reimburse/mail/sendmail', [ReimburseController::class,'sendMailReimbursementSummery'])->name('reimbursement.mail.send');

	Route::get('reimburse/report/coursewise', [ReimburseController::class, 'courseWiseReport'])->name('onlinecourse.report.coursewise');
	Route::get('reimburse/report/coursewise/{financialyear}', [ReimburseController::class, 'courseWiseReportData'])->name('onlinecourse.report.coursedate');

	Route::get('reimburse/report/courseapproved', [ReimburseController::class, 'courseApprovedReport'])->name('onlinecourse.report.courseapproved');
	Route::get('reimburse/report/courseapproveddate/{financialyear}', [ReimburseController::class, 'courseApprovedReportData'])->name('onlinecourse.report.courseapproveddate');
	Route::get('reimbursement/reimbursementcourseapproved/{id}', [ReimburseController::class, 'reimbursementcourseapprovedData'])->name('reimbursement.reimbursementcourseapproved');

	Route::get('acknowledgement-view/{acknowledgement_id}', ['uses' => 'Admin\ReimburseController@viewacknowledgementDocument', 'as' =>'acknowledgement-view']);
	Route::get('reimburse/reimburse_approve/{approve_id}', ['uses' => 'Admin\ReimburseController@reimburse_approve', 'as' => 'reimburse.reimburse_approve']); 
	Route::get('reimburse/reimburse_reject/{reject_id}', ['uses' => 'Admin\ReimburseController@reimburse_reject', 'as' => 'reimburse.reimburse_reject']);

	Route::get('reimburse/reimbursement-approved-requests', [ReimburseController::class, 'reimbursementApprovedRequests'])->name('onlinecourse.reimbursement-approved-requests');
	Route::get('reimburse/get-reimbursement-approved-requests/{financialyear}', [ReimburseController::class, 'getreimbursementApprovedRequestsdata'])->name('onlinecourse.get-reimbursement-approved-requests');

});

Route::get('show-dir-file/{dirname}/{filename}', [OfficeorderController::class, 'getDocByFolder'])->name('show.dir.file');
Route::resource('reimburse', 'Admin\ReimburseController')->except(['create', 'edit','show']);
	Route::get('reimburse/generate/', [ReimburseController::class,'createReimbursement'])->name('reimburse.generate');
	Route::post('reimburse/get-courses-by-domain/', [ReimburseController::class,'getCourses'])->name('reimburse.get.courses');
	Route::post('reimburse/save/', [ReimburseController::class,'store'])->name('reimburse.store');


	// 24-02-2026


Route::post('/reimburse/documents/{reimburseCourse}', [ReimburseController::class, 'storeDocuments'])->name('reimburse.documents.store');
Route::post('/reimburse/{reimbursement}/vcc',[ReimburseController::class, 'updateVcc'])->name('reimburse.vcc.update');
Route::post('reimburse/{id}/acknowledgement-update',[ReimburseController::class, 'acknowledgementUpdate'])->name('admin.reimburse.acknowledgement.update');
Route::post('reimburse/{id}/acknowledgement-update',[ReimburseController::class, 'acknowledgementUpdate'])->name('reimburse.acknowledgement.update');

Route::post('reimburse/documents/update/{reimburseCourse}',[ReimburseController::class, 'updateDocuments'])->name('reimburse.documents.update');
Route::get('receiptfile-view/{receiptfile_id}', ['uses' => 'Admin\ReimburseController@viewreceiptfileDocument', 'as' =>'receiptfile-view']);
Route::get('certificatefile-view/{certificatefile_id}', ['uses' => 'Admin\ReimburseController@viewcertificatefileDocument', 'as' =>'certificatefile-view']);




// ------does not exist----//
//------------------elitedashboard----------------------------//
// Route::resource('elitedashboard', 'Admin\ElitedashboardController');
// Route::get('elitedashboard_chart', ['uses' => 'Admin\ElitedashboardController@elitedashboard_chart', 'as' => 'elitedashboard.elitedashboard_chart']);
// Route::get('elitedashboard_analytics', ['uses' => 'Admin\ElitedashboardController@elitedashboard_analytics', 'as' => 'elitedashboard.elitedashboard_analytics']);
// Route::get('eliteTab-ajax/{id}', ['uses' => 'Admin\ElitedashboardController@eliteTabFilter', 'as' => 'elitedashboard.eliteTab-ajax']);
// Route::get('get-elitedashboard_chart-data', ['uses' => 'Admin\ElitedashboardController@getChartData', 'as' => 'elitedashboard_chart.get_data']);
// Route::get('elitedashboard_chart/chart-ajax/{id}', ['uses' => 'Admin\ElitedashboardController@chart_ajax', 'as' => 'elitedashboard_chart.chart-ajax']);
// Route::get('elitedashboard_chart/chart1user-ajax/{id}', ['uses' => 'Admin\ElitedashboardController@chart1user_ajax', 'as' => 'elitedashboard_chart.chart1user-ajax']);
// Route::get('elitedashboard_chart/chart2user-ajax/{id}', ['uses' => 'Admin\ElitedashboardController@chart2user_ajax', 'as' => 'elitedashboard_chart.chart2user-ajax']);
// Route::get('elitedashboard_chart/userAttendedTraining-ajax/{id}', ['uses' => 'Admin\ElitedashboardController@userAttendedTraining_ajax', 'as' => 'elitedashboard_chart.userAttendedTraining-ajax']);
// //Route::get('elitedashboard_chart/tabularReport-ajax/', ['uses' => 'Admin\ElitedashboardController@tabularReportFiletr', 'as' => 'elitedashboard_chart.tabularReport-ajax']);
// Route::get('tabularReport-data', ['uses' => 'Admin\ElitedashboardController@getData', 'as' => 'elitedashboard_chart.get_data']);

//------------------mycourse----------------------------//
Route::resource('mycourse', 'Admin\MycourseController');
Route::post('getExpiredCourses', ['uses' => 'Admin\MycourseController@getExpiredCourses', 'as' => 'mycourse.getExpiredCourses']);
Route::post('lessonProgress', ['uses' => 'Admin\MycourseController@lessonProgresss', 'as' => 'mycourse.lessonProgresss']);
Route::get('completedcourses', ['uses' => 'Admin\MycourseController@completedcourses', 'as' => 'mycourse.completedcourses']);
Route::get('ongoingcourses', ['uses' => 'Admin\MycourseController@ongoingcourses', 'as' => 'mycourse.ongoingcourses']);
Route::post('completeMoodle', ['uses' => 'Admin\MycourseController@completeMoodle', 'as' => 'mycourse.completeMoodle']);
Route::get('inprogress', ['uses' => 'Admin\MycourseController@inprogress', 'as' => 'mycourse.inprogress']);
Route::get('completed', ['uses' => 'Admin\MycourseController@completed', 'as' => 'mycourse.completed']);
Route::post('renewCourse', ['uses' => 'Admin\MycourseController@renew', 'as' => 'mycourse.renew']);

/*user upload Non Nic certificate */
Route::get('certificates/upload/userCert', ['uses' => 'CertificateController@uploadUserCertificateView', 'as' => 'certificates.uploadUserCertificateView']);
Route::post('certificates/uploadNonNicCertificates', ['uses' => 'CertificateController@uploadNonNicCertificate', 'as' => 'certificates.uploadNonNicCertificate']);
Route::get('certificates/NonNicCertificates/{id}', ['uses' => 'CertificateController@viewNonNicCertificate', 'as' => 'certificates.viewNonNicCertificate']);
Route::post('certificates/updateNonNicCertificates', ['uses' => 'CertificateController@updateNonNicCertificate', 'as' => 'certificates.updateNonNicCertificate']);
Route::post('certificates/deleteNonNicCertificates', ['uses' => 'CertificateController@deleteNonNicCertificate', 'as' => 'certificates.deleteNonNicCertificate']);

// ===================== View Performance ===============================//
Route::get('employeeperformances/2023', ['uses' => 'Admin\ReportController@employeeperformance2023Data', 'as' => 'employeeperformances.2023']);
Route::get('employeeperformance', ['uses' => 'Admin\ReportController@employeeperformanceData', 'as' => 'employeeperformance']);
Route::get('employeeperformances/2024', ['uses' => 'Admin\ReportController@employeeperformance2024Data', 'as' => 'employeeperformances.2024']);
Route::get('employeeperformances/2025', ['uses' => 'Admin\ReportController@employeeperformance2025Data', 'as' => 'employeeperformances.2025']);




Route::get('igotcertificates/uploadusers', ['uses' => 'Admin\IgotCertificateController@uploadUserIgotCertificateView', 'as' => 'igotcertificates.uploadUserigotCertificate']);
Route::post('igotcertificates/igotcourseCertificates', ['uses' => 'Admin\IgotCertificateController@igotcourseCertificates', 'as' => 'igotcertificates.igotcourseCertificates']);
Route::get('get-igotcertificates-data', ['uses' => 'Admin\IgotCertificateController@getData', 'as' => 'igotcertificates.get_data']);
Route::get('igotcertificates/viewigotCertificate/{id}', ['uses' => 'Admin\IgotCertificateController@viewigotCertificate', 'as' => 'igotcertificates.viewigotCertificate']);

Route::get('igot-certificates-report', ['uses' => 'Admin\IgotCertificateController@igotCertificatesReport', 'as' => 'igot-certificates-report']);
Route::get('get-certificates-data-report', ['uses' => 'Admin\IgotCertificateController@getcertificatesdatareport', 'as' => 'igotcertificates.get_certificates_data_report']);


//===========Learning Path Routes =======//
Route::get('learning-path', ['uses' => 'Admin\LearningPathController@index', 'as' => 'learning-path']);



//===========Start API Material Route=======//
Route::get('api', ['uses' => 'Admin\TrainingMaterialController@api', 'as' => 'api']);
Route::post('full_api_material', ['uses' => 'Admin\TrainingMaterialController@fullAPITraining', 'as' => 'trainings.full_api_material']);
//===========End API Material Route=======//



//===========Start Training Material Route=======//
Route::get('archived-training', ['uses' => 'Admin\TrainingMaterialController@index', 'as' => 'archived-training']);
Route::post('full_archived_training', ['uses' => 'Admin\TrainingMaterialController@fullArchivedTraining', 'as' => 'trainings.full_archived_training']);
// Route::get('material_list', ['uses' => 'Admin\TrainingMaterialController@material_lists', 'as' => 'trainings.material_list']);
Route::post('material_list_data', ['uses' => 'Admin\TrainingMaterialController@material_list', 'as' => 'trainings.material_list_data']);

Route::get('material-list/{crt}', ['uses' => 'Admin\TrainingMaterialController@material_lists', 'as' => 'trainings.material_list']);
Route::get('get-material/{crt}', ['uses' => 'Admin\TrainingMaterialController@getMaterialList', 'as' => 'trainings.get_material_list']);
Route::get('agenda/trainingsessionmaterialview/{materialDoc}', [TrainingSessionController::class, 'getMaterialDocument'])->name('agenda.session.training.materialView');
Route::get('getDomain', ['uses' => 'Admin\TrainingMaterialController@getDomain', 'as' => 'trainings.getDomain']);

//===========End Training Material Route=======//

//===========Start Study Material Route=======//

Route::get('archived-study-material', ['uses' => 'Admin\StudyMaterialController@archivedStudyindex', 'as' => 'study_material.archived-study-material']);
Route::get('get-archived-study-material', ['uses' => 'Admin\StudyMaterialController@archivedStudyData', 'as' => 'study_material.archived-study-material-data']);
Route::get('study_material/archived-study-material-view/{id}', ['uses' => 'Admin\StudyMaterialController@archivedStudyMaterialView', 'as' => 'study_material.archived-study-material-view']);
Route::get('archived-study-material-doc/{study}', ['uses' => 'Admin\StudyMaterialController@archivedStudyMaterialDocView', 'as' => 'study_material.archived-study-material-doc']);
Route::get('study_material/materialdocview/{materialDoc}', ['uses' => 'Admin\StudyMaterialController@getStudyMaterialDocument', 'as' => 'study_material.materialdocView']);

//Route::get('study-material', ['uses' => 'Admin\TrainingMaterialController@studyindex', 'as' => 'study-material']);
//Route::post('full_study_material', ['uses' => 'Admin\TrainingMaterialController@fullStudyTraining', 'as' => 'trainings.full_study_material']);

//===========End Study Material Route=======//

//===========Start Training Report Route=======//
Route::get('current-training', ['uses' => 'Admin\TrainingReportController@index', 'as' => 'current-training']);
Route::get('year-wise-training-ajax/{id}', ['uses' => 'Admin\TrainingReportController@trainingFilter', 'as' => 'year-wise-training-ajax']);
Route::get('year-wise-training-details-ajax/{trainingId}', ['uses' => 'Admin\TrainingReportController@trainingFilterDetails', 'as' => 'year-wise-training-details-ajax']);
Route::post('full_current_training', ['uses' => 'Admin\TrainingReportController@fullCurrentTraining', 'as' => 'trainings.full_current_training']);

Route::get('pan-training', ['uses' => 'Admin\TrainingReportController@panTraining', 'as' => 'pan-training']);
Route::get('getPanTraining/{state}/{year_id}', ['uses' => 'Admin\TrainingReportController@getPanTraining', 'as' => 'getPanTraining']);
Route::get('statewisedesignation', ['uses' => 'Admin\TrainingReportController@StatewiseDesignation', 'as' => 'statewisedesignation']);

Route::get('pervious-training', ['uses' => 'Admin\TrainingReportController@perviousIndex', 'as' => 'pervious-training']);
Route::get('year-wise-pervious-training-ajax/{id}', ['uses' => 'Admin\TrainingReportController@trainingPervoiusFilter', 'as' => 'year-wise-pervious-training-ajax']);
Route::get('year-wise-pervious-training-details-ajax/{trainingId}', ['uses' => 'Admin\TrainingReportController@trainingPervoiusFilterDetails', 'as' => 'year-wise-pervious-training-details-ajax']);
Route::post('full_pervious_training', ['uses' => 'Admin\TrainingReportController@fullPerviousTraining', 'as' => 'trainings.full_pervious_training']);

Route::get('state-training', ['uses' => 'Admin\TrainingReportController@stateIndex', 'as' => 'state-training']);
Route::post('full_state_training', ['uses' => 'Admin\TrainingReportController@stateWiseTraining', 'as' => 'trainings.full_state_training']);
//===========End Training Report Route=======//



//===== Courses Routes =====//

Route::post('courses/course-store', 'Admin\CoursesController@store');
//Traing Status ajax list
Route::get('department-ajax/{id}', ['uses' => 'Admin\AjaxController@departmentFilter']);
Route::get('designation-ajax/{id}', ['uses' => 'Admin\AjaxController@departmentdesignation']);
Route::get('track-ajax/{id}', ['uses' => 'Admin\AjaxController@trackcategory', 'as' => 'courses.trackcategory']);
Route::get('subcat-ajax/{id}', ['uses' => 'Admin\AjaxController@subcatFilter', 'as' => 'courses.subcat-ajax']);
Route::get('course-ajax-list/{difficultyid}/{subcatid}', ['uses' => 'Admin\AjaxController@courseFilter', 'as' => 'courses.course-ajax']);
Route::get('training-user-ajax/{id}', ['uses' => 'Admin\AjaxController@userFilter', 'as' => 'courses.training-user-ajax']);
Route::get('lesson-user-ajax/{id}', ['uses' => 'Admin\AjaxController@lessonuserFilter', 'as' => 'courses.lesson-user-ajax']);
Route::get('course-list-ajax/{id}', ['uses' => 'Admin\AjaxController@userCourseList', 'as' => 'courses.course-list-ajax']);

Route::get('get-lesson-test-list/{id}/{userid}', ['uses' => 'Admin\TrainingController@getLessonTestList', 'as' => 'trainings.get-lesson-test-list']);
Route::get('get-course-extend-list/{courseid}/{userid}', ['uses' => 'Admin\TrainingController@courseExtendList', 'as' => 'trainings.get-course-extend-list']);

//===== Courses Routes =====//
Route::resource('courses', 'Admin\CoursesController');
Route::get('get-courses-data', ['uses' => 'Admin\CoursesController@getData', 'as' => 'courses.get_data']);
Route::post('courses_mass_destroy', ['uses' => 'Admin\CoursesController@massDestroy', 'as' => 'courses.mass_destroy']);
Route::post('courses_restore/{id}', ['uses' => 'Admin\CoursesController@restore', 'as' => 'courses.restore']);
Route::delete('courses_perma_del/{id}', ['uses' => 'Admin\CoursesController@perma_del', 'as' => 'courses.perma_del']);
Route::post('course-save-sequence', ['uses' => 'Admin\CoursesController@saveSequence', 'as' => 'courses.saveSequence']);
Route::get('course-publish/{id}', ['uses' => 'Admin\CoursesController@publish', 'as' => 'courses.publish']);

Route::get('courses/subcat-ajax/{id}', ['uses' => 'Admin\AjaxController@subcatFilter']);
Route::get('courses/department-ajax/{id}', ['uses' => 'Admin\AjaxController@departmentFilter', 'as' => 'courses.department-ajax']);
Route::get('courses/designation-ajax/{id}', ['uses' => 'Admin\AjaxController@departmentdesignation', 'as' => 'courses.departmentdesignation']);
//added by sudhir 19/02/2020
Route::get('user-ajax/{id}', ['uses' => 'Admin\AjaxController@userOther', 'as' => 'userOther']);

Route::get('courses/track-ajax/{id}', ['uses' => 'Admin\AjaxController@trackcategory']);

Route::get('designation-ajax/{id}/{functionalid}/{stateid}/{divisionid}', ['uses' => 'Admin\AjaxController@designationuser', 'as' => 'designationuser']);
Route::get('admin-designation-ajax/{id}/{functionalid}/{stateid}/{divisionid}', ['uses' => 'Admin\AjaxController@admindesignationuser', 'as' => 'admindesignationuser']);
Route::get('user-designation-ajax/{id}/{functionalid}/{stateid}/{divisionid}', ['uses' => 'Admin\AjaxController@userdesignationuser', 'as' => 'userdesignationuser']);

Route::get('state-ajax/{id}/{functionalid}/{divisionid}/{designationid}', ['uses' => 'Admin\AjaxController@stateuser', 'as' => 'stateuser']);
Route::get('admin-state-ajax/{id}/{functionalid}/{divisionid}/{designationid}', ['uses' => 'Admin\AjaxController@adminstateuser', 'as' => 'adminstateuser']);
Route::get('user-state-ajax/{id}/{functionalid}/{divisionid}/{designationid}', ['uses' => 'Admin\AjaxController@userstateuser', 'as' => 'userstateuser']);

Route::get('functionalrole-ajax/{id}/{divisionid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@functionalroleuser', 'as' => 'functionalroleuser']);
Route::get('admin-functionalrole-ajax/{id}/{divisionid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@adminfunctionalroleuser', 'as' => 'adminfunctionalroleuser']);
Route::get('user-functionalrole-ajax/{id}/{divisionid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@userfunctionalroleuser', 'as' => 'userfunctionalroleuser']);

Route::get('division-ajax/{id}/{functionalid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@divisionuser', 'as' => 'divisionuser']);
Route::get('admin-division-ajax/{id}/{functionalid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@admindivisionuser', 'as' => 'admindivisionuser']);
Route::get('user-division-ajax/{id}/{functionalid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@userdivisionuser', 'as' => 'userdivisionuser']);

Route::get('useronload-state-ajax/{id}/{functionalid}/{divisionid}/{designationid}/{userid}', ['uses' => 'Admin\AjaxController@useronloadStateUser', 'as' => 'useronloadStateUser']);
Route::get('adminonload-state-ajax/{id}/{functionalid}/{divisionid}/{designationid}/{userid}', ['uses' => 'Admin\AjaxController@adminonloadStateUser', 'as' => 'adminonloadStateUser']);

Route::get('onload-state-ajax/{id}/{functionalid}/{divisionid}/{designationid}/{userid}', ['uses' => 'Admin\AjaxController@onloadStateUser', 'as' => 'onloadStateUser']);

Route::get('onloadstate-state-ajax/{id}/{functionalid}/{divisionid}/{designationid}/{userid}', ['uses' => 'Admin\AjaxController@sonloadStateUser', 'as' => 'sonloadStateUser']);

Route::get('sdesignation-ajax/{id}/{functionalid}/{stateid}/{divisionid}', ['uses' => 'Admin\AjaxController@sdesignationuser', 'as' => 'sdesignationuser']);
Route::get('sstate-ajax/{id}/{functionalid}/{divisionid}/{designationid}', ['uses' => 'Admin\AjaxController@sstateuser', 'as' => 'sstateuser']);
Route::get('sfunctionalrole-ajax/{id}/{divisionid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@sfunctionalroleuser', 'as' => 'sfunctionalroleuser']);
Route::get('sdivision-ajax/{id}/{functionalid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@sdivisionuser', 'as' => 'sdivisionuser']);
//end by sudhir 19/02/2020

Route::get('courses/{courseid}/designationedit-ajax/{id}', ['uses' => 'Admin\CoursesController@designationedit', 'as' => 'courses.designationedit']);


Route::post('savescorm', ['uses' => 'Admin\CoursesController@savescorm', 'as' => 'courses.savescorm']);

//===== Scrom Course  Routes =====//

Route::resource('courses-scrom', 'Admin\CoursesScromController')->except(['store']);
Route::get('courses-scrom/department-ajax/{id}', ['uses' => 'Admin\CoursesScromController@departmentFilter', 'as' => 'courses-scrom.department-ajax']);
Route::get('courses-scrom/designation-ajax/{id}', ['uses' => 'Admin\AjaxController@departmentdesignation', 'as' => 'courses-scrom.departmentdesignation']);
Route::get('courses-scrom/subcat-ajax/{id}', ['uses' => 'Admin\CoursesController@subcatFilter', 'as' => 'courses-scrom.subcat-ajax']);


Route::post('courses-scrom/store', ['uses' => 'Admin\CoursesScromController@store', 'as' => 'courses-scrom.store']);




//===== Bundles Routes =====//
Route::resource('bundles', 'Admin\BundlesController');
Route::get('get-bundles-data', ['uses' => 'Admin\BundlesController@getData', 'as' => 'bundles.get_data']);
Route::post('bundles_mass_destroy', ['uses' => 'Admin\BundlesController@massDestroy', 'as' => 'bundles.mass_destroy']);
Route::post('bundles_restore/{id}', ['uses' => 'Admin\BundlesController@restore', 'as' => 'bundles.restore']);
Route::delete('bundles_perma_del/{id}', ['uses' => 'Admin\BundlesController@perma_del', 'as' => 'bundles.perma_del']);
Route::post('bundle-save-sequence', ['uses' => 'Admin\BundlesController@saveSequence', 'as' => 'bundles.saveSequence']);
Route::get('bundle-publish/{id}', ['uses' => 'Admin\BundlesController@publish', 'as' => 'bundles.publish']);


//===== Questions Options Routes =====//
Route::resource('questions_options', 'Admin\QuestionsOptionsController');
Route::get('get-qo-data', ['uses' => 'Admin\QuestionsOptionsController@getData', 'as' => 'questions_options.get_data']);
Route::post('questions_options_mass_destroy', ['uses' => 'Admin\QuestionsOptionsController@massDestroy', 'as' => 'questions_options.mass_destroy']);
Route::post('questions_options_restore/{id}', ['uses' => 'Admin\QuestionsOptionsController@restore', 'as' => 'questions_options.restore']);
Route::delete('questions_options_perma_del/{id}', ['uses' => 'Admin\QuestionsOptionsController@perma_del', 'as' => 'questions_options.perma_del']);


//===== Media Routes =====//
Route::post('media/remove', ['uses' => 'Admin\MediaController@destroy', 'as' => 'media.destroy']);


//===== User Account Routes =====//
Route::group(['middleware' => ['auth', 'password_expires']], function () {
	Route::get('account', [AccountController::class, 'index'])->name('account');

	Route::get('/residential', [AccountController::class, 'residential'])->name('residential');
	Route::get('/online', [AccountController::class, 'online'])->name('online');

	Route::patch('account1', [UpdatePasswordController::class, 'updatePassword'])->name('account1.post');
	Route::patch('account', [UpdatePasswordController::class, 'update'])->name('account.post');
	Route::patch('profile/update', [ProfileController::class, 'update'])->name('profile.update');
});


//===== Orders Routes =====//
Route::resource('orders', 'Admin\OrderController');
Route::get('get-orders-data', ['uses' => 'Admin\OrderController@getData', 'as' => 'orders.get_data']);
Route::post('orders_mass_destroy', ['uses' => 'Admin\OrderController@massDestroy', 'as' => 'orders.mass_destroy']);
Route::post('orders/complete', ['uses' => 'Admin\OrderController@complete', 'as' => 'orders.complete']);
Route::delete('orders_perma_del/{id}', ['uses' => 'Admin\OrderController@perma_del', 'as' => 'orders.perma_del']);


//=== Invoice Routes =====//
// Route::get('invoice/download', ['uses' => 'Admin\InvoiceController@getInvoice', 'as' => 'invoice.download']);
// Route::get('invoices', ['uses' => 'Admin\InvoiceController@getIndex', 'as' => 'invoices.index']);
//edit -shweta

Route::post('requestApproval', ['uses' => 'Admin\TrainingController@requestApproval', 'as' => 'trainings.requestApproval']);

Route::post('all_training_ajax_list', ['uses' => 'Admin\TrainingController@all_training_ajax_list', 'as' => 'trainings.all_training_ajax_list']);

//Start Training List For Only HQ Track Admin
Route::get('training_list', ['uses' => 'Admin\TrainingController@training_list', 'as' => 'trainings.training_list']);
Route::get('track_user', ['uses' => 'Admin\TrainingController@track_user', 'as' => 'trainings.track_user']);
Route::post('full_training_list', ['uses' => 'Admin\TrainingController@fullTrainingList', 'as' => 'trainings.full_training_list']);

Route::get('rashtriyatraininglist', ['uses' => 'Admin\TrainingController@rashtriya_training_list', 'as' => 'trainings.rashtriyatraininglist']);
Route::post('rashtriya_full_training_list', ['uses' => 'Admin\TrainingController@rashtriyafullTrainingList', 'as' => 'trainings.rashtriya_full_training_list']);



Route::get('subordinate_list', ['uses' => 'Admin\TrainingController@subordinate_list', 'as' => 'trainings.subordinate_list']);
Route::post('viewNominee', ['uses' => 'Admin\TrainingController@viewNominee', 'as' => 'trainings.viewNominee']);
Route::get('subordinate_list', ['uses' => 'Admin\TrainingController@subordinate_list', 'as' => 'trainings.subordinate_list']);
Route::get('nominate_list_data/{crt}', ['uses' => 'Admin\TrainingController@nominate_list', 'as' => 'trainings.nominate_list_data']);
Route::post('sendInvitation', ['uses' => 'Admin\TrainingController@sendInvitation', 'as' => 'trainings.sendInvitation']);
//End Training List For Only HQ Track Admin


Route::post('get-trainings-feedback-data', ['uses' => 'Admin\TrainingController@viewTrainingFeedbackData', 'as' => 'trainings.get-trainings-feedback-data']);
Route::get('get-trainings-data/{year}', ['uses' => 'Admin\TrainingController@viewTrainingFeedback', 'as' => 'trainings.get-trainings-data']);
Route::get('get-trainingsattendance-data/{year}', ['uses' => 'Admin\TrainingController@gettrainingsattendancedata', 'as' => 'trainings.get-trainingsattendance-data']);

Route::get('trainCourse', ['uses' => 'Admin\TrainingController@viewTrainingCourse', 'as' => 'trainings.trainCourse']);
Route::post('view-agenda-course', ['uses' => 'Admin\TrainingController@viewAgendaCourse', 'as' => 'trainings.view-agenda-course']);
Route::post('view-agenda-att', ['uses' => 'Admin\TrainingController@viewAgendaAtt', 'as' => 'trainings.view-agenda-att']);
Route::post('view-agenda-att-usr', ['uses' => 'Admin\TrainingController@viewAgendaAttUsr', 'as' => 'trainings.view-agenda-att-usr']);

Route::post('addDaily', ['uses' => 'Admin\TrainingController@addDaily', 'as' => 'trainings.addDaily']);


Route::get('get-feedback-data/{id}', ['uses' => 'Admin\TrainingController@getFeedbackData', 'as' => 'trainings.get-feedback-data']);
Route::get('total-feedback-user/{id}', ['uses' => 'Admin\TrainingController@totalFeedbackUser', 'as' => 'trainings.total-feedback-user']);
Route::get('feedback-user/{id}', ['uses' => 'Admin\TrainingController@FeedbackUser', 'as' => 'trainings.feedback-user']);
Route::get('not-feedback-user/{id}', ['uses' => 'Admin\TrainingController@notFeedbackUser', 'as' => 'trainings.not-feedback-user']);
Route::get('feedback-user-email/{id}', ['uses' => 'Admin\TrainingController@emailFeedbackUser', 'as' => 'trainings.feedback-user-email']);

Route::get('view-attendance', ['uses' => 'Admin\TrainingController@viewTrainingAttendance', 'as' => 'trainings.view-attendance']);
Route::post('get-trainings-attendance-data', ['uses' => 'Admin\TrainingController@viewAttendanceData', 'as' => 'trainings.get-trainings-attendance-data']);
Route::get('get-attendance-data/{id}', ['uses' => 'Admin\TrainingController@getAttendance', 'as' => 'trainings.get-attendance-data']);

Route::get('elarninguser', ['uses' => 'Admin\TrainingController@elarningUserList', 'as' => 'trainings.elarninguser']);
Route::get('elarningstatus', ['uses' => 'Admin\TrainingController@elarningStatus', 'as' => 'trainings.elarningstatus']);
Route::get('elarningstatus-list', ['uses' => 'Admin\TrainingController@elarningStatusList', 'as' => 'trainings.elarningstatus-list']);

Route::get('elearning-user-details/{id}', ['uses' => 'Admin\TrainingController@elarningStatusUser', 'as' => 'trainings.elearning-user-details']);
Route::post('elearning-user-details-list', ['uses' => 'Admin\TrainingController@elarningStatusUserList', 'as' => 'trainings.elearning-user-details-list']);

Route::post('get-lesson-test', ['uses' => 'Admin\TrainingController@getLessonTest', 'as' => 'trainings.get-lesson-test']);

Route::post('test-attempt', ['uses' => 'Admin\TrainingController@testAttemptUpdate', 'as' => 'trainings.test-attempt']);
Route::post('lesson-attempt', ['uses' => 'Admin\TrainingController@lessonAttemptUpdate', 'as' => 'trainings.lesson-attempt']);
Route::post('extend-attempt', ['uses' => 'Admin\TrainingController@extendAttemptUpdate', 'as' => 'trainings.extend-attempt']);

Route::get('view', ['uses' => 'Admin\TrainingController@view', 'as' => 'trainings.view']);
Route::get('attendance', ['uses' => 'Admin\TrainingController@attendance', 'as' => 'trainings.attendance']);
Route::get('attendancemarked', ['uses' => 'Admin\TrainingController@attendancemarked', 'as' => 'trainings.attendancemarked']);
Route::get('attendancedraft', ['uses' => 'Admin\TrainingController@attendancedraft', 'as' => 'trainings.attendancedraft']);
Route::post('attendancesave', ['uses' => 'Admin\TrainingController@attendancesave', 'as' => 'trainings.attendancesave']);
Route::post('feedbacksave', ['uses' => 'Admin\TrainingController@feedbacksave', 'as' => 'trainings.feedbacksave']);
Route::get('userattandence/{id}', ['uses' => 'Admin\TrainingController@userattandence', 'as' => 'trainings.userattandence']);
Route::get('userattandencedate/{id}', ['uses' => 'Admin\TrainingController@userattandencedate', 'as' => 'trainings.userattandencedate']);

Route::get('check-approve-ajax/{id}', ['uses' => 'Admin\TrainingController@approved', 'as' => 'trainings.check-approve-ajax']);
Route::get('check-reject-ajax/{id}', ['uses' => 'Admin\TrainingController@reject', 'as' => 'trainings.check-reject-ajax']);

Route::get('check-allapprove-ajax/{id}', ['uses' => 'Admin\TrainingController@allApproved', 'as' => 'trainings.check-allapprove-ajax']);
Route::post('partialapprove-ajax', ['uses' => 'Admin\TrainingController@multiplePartialApproval', 'as' => 'trainings.partialapprove-ajax']);

Route::get('check-allreject-ajax/{id}', ['uses' => 'Admin\TrainingController@allReject', 'as' => 'trainings.check-allreject-ajax']);
Route::get('check-allstatereject-ajax/{id}', ['uses' => 'Admin\TrainingController@allstatereject', 'as' => 'trainings.check-allstatereject-ajax']);


Route::get('completed/{id}', ['uses' => 'Admin\TrainingController@completed', 'as' => 'trainings.completed']);

//=== Training Routes =====//
Route::get('upcomingtrainings', ['uses' => 'Admin\TrainingController@getIndex', 'as' => 'trainings.index']);
Route::resource('feedbacks', 'Admin\FeedbacksController');

Route::get('feedbacks/removesession/{id}', ['uses' => 'Admin\FeedbacksController@removesession', 'as' => 'feedbacks.removesession']);
Route::post('feedbacks/savefeedback', ['uses' => 'Admin\FeedbacksController@savefeedback', 'as' => 'feedbacks.savefeedback']);
Route::get('feedbacks/seefeedback/{id}', ['uses' => 'Admin\FeedbacksController@seefeedback', 'as' => 'feedbacks.seefeedback']);
Route::get('feedbacks/viewfeedback/{crt}', ['uses' => 'Admin\FeedbacksController@viewfeedback', 'as' => 'feedbacks.viewfeedback']);



Route::get('get-trainings-data', ['uses' => 'Admin\TrainingController@getDataUpcoming', 'as' => 'trainings.get_data']);
Route::get('get/trainings-ajax/{id}', ['uses' => 'Admin\TrainingController@departmentFilter', 'as' => 'trainings.section-ajax']);
Route::get('crt-details-ajax/{id}', ['uses' => 'Admin\TrainingController@crtDetailsFilter', 'as' => 'trainings.crt-details-ajax']);
Route::get('check-nomination-ajax/{id}', ['uses' => 'Admin\TrainingController@checkNominationFilter', 'as' => 'trainings.check-nomination-ajax']);
Route::get('trainings/section-ajax/{id}', ['uses' => 'Admin\TrainingController@officeFilter', 'as' => 'trainings.office-ajax']);
Route::get('approved', ['uses' => 'Admin\TrainingController@approved', 'as' => 'trainings.approved']);
Route::get('partialapproval', ['uses' => 'Admin\TrainingController@partialapproval', 'as' => 'trainings.partialapproval']);
Route::get('approvedpending', ['uses' => 'Admin\TrainingController@approvedpending', 'as' => 'trainings.approvedpending']);


Route::get('nominate', ['uses' => 'Admin\TrainingController@nominate', 'as' => 'trainings.nominate']);
Route::post('submit-nomination', ['uses' => 'Admin\TrainingController@nominate'])->name('submit.nomination');
Route::get('nominationcertificates/viewnominationCertificate/{id}', ['uses' => 'Admin\TrainingController@viewnominationCertificate', 'as' => 'nominationcertificates.viewnominationCertificate']);
Route::get('nominateprerequisite', ['uses' => 'Admin\TrainingController@nominate', 'as' => 'trainings.nominateprerequisite']);
Route::get('reject', ['uses' => 'Admin\TrainingController@reject', 'as' => 'trainings.reject']);
Route::get('training_status', ['uses' => 'Admin\TrainingController@training_status', 'as' => 'trainings.training_status']);
Route::get('training_status_ajax', ['uses' => 'Admin\TrainingController@training_status_ajax', 'as' => 'trainings.training_status_ajax']);

Route::get('other-training-register/{training}', ['uses' => 'Admin\TrainingController@other_training_register', 'as' => 'trainings.other-training-register']);
Route::post('trainings/storeothertraining', 'Admin\TrainingController@storeothertraining')->name('trainings.storeothertraining');


Route::get('request_approvel', ['uses' => 'Admin\TrainingController@request_approvel', 'as' => 'trainings.request_approvel']);
Route::post('getApproved', ['uses' => 'Admin\TrainingController@getApproved', 'as' => 'trainings.getApproved']);
Route::post('getApprovedRO', ['uses' => 'Admin\TrainingController@getApprovedRO', 'as' => 'trainings.getApprovedRO']);
Route::get('training_attended', ['uses' => 'Admin\TrainingController@training_attended', 'as' => 'trainings.training_attended']);
Route::get('training_attended_ajax', ['uses' => 'Admin\TrainingController@training_attended_ajax', 'as' => 'trainings.training_attended_ajax']);
Route::get('attended', ['uses' => 'Admin\TrainingController@attended', 'as' => 'trainings.attended']);
Route::post('upload_certi', ['uses' => 'Admin\TrainingController@upload_certi', 'as' => 'trainings.upload_certi']);

Route::get('training_attended_ajax_list', ['uses' => 'Admin\TrainingController@training_attended_ajax_list', 'as' => 'trainings.training_attended_ajax_list']);

Route::get('attended_ajax', ['uses' => 'Admin\TrainingController@attended_ajax', 'as' => 'trainings.attended_ajax']);
Route::get('feedback', ['uses' => 'Admin\TrainingController@feedback', 'as' => 'trainings.feedback']);
/********  User Feedback  */
Route::get('get-training-feedback', ['uses' => 'Admin\TrainingController@getDataFeedback', 'as' => 'trainings.get-training-feedback']);
Route::get('feedback/create-training-feedback/{crt}', [MasterFeedbackController::class, 'createFeedback'])->name('trainings.create-training-feedback');
Route::post('feedback/store-training-feedback/', [MasterFeedbackController::class, 'storeFeedback'])->name('trainings.storefeedback');
Route::post('feedback/store-speaker-feedback/', [MasterFeedbackController::class, 'storeSpeakerFeedback'])->name('trainings.storeSpeakerfeedback');
Route::get('feedback/get-speaker-feedback/{crt}', [MasterFeedbackController::class, 'getSpeakerFeedback'])->name('trainings.getSpeakerfeedback');
Route::get('feedback/user-speaker-final-feedback/{crt}', [MasterFeedbackController::class, 'userSpeakerFinalFeedback'])->name('trainings.userSpeakerFinalfeedback');

Route::get('get-training-feedback', ['uses' => 'Admin\TrainingController@getDataFeedback', 'as' => 'trainings.get-training-']);

Route::get('notificationFeedback/{id}', ['uses' => 'Admin\TrainingController@notificationFeedback', 'as' => 'trainings.notificationFeedback']);

Route::get('nomination_status', ['uses' => 'Admin\TrainingController@approved_training', 'as' => 'trainings.nomination_status']);
Route::post('approved_training_ajax', ['uses' => 'Admin\TrainingController@approved_training_ajax', 'as' => 'trainings.approved_training_ajax']);
Route::get('approved_training_list', ['uses' => 'Admin\TrainingController@approved_training_list', 'as' => 'trainings.approved_training_list']);

Route::get('pending_training', ['uses' => 'Admin\TrainingController@pending_training', 'as' => 'trainings.pending_training']);
Route::post('pending_training_ajax', ['uses' => 'Admin\TrainingController@pending_training_ajax', 'as' => 'trainings.pending_training_ajax']);

Route::post('approved_training_ajax_list', ['uses' => 'Admin\TrainingController@approved_training_ajax_list', 'as' => 'trainings.approved_training_ajax_list']);
Route::post('rejected_training_ajax_list', ['uses' => 'Admin\TrainingController@rejected_training_ajax_list', 'as' => 'trainings.rejected_training_ajax_list']);
//Route::post('approved_nomination_training_ajax_list', ['uses' => 'Admin\TrainingController@approved_nomination_training_ajax_list', 'as' => 'trainings.approved_nomination_training_ajax_list']);
Route::get('approved_nomination_training_ajax_list/{crt}', ['uses' => 'Admin\TrainingController@approved_nomination_training_ajax_list', 'as' => 'trainings.approved_nomination_training_ajax_list']);
Route::get('rejected_training', ['uses' => 'Admin\TrainingController@rejected_training', 'as' => 'trainings.rejected_training']);
//Route::post('rejected_training_ajax', ['uses' => 'Admin\TrainingController@rejected_training_ajax', 'as' => 'trainings.rejected_training_ajax']);
Route::get('rejected_training_ajax/{crt}', ['uses' => 'Admin\TrainingController@rejected_training_ajax', 'as' => 'trainings.rejected_training_ajax']);
Route::get('view-feedback', ['uses' => 'Admin\TrainingController@viewTrainingFeeback', 'as' => 'trainings.view-feedback']);
Route::get('multiple-training', ['uses' => 'Admin\TrainingController@viewMultipleTraining', 'as' => 'trainings.multiple-training']);

Route::post('get-trainings-feedback-data', ['uses' => 'Admin\TrainingController@viewTrainingFeedbackData', 'as' => 'trainings.get-trainings-feedback-data']);
Route::get('get-trainings-data/{year}', ['uses' => 'Admin\TrainingController@viewTrainingFeedback', 'as' => 'trainings.get-trainings-data']);
Route::get('get-trainingsattendance-data/{year}', ['uses' => 'Admin\TrainingController@gettrainingsattendancedata', 'as' => 'trainings.get-trainingsattendance-data']);


Route::get('trainingstatus_ajax', ['uses' => 'Admin\TrainingController@trainingstatus_ajax', 'as' => 'trainings.trainingstatus_ajax']);

Route::get('get-feedback-data/{id}', ['uses' => 'Admin\TrainingController@getFeedbackData', 'as' => 'trainings.get-feedback-data']);
Route::get('total-feedback-user/{id}', ['uses' => 'Admin\TrainingController@totalFeedbackUser', 'as' => 'trainings.total-feedback-user']);
Route::get('feedback-user/{id}', ['uses' => 'Admin\TrainingController@FeedbackUser', 'as' => 'trainings.feedback-user']);
Route::get('not-feedback-user/{id}', ['uses' => 'Admin\TrainingController@notFeedbackUser', 'as' => 'trainings.not-feedback-user']);
Route::get('feedback-user-email/{id}', ['uses' => 'Admin\TrainingController@emailFeedbackUser', 'as' => 'trainings.feedback-user-email']);

Route::get('view-attendance', ['uses' => 'Admin\TrainingController@viewTrainingAttendance', 'as' => 'trainings.view-attendance']);
Route::post('get-trainings-attendance-data', ['uses' => 'Admin\TrainingController@viewAttendanceData', 'as' => 'trainings.get-trainings-attendance-data']);
Route::get('get-attendance-data/{id}', ['uses' => 'Admin\TrainingController@getAttendance', 'as' => 'trainings.get-attendance-data']);

Route::get('elarninguser', ['uses' => 'Admin\TrainingController@elarningUserList', 'as' => 'trainings.elarninguser']);
Route::get('elarningstatus', ['uses' => 'Admin\TrainingController@elarningStatus', 'as' => 'trainings.elarningstatus']);
Route::get('elarningstatus-list', ['uses' => 'Admin\TrainingController@elarningStatusList', 'as' => 'trainings.elarningstatus-list']);

Route::get('elearning-user-details/{id}', ['uses' => 'Admin\TrainingController@elarningStatusUser', 'as' => 'trainings.elearning-user-details']);
Route::post('elearning-user-details-list', ['uses' => 'Admin\TrainingController@elarningStatusUserList', 'as' => 'trainings.elearning-user-details-list']);

Route::post('get-lesson-test', ['uses' => 'Admin\TrainingController@getLessonTest', 'as' => 'trainings.get-lesson-test']);

Route::post('test-attempt', ['uses' => 'Admin\TrainingController@testAttemptUpdate', 'as' => 'trainings.test-attempt']);
Route::post('lesson-attempt', ['uses' => 'Admin\TrainingController@lessonAttemptUpdate', 'as' => 'trainings.lesson-attempt']);
Route::post('extend-attempt', ['uses' => 'Admin\TrainingController@extendAttemptUpdate', 'as' => 'trainings.extend-attempt']);

Route::get('view', ['uses' => 'Admin\TrainingController@view', 'as' => 'trainings.view']);
Route::get('attendance', ['uses' => 'Admin\TrainingController@attendance', 'as' => 'trainings.attendance']);
Route::get('attendancemarked', ['uses' => 'Admin\TrainingController@attendancemarked', 'as' => 'trainings.attendancemarked']);
Route::post('attendancesave', ['uses' => 'Admin\TrainingController@attendancesave', 'as' => 'trainings.attendancesave']);
Route::post('feedbacksave', ['uses' => 'Admin\TrainingController@feedbacksave', 'as' => 'trainings.feedbacksave']);
Route::get('userattandence/{id}', ['uses' => 'Admin\TrainingController@userattandence', 'as' => 'trainings.userattandence']);
Route::get('userattandencedate/{id}', ['uses' => 'Admin\TrainingController@userattandencedate', 'as' => 'trainings.userattandencedate']);
Route::get('participants-detail/{crtid}', ['uses' => 'Admin\TrainingController@participantsDetail', 'as' => 'trainings.participantsDetail']);
Route::get('download-attandence/{id}', ['uses' => 'Admin\TrainingController@downloadAttendance', 'as' => 'trainings.download-attandence']);

Route::get('check-approve-ajax/{id}', ['uses' => 'Admin\TrainingController@approved', 'as' => 'trainings.check-approve-ajax']);
Route::get('check-reject-ajax/{id}', ['uses' => 'Admin\TrainingController@reject', 'as' => 'trainings.check-reject-ajax']);

Route::get('check-allapprove-ajax/{id}', ['uses' => 'Admin\TrainingController@allApproved', 'as' => 'trainings.check-allapprove-ajax']);
Route::get('check-allreject-ajax/{id}', ['uses' => 'Admin\TrainingController@allReject', 'as' => 'trainings.check-allreject-ajax']);

Route::get('completed/{id}', ['uses' => 'Admin\TrainingController@completed', 'as' => 'trainings.completed']);

//=== E-Learning Routes =====//
Route::get('learnings', ['uses' => 'Admin\LearningController@getIndex', 'as' => 'learnings.index']);
Route::get('selfenroll', ['uses' => 'Admin\LearningController@selfEnrolled', 'as' => 'learnings.selfenroll']);
Route::post('getSelfEnrollCourses', ['uses' => 'Admin\LearningController@getSelfEnrollCourses', 'as' => 'learnings.getSelfEnrollCourses']);

// Aspire Journey
Route::get('aspire-journey', ['uses' => 'Admin\LearningController@aspireJourney', 'as' => 'learnings.aspire-journey']);
Route::post('getAspire-journey', ['uses' => 'Admin\LearningController@getAspireJourney']);

Route::get('igotmandatory', ['uses' => 'Admin\LearningController@getIndexigotmandatory', 'as' => 'learnings.igotmandatory']);



//Route::group(['middleware' => 'role:admin'], function () {





//});



//===== Sponsors Routes =====//
Route::resource('sponsors', 'Admin\SponsorController');
Route::get('get-sponsors-data', ['uses' => 'Admin\SponsorController@getData', 'as' => 'sponsors.get_data']);
Route::post('sponsors_mass_destroy', ['uses' => 'Admin\SponsorController@massDestroy', 'as' => 'sponsors.mass_destroy']);
Route::get('sponsors/status/{id}', 'Admin\SponsorController@status')->name('sponsors.status', 'id');


//===== Testimonials Routes =====//
Route::resource('testimonials', 'Admin\TestimonialController');
Route::get('get-testimonials-data', ['uses' => 'Admin\TestimonialController@getData', 'as' => 'testimonials.get_data']);
Route::post('testimonials_mass_destroy', ['uses' => 'Admin\TestimonialController@massDestroy', 'as' => 'testimonials.mass_destroy']);
Route::get('testimonials/status/{id}', 'Admin\TestimonialController@status')->name('testimonials.status', 'id');


//======= Blog Routes =====//
Route::group(['prefix' => 'blog'], function () {
	Route::get('/create', 'Admin\BlogController@create');
	Route::post('/create', 'Admin\BlogController@store');
	Route::get('delete/{id}', 'Admin\BlogController@destroy')->name('blogs.delete');
	Route::get('edit/{id}', 'Admin\BlogController@edit')->name('blogs.edit');
	Route::post('edit/{id}', 'Admin\BlogController@update');
	Route::get('view/{id}', 'Admin\BlogController@show');
	//        Route::get('{blog}/restore', 'BlogController@restore')->name('blog.restore');
	Route::post('{id}/storecomment', 'Admin\BlogController@storeComment')->name('storeComment');
});
Route::resource('blogs', 'Admin\BlogController')->except(['delete', 'edit']);
Route::get('get-blogs-data', ['uses' => 'Admin\BlogController@getData', 'as' => 'blogs.get_data']);
Route::post('blogs_mass_destroy', ['uses' => 'Admin\BlogController@massDestroy', 'as' => 'blogs.mass_destroy']);


//======= Pages Routes =====//
Route::resource('pages', 'Admin\PageController');
Route::get('get-pages-data', ['uses' => 'Admin\PageController@getData', 'as' => 'pages.get_data']);
Route::post('pages_mass_destroy', ['uses' => 'Admin\PageController@massDestroy', 'as' => 'pages.mass_destroy']);
Route::post('pages_restore/{id}', ['uses' => 'Admin\PageController@restore', 'as' => 'pages.restore']);
Route::delete('pages_perma_del/{id}', ['uses' => 'Admin\PageController@perma_del', 'as' => 'pages.perma_del']);


//===== FAQs Routes =====//
Route::resource('faqs', 'Admin\FaqController');
Route::get('get-faqs-data', ['uses' => 'Admin\FaqController@getData', 'as' => 'faqs.get_data']);
Route::post('faqs_mass_destroy', ['uses' => 'Admin\FaqController@massDestroy', 'as' => 'faqs.mass_destroy']);
Route::get('faqs/status/{id}', 'Admin\FaqController@status')->name('faqs.status');


//==== Reasons Routes ====//
Route::resource('reasons', 'Admin\ReasonController');
Route::get('get-reasons-data', ['uses' => 'Admin\ReasonController@getData', 'as' => 'reasons.get_data']);
Route::post('reasons_mass_destroy', ['uses' => 'Admin\ReasonController@massDestroy', 'as' => 'reasons.mass_destroy']);
Route::get('reasons/status/{id}', 'Admin\ReasonController@status')->name('reasons.status');


//====== Contacts Routes =====//
Route::resource('contact-requests', 'ContactController');
Route::get('get-contact-requests-data', ['uses' => 'ContactController@getData', 'as' => 'contact_requests.get_data']);

//====== Review Routes =====//
Route::resource('reviews', 'ReviewController');
Route::get('get-reviews-data', ['uses' => 'ReviewController@getData', 'as' => 'reviews.get_data']);


//====== Reports Routes =====//
Route::get('report/sales', ['uses' => 'ReportController@getSalesReport', 'as' => 'reports.sales']);
Route::get('report/students', ['uses' => 'ReportController@getStudentsReport', 'as' => 'reports.students']);

Route::get('get-course-reports-data', ['uses' => 'ReportController@getCourseData', 'as' => 'reports.get_course_data']);
Route::get('get-bundle-reports-data', ['uses' => 'ReportController@getBundleData', 'as' => 'reports.get_bundle_data']);
Route::get('get-students-reports-data', ['uses' => 'ReportController@getStudentsData', 'as' => 'reports.get_students_data']);


//====== Tax Routes =====//
Route::resource('tax', 'TaxController');
Route::get('tax/status/{id}', 'TaxController@status')->name('tax.status', 'id');

//====== Coupon Routes =====//
Route::resource('coupons', 'CouponController');
Route::get('coupons/status/{id}', 'CouponController@status')->name('coupons.status', 'id');



//==== Remove Locale FIle ====//
// Route::post('delete-locale', function () {
// \Barryvdh\TranslationManager\Models\Translation::where('locale', request('locale'))->delete();

// \Illuminate\Support\Facades\File::deleteDirectory(public_path('../resources/lang/' . request('locale')));
// })->name('delete-locale');


//==== Certificates ====//
Route::get('certificates', 'CertificateController@getCertificates')->name('certificates.index');
Route::post('certificates/generate', 'CertificateController@generateCertificate')->name('certificates.generate');
Route::get('certificates/download', ['uses' => 'CertificateController@download', 'as' => 'certificates.download']);
Route::get('certificates/top_performer', ['uses' => 'CertificateController@topPerformer', 'as' => 'certificates.top_performer']); //mqr
Route::get('certificates/tech_quiz_participant', ['uses' => 'CertificateController@techParticipant', 'as' => 'certificates.tech_quiz_participant']); //mqr
Route::get('certificates/tech_quiz_winner', ['uses' => 'CertificateController@techquizWinner', 'as' => 'certificates.tech_quiz_winner']); //mqr
//rishabh
Route::get('certificates/upload', ['uses' => 'CertificateController@uploadCertificateView', 'as' => 'certificates.uploadCertificateView']);
Route::post('certificates/uploadCertificates', ['uses' => 'CertificateController@uploadFelicitationCertificate', 'as' => 'certificates.uploadFelicitationCertificate']);
Route::get('certificates/FelicitationCertificate/{id}', ['uses' => 'CertificateController@viewFelicitationCertificate', 'as' => 'certificates.viewFelicitationCertificate']);
Route::post('certificates/getFelicitationCertificates', ['uses' => 'CertificateController@getFelicitationCertificates', 'as' => 'certificates.getFelicitationCertificates']);
Route::post('certificates/updateFelicitationCertificates', ['uses' => 'CertificateController@updateFelicitationCertificates', 'as' => 'certificates.updateFelicitationCertificates']);
Route::post('certificates/deleteFelicitationCertificates', ['uses' => 'CertificateController@deleteFelicitationCertificates', 'as' => 'certificates.deleteFelicitationCertificates']);
// iGot
Route::get('certificates/iGotCertificatedownload/{id}', ['uses' => 'CertificateController@viewdownloadiGotCertificates','as' => 'certificates.iGotCertificatedownload']);


/* Nic Certificates */
Route::post('certificates/uploadNicCertificates', ['uses' => 'CertificateController@uploadNicCertificate', 'as' => 'certificates.uploadNicCertificate']);
Route::get('certificates/NicCertificates/{id}', ['uses' => 'CertificateController@viewNicCertificate', 'as' => 'certificates.viewNicCertificate']);
Route::post('certificates/updateNicCertificates', ['uses' => 'CertificateController@updateNicCertificate', 'as' => 'certificates.updateNicCertificate']);
Route::post('certificates/deleteNicCertificates', ['uses' => 'CertificateController@deleteNicCertificate', 'as' => 'certificates.deleteNicCertificate']);


Route::get('view-certificates', 'CertificateController@viewCertificates')->name('certificates.view');

//====Peer's Completion Status====//
Route::get('peercompstatus', 'Admin\PeercompController@getpeercompstatus')->name('peercompstatus.index');
Route::get('get-peer-data', ['uses' => 'Admin\PeercompController@getData', 'as' => 'peercompstatus.get_data']);
Route::get('peercompstatus/course-ajax/{id}', ['uses' => 'Admin\PeercompController@courseFilter', 'as' => 'peercompstatus.course-ajax']);
//====Course Request====//
Route::get('courserequest', 'CourserequestController@getcourserequest')->name('courserequest.index');
Route::post('courserequest/store', 'CourserequestController@store')->name('courserequest.store');
Route::get('courserequest/category-ajax/{id}', 'CourserequestController@categoryFilter');
Route::get('courserequest/subcategory-ajax/{id}', 'CourserequestController@subcategoryFilter');
Route::get('courserequest/courses-ajax/{id}', 'CourserequestController@coursesFilter');

//====Resource List====//
// Route::get('resourceslist', 'Admin\ResourcesController@index')->name('resources.index');
// Route::get('resourceslist/submitsuggestion', 'Admin\ResourcesController@submitsuggestion')->name('resources.submitsuggestion');

// Route::get('resourceslist/pendingapproval', 'Admin\ResourcesController@pendingapproval')->name('resources.pendingapproval');

// Route::post('resourceslist/store', 'Admin\ResourcesController@store')->name('resources.store');
// Route::get('get-resources-data', ['uses' => 'Admin\ResourcesController@getData', 'as' => 'resources.get_data']);

// Route::get('get-resources-datas', ['uses' => 'Admin\ResourcesController@getDatas', 'as' => 'resources.get_datas']);

// Route::get('resourceslist/category-ajax/{id}', ['uses' => 'Admin\ResourcesController@categoryFilter', 'as' => 'resources.category-ajax']);
// Route::get('resources/unpublish/{id}', ['uses' => 'Admin\ResourcesController@unpublish', 'as' => 'resources.unpublish']);
// Route::get('resources/publish/{id}', ['uses' => 'Admin\ResourcesController@publish', 'as' => 'resources.publish']); 




//====Resource List Recommended External Resources ====//
Route::get('technical/index', 'Admin\TechnicalexpertiseController@index')->name('technical.index');
Route::get('get-technical-data', ['uses' => 'Admin\TechnicalexpertiseController@getData', 'as' => 'technical.get_data']);

Route::get('technical/submitexpertise', 'Admin\TechnicalexpertiseController@submitexpertise')->name('technical.submitexpertise');
Route::get('technical/category-ajax/{id}', ['uses' => 'Admin\TechnicalexpertiseController@categoryFilter', 'as' => 'technical.category-ajax']);
Route::get('technical/subcategory-ajax/{id}', ['uses' => 'Admin\TechnicalexpertiseController@SubcategoryFilter', 'as' => 'technical.subcategory-ajax']);
Route::post('technical/store', 'Admin\TechnicalexpertiseController@store')->name('technical.store');


Route::get('profile/submitprofile', 'Admin\TechnicalexpertiseController@submitprofile')->name('profile.submitprofile');
Route::post('profile/storeprofile', 'Admin\TechnicalexpertiseController@storeprofile')->name('profile.storeprofile');

Route::get('resourceslist', 'Admin\ResourcesController@index')->name('resources.index');
Route::get('resourceslist/table', 'Admin\ResourcesController@table')->name('resources.table');
Route::get('resourceslist/submitsuggestion', 'Admin\ResourcesController@submitsuggestion')->name('resources.submitsuggestion');
Route::get('resourceslist/tracksuggestion', 'Admin\ResourcesController@tracksuggestion')->name('resources.tracksuggestion');
Route::get('resourceslist/res-details-ajax-approved/{id}', ['uses' => 'Admin\ResourcesController@approved_status', 'as' => 'Resources.res-details-ajax-approved']);
Route::get('resourceslist/res-details-ajax-pending-status-repo-offi/{id}', ['uses' => 'Admin\ResourcesController@pending_status_rep_offi', 'as' => 'Resources.res-details-ajax-pending-status-repo-offi']);
Route::get('resourceslist/res-details-ajax-panding-status/{id}', ['uses' => 'Admin\ResourcesController@panding_status', 'as' => 'Resources.res-details-ajax-panding-status']);
Route::get('resourceslist/res-details-ajax-panding-status-hq/{id}', ['uses' => 'Admin\ResourcesController@panding_status_hq', 'as' => 'Resources.res-details-ajax-panding-status-hq']);
Route::get('resourceslist/res-details-ajax-panding-status-reject/{id}', ['uses' => 'Admin\ResourcesController@panding_status_reject', 'as' => 'Resources.res-details-ajax-panding-status-reject']);
Route::get('resourceslist/res-details-ajax-panding-status-reject-by-state/{id}', ['uses' => 'Admin\ResourcesController@panding_status_reject_state', 'as' => 'Resources.res-details-ajax-panding-status-reject-by-state']);
Route::get('resourceslist/res-details-ajax-panding-status-reject-by-hq/{id}', ['uses' => 'Admin\ResourcesController@panding_status_reject_hq', 'as' => 'Resources.res-details-ajax-panding-status-reject-by-hq']);
Route::get('resourceslist/pendingapproval', 'Admin\ResourcesController@pendingapproval')->name('resources.pendingapproval');
Route::get('resourceslist/adminpendingapproval', 'Admin\ResourcesController@adminpendingapproval')->name('resources.adminpendingapproval');
Route::post('resourceslist/store', 'Admin\ResourcesController@store')->name('resources.store');
Route::get('get-resources-data', ['uses' => 'Admin\ResourcesController@getData', 'as' => 'resources.get_data']);
Route::get('get_resources_data_publish/{id}', ['uses' => 'Admin\ResourcesController@publish_unpublish', 'as' => 'resources.get_resources_data_publish']);
Route::get('get-resources-data-unpublish/{id}', ['uses' => 'Admin\ResourcesController@unpublish__publish', 'as' => 'resources.get-resources-data-unpublish']);
Route::get('get-resources-datas', ['uses' => 'Admin\ResourcesController@getDatas', 'as' => 'resources.get_datas']);
Route::get('get-resources-admin-datas_pending', ['uses' => 'Admin\ResourcesController@get_admin_resorce_Datas', 'as' => 'resources.admin_getres_datas']);
Route::get('get-resources-admin-datas_pending_list', ['uses' => 'Admin\ResourcesController@get_admin_resorce_approved_Datas_list', 'as' => 'resources.admin_getres_datas_approved_list']);
Route::get('get-resources-admin-datas_rejected_list', ['uses' => 'Admin\ResourcesController@get_admin_resorce_rejected_Datas_list', 'as' => 'resources.admin_getres_datas_rejected_list']);

Route::get('get_resources_datas_pending', ['uses' => 'Admin\ResourcesController@getresorceDatas', 'as' => 'resources.get_resources_datas_pending']);
Route::get('get_resources_datas_pending_list', ['uses' => 'Admin\ResourcesController@get_resorce_approved_Datas_list', 'as' => 'resources.get_resources_datas_pending_list']);
Route::get('get_resources_datas_pending_list_rejected', ['uses' => 'Admin\ResourcesController@get_resorce_rejected_Datas_list', 'as' => 'resources.get_resources_datas_pending_list_rejected']);

Route::get('resourceslist/get-resources-datas_track_suggest', ['uses' => 'Admin\ResourcesController@tracksuggestion', 'as' => 'resources.getres_datas_submit_suggest']);
Route::get('resourceslist/tracksuggestionview', ['uses' => 'Admin\ResourcesController@tracksuggestionview', 'as' => 'resources.tracksuggestionview']);
Route::get('resources/statuschange/{id}', ['uses' => 'Admin\ResourcesController@statuschange', 'as' => 'resources.statuschange']);
Route::get('resources/reject/{id}', ['uses' => 'Admin\ResourcesController@reject', 'as' => 'resources.reject']);
Route::post('resources/rejectremarks', ['uses' => 'Admin\ResourcesController@reject', 'as' => 'resources.rejectremarks']);
Route::get('resourceslist/submitressuggestion', 'Admin\ResourcesController@submitressuggestion')->name('resources.submitressuggestion');
Route::get('resources/statuschangeremarks/{id}/{remarks}', ['uses' => 'Admin\ResourcesController@statuschange', 'as' => 'resources.statuschangeremarks']);
Route::get('resourceslist/res-details-ajax/{id}', ['uses' => 'Admin\ResourcesController@crtDetailsFilter', 'as' => 'Resources.res-details-ajax']);
Route::get('resourceslist/res-details-ajax-edit/{id}', ['uses' => 'Admin\ResourcesController@edit', 'as' => 'Resources.res-details-ajax-edit']);
Route::post('resourceslist/update', 'Admin\ResourcesController@update')->name('resources.update');
Route::get('resourceslist/res-details-ajax-delete/{id}', ['uses' => 'Admin\ResourcesController@delete', 'as' => 'Resources.res-details-ajax-delete']);
Route::get('resourceslist/category-ajax/{id}', ['uses' => 'Admin\ResourcesController@categoryFilter', 'as' => 'resources.category-ajax']);

Route::get('resourceslist/subcategory-ajax/{id}', ['uses' => 'Admin\ResourcesController@SubcategoryFilter', 'as' => 'resources.subcategory-ajax']);

Route::get('resources/unpublish/{id}', ['uses' => 'Admin\ResourcesController@unpublish', 'as' => 'resources.unpublish']);
Route::get('resources/publish/{id}', ['uses' => 'Admin\ResourcesController@publish', 'as' => 'resources.publish']);
Route::post('resourceslist/approvels', ['uses' => 'Admin\ResourcesController@approved', 'as' => 'resourceslist.approved']);

//====END of Resource List Recommended External Resources ====//

//=== Approval Route====//

Route::get('approvedapprovallist', 'Admin\ApprovalsController@approvedapprovallist')->name('approvals.approvedapprovallist');
Route::get('pendingapprovallist', 'Admin\ApprovalsController@pendingapprovallist')->name('approvals.pendingapprovallist');
Route::get('get-approved-data', ['uses' => 'Admin\ApprovalsController@getApprovedList', 'as' => 'approval.get_approved_data']);
Route::get('get-pending-data', ['uses' => 'Admin\ApprovalsController@getPendingList', 'as' => 'approval.get_pending_data']);
Route::get('approval/reject/{id}', ['uses' => 'Admin\ApprovalsController@reject', 'as' => 'approval.reject']);
Route::get('approval/accept/{id}', ['uses' => 'Admin\ApprovalsController@accept', 'as' => 'approval.accept']);
//==== Update Theme Routes ====//
Route::get('update-theme', 'UpdateController@index')->name('update-theme');
Route::post('update-theme', 'UpdateController@updateTheme')->name('update-files');
Route::post('list-files', 'UpdateController@listFiles')->name('list-files');
Route::get('backup', 'BackupController@index')->name('backup');
Route::get('generate-backup', 'BackupController@generateBackup')->name('generate-backup');

Route::post('backup', 'BackupController@storeBackup')->name('backup.store');

//==== Sitemap Routes =====//
// Route::get('sitemap','SitemapController@getIndex')->name('sitemap.index');
// Route::post('sitemap','SitemapController@saveSitemapConfig')->name('sitemap.config');
// Route::get('sitemap/generate','SitemapController@generateSitemap')->name('sitemap.generate');

//Manish 15072021


Route::get('state-ajax_dd/{id}/{functionalid}/{divisionid}/{designationid}', ['uses' => 'Admin\AjaxController@stateuserdd', 'as' => 'stateuserdd']);

Route::get('functionalrole-ajax_dd/{id}/{divisionid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@functionalroleuserdd', 'as' => 'functionalroleuserdd']);
Route::get('division-ajax_dd/{id}/{functionalid}/{stateid}/{designationid}', ['uses' => 'Admin\AjaxController@divisionuserdd', 'as' => 'divisionuserdd']);
Route::get('designation-ajax_dd/{id}/{functionalid}/{stateid}/{divisionid}', ['uses' => 'Admin\AjaxController@designationuserdd', 'as' => 'designationuserdd']);
Route::get('tdpcourses', [DashboardController::class, 'tdpCourseShow'])->name('tdpcourses');
Route::get('mdpcourses', [DashboardController::class, 'mdpCourseShow'])->name('mdpcourses');

Route::post('dashboard_get-dashboard-activeuser-datafilter', ['uses' => 'Admin\DashboardDataController@getActiveuserData', 'as' => 'dashboard_get-dashboard-activeuser-datafilter']);
Route::post('get-totalcourseuser-datafilter', ['uses' => 'Admin\DashboardDataController@getCoursesData', 'as' => 'get-totalcourseuser-datafilter']);


Route::get('top-ten/course-ajax/{id}/{years}/{trackid}', ['uses' => 'Admin\ReportController@courseDetailsFilter']);
//==============

Route::get('trainingYear-ajax_dd/{year}/{state}/{trackid}/{training_type}/{area}', ['uses' => 'Admin\AjaxController@TrainingVerticalFilter', 'as' => 'trainingYeardd']);
Route::get('trainingYearState-ajax_dd/{year}/{state}/{trackid}/{training_type}', ['uses' => 'Admin\AjaxController@TrainingVerticalFilterState']);

Route::get('tdp-mandatory-courses', ['uses' => 'Admin\ReportController@tdpmandatorycoursesuserdetails', 'as' => 'tdp-mandatory-courses']);

Route::get('desig-wise-tdp-mdp', ['uses' => 'Admin\ReportController@desigwisetdpmdp', 'as' => 'desig-wise-tdp-mdp']);
Route::get('niche-area', ['uses' => 'Admin\ReportController@nichearea', 'as' => 'niche-area']);
Route::get('month-wise-details', ['uses' => 'Admin\ReportController@monthwisedetails', 'as' => 'month-wise-details']);

Route::post('subcategory_niche_user_listhq', ['uses' => 'Admin\AjaxController@getHQNicheUserList', 'as' => 'subcategory_niche_user_list.get_datahq']);

Route::post('get-dashboard-niche-courses-hquser', ['uses' => 'Admin\AjaxController@getNicheCourseshqUserList', 'as' => 'subcategory_niche_courses_hquser_list.get_data']);
Route::post('get-dashboard-niche-coursesstate', ['uses' => 'Admin\AjaxController@getNicheSubCategoryCoursesstate', 'as' => 'subcategory_niche_courses.get_datastate']);
Route::post('get-dashboard-niche-coursesstatelist', ['uses' => 'Admin\AjaxController@getNicheCoursesstateUserList', 'as' => 'subcategory_niche_courses.get_datastate1']);
Route::post('dashboard_liveuser.get_data', ['uses' => 'Admin\DashboardDataController@liveuserpanindia', 'as' => 'dashboard_liveuser.get_data']);


// niche area trng
Route::post('subcategory_niche_courses_list_trng', ['uses' => 'Admin\DashboardDataController@getTotalnicheTrainingData', 'as' => 'subcategory_niche_courses_list_trng.get_data']);
Route::post('subcategory_niche_user_list_trng', ['uses' => 'Admin\AjaxController@getNicheUserListtrng', 'as' => 'subcategory_niche_user_list_trng.get_data']);

Route::post('get-dashboard-niche-user-trng', ['uses' => 'Admin\AjaxController@getNichetrngUserList', 'as' => 'get-dashboard-niche-user-trng.get_data']);



// Route::post('subcategory_niche_user_list', ['uses' => 'Admin\AjaxController@getNicheUserList', 'as' => 'subcategory_niche_user_list.get_data']);

Route::post('subcategory_niche_courses_list_trngstate.get_data', ['uses' => 'Admin\DashboardDataController@getTotalnicheTrainingDatastate', 'as' => 'subcategory_niche_courses_list_trngstate.get_data']);


Route::post('get-dashboard-niche-subcat', ['uses' => 'Admin\AjaxController@getNichesubcatDetails', 'as' => 'subcategory_niche_subcat.get_data']);
Route::post('get-dashboard-niche-subcatstate', ['uses' => 'Admin\AjaxController@getNichesubcatDetailsState', 'as' => 'subcategory_niche_subcatstate.get_data']);
Route::post('get-dashboard-niche-subcathq', ['uses' => 'Admin\AjaxController@getNichesubcatDetailshq', 'as' => 'subcategory_niche_subcathq.get_data']);
Route::post('get-dashboard-niche-coursehq', ['uses' => 'Admin\AjaxController@getNicheSubCategoryCoursehq', 'as' => 'subcategory_niche_courseshq.get_data']);


Route::post('subcategory_niche_user_list_trngstate', ['uses' => 'Admin\AjaxController@getNicheUserListtrngstate', 'as' => 'subcategory_niche_user_list_trngstate.get_data']);
Route::post('hqsubcategory_niche_courses_list_trng', ['uses' => 'Admin\DashboardDataController@getTotalnicheTrainingDatahq', 'as' => 'hqsubcategory_niche_courses_list_trng.get_data']);
Route::post('hqsubcategory_niche_user_list_trng', ['uses' => 'Admin\AjaxController@getNicheUserListtrnghq', 'as' => 'hqsubcategory_niche_user_list_trng.get_data']);


Route::post('dashboard_get-dashboard-totaluser-datafilter', ['uses' => 'Admin\DashboardDataController@getTotaluserData', 'as' => 'dashboard_dashboard_totaluser.get_datafilter']);

Route::post('dashboard_get-dashboard--state-topcourses-data', ['uses' => 'Admin\DashboardDataController@getstateTopCoursesData', 'as' => 'dashboard_dashboard_state_topcourses.get_data']);
Route::post('get-dashboard-user-state-courses-list', ['uses' => 'Admin\AjaxController@getstateUserCoursesList', 'as' => 'user_state_courses_list.get_data']);

Route::get('month', ['uses' => 'Admin\AjaxController@Months', 'as' => 'months']);

Route::post('panwebinarstotal', ['uses' => 'Admin\DashboardDataController@gettotpanwebinars', 'as' => 'panwebinarstotal.get_data']);
Route::post('panwebinarspresented', ['uses' => 'Admin\DashboardDataController@getpresentedpanwebinars', 'as' => 'panwebinarspresented.get_data']);
Route::post('panwebinarsupcoming', ['uses' => 'Admin\DashboardDataController@getupcomingpanwebinars', 'as' => 'panwebinarsupcoming.get_data']);
Route::post('toptenpresenter', ['uses' => 'Admin\DashboardDataController@gettoptenpresenter', 'as' => 'toptenpresenter.get_data']);

//Mandatory Course Page
Route::post('mandatory-enroll', [LearningController::class, 'enrollMandatoryCourses'])->name('mandatory.enroll');

// Email Report
Route::get('mdp-send-hod-reports/2024', ['uses' => 'Admin\ReportController@mdpSendHODEmpReports2024', 'as' => 'trainings.mdp-send-hod-reports.2024']);
Route::get('mdp-send-hod-reports/2025', ['uses' => 'Admin\ReportController@mdpSendHODEmpReports2025', 'as' => 'trainings.mdp-send-hod-reports.2025']);


Route::get('mdp-send-report', ['uses' => 'Admin\ReportController@mdpSendReport', 'as' => 'trainings.mdp-send-report']);
Route::get('send-mail-data/state-ajax/{userid}/{stateid}/{empcode}', ['uses' => 'Admin\ReportController@stateData', 'as' => 'peercompstatus.state-mail-data']);
Route::post('sio-mail-send', ['uses' => 'Admin\ReportController@mdpMailSend', 'as' => 'trainings.sio-mail-send']);

Route::get('mdp-send-reports/2023', ['uses' => 'Admin\ReportController@mdpSendReport2023Data', 'as' => 'trainings.mdp-send-reports.2023']);
Route::get('mdp-send-reports/2024', ['uses' => 'Admin\ReportController@mdpSendReport2024Data', 'as' => 'trainings.mdp-send-reports.2024']);
Route::get('mdp-send-reports/2025', ['uses' => 'Admin\ReportController@mdpSendReport2025Data', 'as' => 'trainings.mdp-send-reports.2025']);


Route::get('mdp-send-hod-report', ['uses' => 'Admin\ReportController@mdpSendHODEmpReport', 'as' => 'trainings.mdp-send-hod-report']);
Route::get('mdp-send-hod-reports/2023', ['uses' => 'Admin\ReportController@mdpSendHODEmpReports2023', 'as' => 'trainings.mdp-send-hod-reports.2023']);
Route::get('state-mail-reporting-data-2023/{hodempcode}', ['uses' => 'Admin\ReportController@hodReporting2023Data', 'as' => 'trainings.state-mail-reporting-data-2023']);
Route::get('state-mail-reporting-data-2024/{hodempcode}', ['uses' => 'Admin\ReportController@hodReporting2024Data', 'as' => 'trainings.state-mail-reporting-data-2024']);
Route::get('state-mail-reporting-data-2025/{hodempcode}', ['uses' => 'Admin\ReportController@hodReporting2025Data', 'as' => 'trainings.state-mail-reporting-data-2025']);

///////  Get SIO  mail report
Route::get('send-mail-data/state-user-ajax-2023/{stateid}/{hogcode}', ['uses' => 'Admin\ReportController@stateuser2023Data', 'as' => 'send-mail-data.state-user-ajax-2023']);
Route::get('send-mail-data/state-user-ajax-2024/{stateid}/{hogcode}', ['uses' => 'Admin\ReportController@stateuser2024Data', 'as' => 'send-mail-data.state-user-ajax-2024']);
Route::get('send-mail-data/state-user-ajax-2025/{stateid}/{hogcode}', ['uses' => 'Admin\ReportController@stateuser2025Data', 'as' => 'send-mail-data.state-user-ajax-2025']);

//Route::get('send-mail-reporting-data/state-ajax/{hodempcode}/{designationid}', ['uses' => 'Admin\ReportController@hodReportingData', 'as' => 'peercompstatus.state-mail-reporting-data']);
Route::post('hod-mail-send', ['uses' => 'Admin\ReportController@mdpHodMailSend', 'as' => 'trainings.hod-mail-send']);


Route::get('mdp-send-hog-report', ['uses' => 'Admin\ReportController@mdpSendHOGEmpReport', 'as' => 'trainings.mdp-send-hog-report']);
Route::get('send-mail-hog-reporting-data/state-ajax/{hogempcode}/{designationid}', ['uses' => 'Admin\ReportController@hogReportingData']);
Route::post('hog-mail-send', ['uses' => 'Admin\ReportController@mdpHogMailSend', 'as' => 'trainings.hog-mail-send']);

Route::get('getusercoursedetails', ['uses' => 'Admin\UsercoursedetailsController@coursedetails', 'as' => 'getusercoursedetails']);

Route::post('hqwebinarstotal', ['uses' => 'Admin\DashboardDataController@gettothqwebinars', 'as' => 'hqwebinarstotal.get_data']);
Route::post('hqwebinarspresented', ['uses' => 'Admin\DashboardDataController@getpresentedhqwebinars', 'as' => 'hqwebinarspresented.get_data']);
Route::post('hqwebinarsupcoming', ['uses' => 'Admin\DashboardDataController@getupcominghqwebinars', 'as' => 'hqwebinarsupcoming.get_data']);
Route::post('toptenpresenterhq', ['uses' => 'Admin\DashboardDataController@gettoptenpresenterhq', 'as' => 'toptenpresenterhq.get_data']);

Route::post('statewebinarstotal', ['uses' => 'Admin\DashboardDataController@gettotstatewebinars', 'as' => 'statewebinarstotal.get_data']);
Route::post('statewebinarspresented', ['uses' => 'Admin\DashboardDataController@getpresentedstatewebinars', 'as' => 'statewebinarspresented.get_data']);
Route::post('statewebinarsupcoming', ['uses' => 'Admin\DashboardDataController@getupcomingstatewebinars', 'as' => 'statewebinarsupcoming.get_data']);
Route::post('toptenpresenterstate', ['uses' => 'Admin\DashboardDataController@gettoptenpresenterstate', 'as' => 'toptenpresenterstate.get_data']);

Route::post('admin_dashboard_state_desigwise-courses-data', ['uses' => 'Admin\DashboardDataController@getstatedesigData', 'as' => 'admin_dashboard_dashboard_state_desigwise_courses.get_data']);
Route::post('get-dashboard-statedesig-subcat', ['uses' => 'Admin\AjaxController@getstatedesigsubcatDetails', 'as' => 'get-dashboard-statedesig-subcat.get_data']);
Route::post('get-dashboard-statedesig-courses', ['uses' => 'Admin\AjaxController@getstatedesigSubCategoryCourses', 'as' => 'get-dashboard-statedesig-courses.get_data']);
Route::post('state_dashboard_state_desigwise_courses', ['uses' => 'Admin\DashboardDataController@getstatedesigDatastate', 'as' => 'state_dashboard_state_desigwise_courses.get_data']);
Route::post('hq_desigwise_courses', ['uses' => 'Admin\DashboardDataController@getstatedesigDatahq', 'as' => 'hq_desigwise_courses.get_data']);

Route::get('send-mail-data/state-user-ajax/{stateid}/{hogcode}', ['uses' => 'Admin\ReportController@stateuserData', 'as' => 'peercompstatus.state-user-mail-data']);
Route::post('state-mail-send', ['uses' => 'Admin\ReportController@stateMailSend', 'as' => 'trainings.state-mail-send']);

////// Send sio report mail
 Route::post('state-mail-send-2023', ['uses' => 'Admin\ReportController@stateMailSend2023', 'as' => 'trainings.state-mail-send-2023']);
Route::post('state-mail-send-2024', ['uses' => 'Admin\ReportController@stateMailSend2024', 'as' => 'trainings.state-mail-send-2024']);
Route::post('state-mail-send-2025', ['uses' => 'Admin\ReportController@stateMailSend2025', 'as' => 'trainings.state-mail-send-2025']);

//////  Send hod wise report  
Route::post('hqhod-mail-send', ['uses' => 'Admin\ReportController@hqhodMailSend', 'as' => 'trainings.hqhod-mail-send']);
Route::post('hqhod-mail-send-2023', ['uses' => 'Admin\ReportController@hqhodMailSend2023', 'as' => 'trainings.hqhod-mail-send-2023']);
Route::post('hqhod-mail-send-2024', ['uses' => 'Admin\ReportController@hqhodMailSend2024', 'as' => 'trainings.hqhod-mail-send-2024']);
Route::post('hqhod-mail-send-2025', ['uses' => 'Admin\ReportController@hqhodMailSend2025', 'as' => 'trainings.hqhod-mail-send-2025']);

Route::get('send-mail-reporting-data/state-ajax/{hodempcode}', ['uses' => 'Admin\ReportController@hodReportingData', 'as' => 'peercompstatus.state-mail-reporting-data']);
//-----21102021 reports -----

Route::get('statewise-summery', ['uses' => 'Admin\ReportController@stateSummerycompandprogress', 'as' => 'trainings.statewise-summery']);
Route::post('statewise-summerys', ['uses' => 'Admin\ReportController@stateSummerycompandprogressajaxcall', 'as' => 'trainings.statewise-summerys']);

Route::post('statewise-summerysajax', ['uses' => 'Admin\ReportController@statewiseSummerysonyearchange', 'as' => 'trainings.statewise-summerysajax']);

Route::get('desig-sosb-scb', ['uses' => 'Admin\ReportController@des_sosb_scb', 'as' => 'desig-sosb-scb']);
Route::get('desig-stA-stB', ['uses' => 'Admin\ReportController@des_stA_stB', 'as' => 'desig-stA-stB']);
Route::get('desig-scientist-C-and-scientist-D', ['uses' => 'Admin\ReportController@des_scC_scD', 'as' => 'desig-scientist-C-and-scientist-D']);

Route::get('desig-scientist-E-and-scientist-F', ['uses' => 'Admin\ReportController@des_scE_scF', 'as' => 'desig-scientist-E-and-scientist-F']);
Route::get('top-ten-performer', ['uses' => 'Admin\ReportController@topTenPerformer', 'as' => 'trainings.top-ten-performer']);
Route::post('top-ten-performers', ['uses' => 'Admin\ReportController@topTenPerformers', 'as' => 'trainings.top-ten-performers']);

Route::get('course-details-tdp/{id}/{years}/{trackid}', ['uses' => 'Admin\ReportController@mandatorycourseDetailsFilter', 'as' => 'course-details-tdp']);

Route::get('employeecoursedetailsforsubordinate', ['uses' => 'Admin\ReportController@subordinatereport', 'as' => 'employeecoursedetailsforsubordinate']);
Route::get('get-course-data', ['uses' => 'Admin\ReportController@getDataUpcoming', 'as' => 'course.get_data']);

//----- 29112021 reports  -----

//================RESET Lesson ATTEMPTS ROUTES ==========================// -Rishabh 21/10/2021
//====================General User Routes ==================================//
Route::get('resetAttemptsGeneralUser', ['uses' => 'ResetController@resetAttemptsViewGeneralUser', 'as' => 'resetAttemptsViewGeneralUser']);
Route::post('getCoursesGeneralUser', ['uses' => 'ResetController@getCoursesGeneralUser', 'as' => 'getCoursesGeneralUser']);
Route::post('getLessonsGeneralUser', ['uses' => 'ResetController@getLessonsGeneralUser', 'as' => 'getLessonsGeneralUser']);
Route::post('resetLessonAttemptsGeneralUser', ['uses' => 'ResetController@resetAttemptsControllerGeneralUser', 'as' => 'resetLessonAttemptsGeneralUser']);
//=========================Reset Routes End ========================================//




// manish inactiveusers email start
Route::get('Inactive-state-emp-send-report', ['uses' => 'Admin\ReportController@InactiveStateEmpSendReport', 'as' => 'Inactive-state-emp-send-report']);
Route::get('send-mail-data/state-inactiveuser-ajax/{stateid}/{hogcode}', ['uses' => 'Admin\ReportController@stateinactiveuserData', 'as' => 'send-mail-data/state-inactiveuser-ajax']);

Route::post('state-inactiveemp-mail-send', ['uses' => 'Admin\ReportController@stateinactiveempMailSend', 'as' => 'state-inactiveemp-mail-send']);




Route::get('inactive-emp-hq-hod-report', ['uses' => 'Admin\ReportController@inactivehqHODEmpReport', 'as' => 'inactive-emp-hq-hod-report']);
Route::get('send-inactive-emp-mail-data/state-ajax/{hodempcode}', ['uses' => 'Admin\ReportController@hodInactiveEmpData', 'as' => 'send-inactive-emp-mail-data']);

Route::post('hqhod-inactive-emp-send', ['uses' => 'Admin\ReportController@hqhodinactiveempmail', 'as' => 'hqhod-inactive-emp-send']);
// manish inactiveusers email stop

Route::get('state-designation-wise', ['uses' => 'Admin\ReportController@statedesigwiseperformance', 'as' => 'state-designation-wise']);
Route::get('state-designation-wise-ajax', ['uses' => 'Admin\ReportController@statedesigwiseperformanceajax', 'as' => 'state-designation-wise-ajax']);


Route::get('state-rangewise-details', ['uses' => 'Admin\ReportController@stateWiseCourseBreakup', 'as' => 'state-rangewise-details']);
Route::post('state-rangewise-details-list', ['uses' => 'Admin\ReportController@stateWiseCourseBreakupdetails', 'as' => 'state-rangewise-details-list']);

Route::get('peer-index-report', ['uses' => 'Admin\ReportController@stateindex', 'as' => 'peer-index-report']);
Route::post('peer-index-reports', ['uses' => 'Admin\ReportController@stateindexdata', 'as' => 'peer-index-reports']);

Route::get('check-maxapproval-ajax', ['uses' => 'Admin\TrainingController@checkmaxapprovalajax', 'as' => 'trainings.check-maxapproval-ajax']);

//internship 

// ------does not exist----//

// Route::post('register', ['uses' => 'Backend\InternshipController@store', 'as' => 'register']);
// Route::get('internshipdashboard', ['uses' => 'Backend\InternshipController@dashboardView', 'as' => 'internshipdashboard']);
// Route::get('internshiplist', ['uses' => 'Admin\InternshipController@training_list', 'as' => 'internshiplist']);

Route::get('internship_request_approval', ['uses' => 'Admin\InternshipStatusController@request_approval', 'as' => 'internship_request_approval']);

Route::post('internship_request_approval-list', ['uses' => 'Admin\InternshipStatusController@request_approvalDetails', 'as' => 'internship_request_approval-list']);

Route::post('approvedbydivhead', ['uses' => 'Admin\InternshipStatusController@approvedbydivhead', 'as' => 'approvedbydivhead']);
//admin

Route::get('internship_admin_approval', ['uses' => 'Admin\InternshipStatusController@admin_approval', 'as' => 'internship_admin_approval']);
Route::post('internship_admin_approval-list', ['uses' => 'Admin\InternshipStatusController@admin_approvalDetails', 'as' => 'internship_admin_approval-list']);
Route::post('approvedbyadmin', ['uses' => 'Admin\InternshipStatusController@approvedbyadmin', 'as' => 'approvedbyadmin']);
Route::post('rejectdbyadmin', ['uses' => 'Admin\InternshipStatusController@rejectdbyadmin', 'as' => 'rejectdbyadmin']);
Route::get('reference-details/{id}', ['uses' => 'Admin\InternshipStatusController@referencedetailsDetailsFilter', 'as' => 'reference-details']);

Route::get('internship_request_alluser', ['uses' => 'Admin\InternshipStatusController@request_approval_admin', 'as' => 'internship_request_alluser']);
Route::post('internship_request_alluser-list', ['uses' => 'Admin\InternshipStatusController@request_approval_admin_details', 'as' => 'internship_request_alluser-list']);
Route::post('forward-to-divhead', ['uses' => 'Admin\InternshipStatusController@forwardtodivhead', 'as' => 'forward-to-divhead']);

Route::post('notforwarded', ['uses' => 'Admin\InternshipStatusController@notforwarded', 'as' => 'notforwarded']);
Route::get('viewfileadmin', ['uses' => 'Admin\InternshipStatusController@viewfile', 'as' => 'viewfileadmin']);
// ------does not exist----//

// Route::get('viewimageadmin', ['uses' => 'Admin\InternshipController@viewimage', 'as' => 'viewimageadmin']);
Route::get('viewbankdetails', ['uses' => 'Admin\InternshipStatusController@viewbankfile', 'as' => 'viewbankdetails']);

Route::post('revertforbankdetails', ['uses' => 'Admin\InternshipStatusController@revertforbankdetails', 'as' => 'revertforbankdetails']);


Route::get('internship-mailer-projectguide', ['uses' => 'Admin\InternshipStatusController@mailerforprojecthead', 'as' => 'internship-mailer-projectguide']);
Route::post('internship-mailer-projectguide-data', ['uses' => 'Admin\InternshipStatusController@projectheaddata', 'as' => 'internship-mailer-projectguide-data']);
Route::post('maildivhead', ['uses' => 'Admin\InternshipStatusController@maildivhead', 'as' => 'maildivhead']);

Route::get('projectheadmail', ['uses' => 'Admin\InternshipStatusController@projectheadmail', 'as' => 'projectheadmail']);


Route::get('pfms-details', ['uses' => 'Admin\InternshipStatusController@pfmsdetail', 'as' => 'pfms-details']);
Route::post('pfms-details-data', ['uses' => 'Admin\InternshipStatusController@pfmsdetaildata', 'as' => 'pfms-details-data']);
Route::get('viewpfms', ['uses' => 'Admin\InternshipStatusController@viewpfms', 'as' => 'viewpfms']);


Route::get('internshipuserdetails', ['uses' => 'Admin\InternshipStatusController@internshipuserdetails', 'as' => 'internshipuserdetails']);
Route::post('internshipuserdetails_data', ['uses' => 'Admin\InternshipStatusController@internshipuserdetailsdata', 'as' => 'internshipuserdetails_data']);
Route::post('forwardtodivisionhead', ['uses' => 'Admin\InternshipStatusController@forwardtodivisionhead', 'as' => 'forwardtodivisionhead']);
Route::get('addpreferences', ['uses' => 'Admin\InternshipStatusController@addpreferences', 'as' => 'internship.addpreferences']);
Route::get('prefstateajax', ['uses' => 'Admin\InternshipStatusController@prefstateajax', 'as' => 'prefstateajax']);


Route::post('internship/addmoreprefences', ['uses' => 'Admin\InternshipStatusController@addmoreprefences', 'as' => 'internship.addmoreprefences']);

Route::get('reference-details/{id}', ['uses' => 'Admin\InternshipStatusController@referencedetailsDetailsFilter', 'as' => 'reference-details']);

Route::post('rejectlist', ['uses' => 'Admin\InternshipStatusController@rejectlist', 'as' => 'rejectlist']);

Route::post('rejectedlist', ['uses' => 'Admin\InternshipStatusController@rejectedlist', 'as' => 'rejectedlist']);

Route::post('pfmsaction', ['uses' => 'Admin\InternshipStatusController@pfmsaction', 'as' => 'pfmsaction']);
Route::post('pfmsreject', ['uses' => 'Admin\InternshipStatusController@pfmsreject', 'as' => 'pfmsreject']);

Route::group(['middleware' => 'role:dg'], function () {
	// --------------DgdashboardController ---------------- //
	Route::get('dgdashboard', ['uses' => 'Admin\DgdashboardController@dashboard', 'as' => 'dgdashboard']);
	Route::post('dgdashboard', 'Admin\DgdashboardController@dashboard');
	Route::post('traineduserdetails', ['uses' => 'Admin\DgdashboardController@traineduserdetails', 'as' => 'traineduserdetails.get_data']);
	Route::post('traineduserdetails-elearning', ['uses' => 'Admin\DgdashboardController@traineduserdetails_elearning', 'as' => 'traineduserdetails-elearning.get_data']);
	Route::post('traineduserdetails-total-trainings', ['uses' => 'Admin\DgdashboardController@traineduserdetails_total_trainings', 'as' => 'traineduserdetails-total-trainings.get_data']);
	Route::post('traineduserdetails-state-trainings', ['uses' => 'Admin\DgdashboardController@traineduserdetails_state_trainings', 'as' => 'traineduserdetails-state-trainings.get_data']);
	Route::post('traineduser_subdetails', ['uses' => 'Admin\DgdashboardController@trainedusersubdetails', 'as' => 'traineduser_subdetails.get_data']);
	Route::post('traineduser_subdetails_classroom', ['uses' => 'Admin\DgdashboardController@trainedusersubdetails_classroom', 'as' => 'traineduser_subdetails_classroom.get_data']);
	Route::post('traineduser_subdetails_elearning1', ['uses' => 'Admin\DgdashboardController@trainedusersubdetails_elearning1', 'as' => 'traineduser_subdetails_elearning1.get_data']);
	Route::post('traineduser_subdetails_elearning', ['uses' => 'Admin\DgdashboardController@trainedusersubdetails_elearning', 'as' => 'traineduser_subdetails_elearning.get_data']);
	Route::post('trainingconducted', ['uses' => 'Admin\DgdashboardController@trainingconducted', 'as' => 'trainingconducted.get_data']);
	Route::post('traineduserdetail_both_elearning_and_classroom', ['uses' => 'Admin\DgdashboardController@both_elearning_and_classroom_trainings', 'as' => 'traineduserdetail_both_elearning_and_classroom.get_data']);
	//--------------------End DgdashboardController -------------//
});

Route::group(['middleware' => GateAllows::class . ':is-user-can-sio'], function () {
	Route::get('state-wise-e-learning-course-completion-status-search', ['uses' => 'Admin\StateELearningReportController@StateELearningListReport', 'as' => 'state-wise-e-learning-course-completion-status-search']);
	Route::get('getCategory', ['uses' => 'Admin\StateELearningReportController@getCategory', 'as' => 'getCategory']);
	Route::get('getSubCategory/{category_id}/{track_id}', ['uses' => 'Admin\StateELearningReportController@getSubCategory', 'as' => 'getSubCategory']);
	Route::get('state-wise-e-learning-course-completion-status-listajax/{from_date?}/{to_date?}/{track_id?}/{category_id?}/{sub_category_id?}/{state_id?}', ['uses' => 'Admin\StateELearningReportController@completedCourseStateELearningListAjax', 'as' => 'state-wise-e-learning-course-completion-status-listajax']);

	Route::get('not-attendees-search', ['uses' => 'Admin\TrainingNotAttendeesController@trainingNotAttendedList', 'as' => 'not-attendees-search']);
	Route::post('training-not-attended-list', ['uses' => 'Admin\TrainingNotAttendeesController@trainingNotAttendedListAjax', 'as' => 'training-not-attended-list']);
	//Route::get('training-not-attended-list/{crtid}/{track_id}/{category_id}/{designfunct}/{designfunctid}/{state_id}', ['uses' => 'Admin\TrainingNotAttendeesController@trainingNotAttendedListAjax', 'as' => 'training-not-attended-list']);
	Route::get('all-category/{training_from}/{training_to}', ['uses' => 'Admin\TrainingNotAttendeesController@allCategory', 'as' => 'all-category']);
	// Route::get('all-track', ['uses' => 'Admin\TrainingNotAttendeesController@alltrack', 'as' => 'all-track']);
	Route::get('all-designation/{training_from}/{training_to}', ['uses' => 'Admin\TrainingNotAttendeesController@allDesignation', 'as' => 'all-designation']);
	Route::get('trainingallCategory/{catid}/{training_from}/{training_to}/{trackid}', ['uses' => 'Admin\TrainingNotAttendeesController@trainingallCategory', 'as' => 'trainingallCategory']);

	Route::get('attendees-state-users-list', ['uses' => 'Admin\TrainingReportController@trainingAttendedStateUserList', 'as' => 'attendees-state-users-list']);
	Route::post('attendees-state-users-listajax', ['uses' => 'Admin\TrainingReportController@trainingAttendedStateUserListAjax', 'as' => 'attendees-state-users-listajax']);

	Route::get('nomination-attendees-state-users-list', ['uses' => 'Admin\TrainingReportController@nominationtrainingAttendedStateUserList', 'as' => 'nomination-attendees-state-users-list']);
	Route::post('nomination-attendees-state-users-listajax', ['uses' => 'Admin\TrainingReportController@nominationtrainingAttendedStateUserListAjax', 'as' => 'nomination-attendees-state-users-listajax']);

	Route::get('nomination-status-visibility', ['uses' => 'Admin\TrainingReportController@nomination_status_visibility', 'as' => 'trainings.nomination-status-visibility']);
	Route::get('approved_training_visibility_ajax', ['uses' => 'Admin\TrainingReportController@approved_training_visibility_ajax', 'as' => 'trainings.approved_training_visibility_ajax']);
});

//Webinar Email send 
Route::get('webinar-email-hog-hq', ['uses' => 'Admin\ReportController@webinarHOGEmail', 'as' => 'webinar-email-hog-hq']);
Route::post('webinar-hqhog-mail-send', ['uses' => 'Admin\ReportController@webinarhqhogMailSend', 'as' => 'webinars.webinar-hqhog-mail-send']);

Route::get('send-mail-webinar-data/hq-ajax/{hogempcode}', ['uses' => 'Admin\ReportController@hogwebinarData', 'as' => 'webinar.send-mail-webinar-data']);

Route::get('webinar-email-sio', ['uses' => 'Admin\ReportController@webinarStateHOGEmail', 'as' => 'webinar-email-sio']);

Route::post('webinar-statehog-mail-send', ['uses' => 'Admin\ReportController@webinarstatehogMailSend', 'as' => 'webinars.webinar-statehog-mail-send']);

Route::get('send-state-mail-webinar-data/hq-ajax/{empcode}', ['uses' => 'Admin\ReportController@statehogwebinarData', 'as' => 'webinar.send-state-mail-webinar-data']);
Route::get('settings/faq', ['uses' => 'Admin\ConfigController@faq'])->name('faq');
Route::get('settings/contactus', ['uses' => 'Admin\ConfigController@contactUs'])->name('contactus');

Route::get('curriculumView/{curriculumDoc}', ['uses' => 'Admin\TrainingCurriculumController@getcurriculumfile', 'as' => 'curriculumView']);
