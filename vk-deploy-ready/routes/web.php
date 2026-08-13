<?php

use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Str;
// start For maintance code Arun Singh 17-02-2023 : Please donot comment any other routes
/*

*/
//End For maintance code Arun Singh 17-02-2023

Route::get('/user/crt/apply/{crt_id}', 'Frontend\HomeController@trainingApply');
Route::post('user/crt_otp_apply', [HomeController::class, 'CrtOtpApply'])->name('user.crt_otp_apply');
Route::post('user/crt_apply', [HomeController::class, 'particularCrtApply'])->name('user.crt_apply');


//Route::get('/',function(){return view ('frontend.maintenance.blade.php');});

Route::get('/getusercoursedetails', ['uses' => 'Backend\Admin\UsercoursedetailsController@coursedetails', 'as' => 'getusercoursedetails']);

Route::get('/getusercoursedetails2022', ['uses' => 'Backend\Admin\UsercoursedetailsController@coursedetails2022', 'as' => 'getusercoursedetails2022']);

// does not exist prevents route caching use single action controller
// Route::get('/lara-version', function() {
//     $laravel = app();
//     echo $version = $laravel::VERSION;;
// });

// Route::get('/clear-cache', function() {
//     Artisan::call('cache:clear');
//     return "Cache is cleared";
// });
/*
 * Global Routes
 * Routes that are used between both frontend and backend.
 */

// Switch between the included languages
//Route::get('lang/{lang}', [LanguageController::class, 'swap']);
Route::get('lang/{lang}', 'LanguageController@swap')->name('lang');

 
// Route::get('/sitemap-' .Str::slug( config('app.name') ) . '/{file?}', 'SitemapController@index');
 

// ------does not exist----//

/* Digital India Internship Routes */

// Route::get('internship', ['uses' => 'Backend\InternshipController@getregistraion', 'as' => 'internship']);
// Route::get('intlogout', ['uses' => 'Backend\InternshipController@intlogout', 'as' => 'intlogout']);



// Route::post('internship_email_otp', 'Backend\InternshipController@sendEmailOTP')->name('internship.email_otp');
// Route::post('internship_mobile_otp', 'Backend\InternshipController@sendMobileOTP')->name('internship.mobile_otp');

// Route::post('InternshipRegister', 'Backend\InternshipController@register')->name('internship.register');
// Route::post('internshipuserlogin', ['uses' => 'Backend\InternshipController@authenticate', 'as' => 'internshipuserlogin']); 


// Route::post('verifyotp', ['uses' => 'Backend\InternshipController@verifyotp', 'as' => 'verifyotp']);
// Route::post('mobileotpcheck', ['uses' => 'Backend\InternshipController@mobileotpcheck', 'as' => 'mobileotpcheck']);
// Route::post('emailotpcheck', ['uses' => 'Backend\InternshipController@emailotpcheck', 'as' => 'emailotpcheck']);
// Route::get('dublicateemailcheck/{id}', ['uses' => 'Backend\InternshipController@dublicateemailcheck', 'as' => 'dublicateemailcheck']);

/* Digital India Internship Forgot password*/
// Route::get('forget-password', ['uses' =>'Backend\ForgotPasswordController@showForgetPasswordForm', 'as' => 'forget.password.get']);
// Route::post('forget-password', ['uses' =>'Backend\ForgotPasswordController@submitForgetPasswordForm', 'as' => 'forget.password.post']);
// Route::get('reset-password/{token}', ['uses' =>'Backend\ForgotPasswordController@showResetPasswordForm', 'as' => 'reset.password.get']);
// Route::post('reset-password', ['uses' =>'Backend\ForgotPasswordController@submitResetPasswordForm', 'as' => 'reset.password.post']);
// Route::get('forget-passwordmsg', ['uses' =>'Backend\ForgotPasswordController@ForgetPasswordFormmsg', 'as' => 'forget-passwordmsg']);


/* Digital India Internship Authenticated Routes */
// Route::prefix('internship')->middleware('auth:internship_users')->group(function() {
    // Route::get('internshipdashboard', ['uses' => 'Backend\InternshipController@dashboardView', 'as' => 'internship.dashboard']);
    // Route::post('alldetails', ['uses' => 'Backend\InternshipController@alldetails', 'as' => 'alldetails']);
    // Route::get('districtwrtstate/{id}', ['uses' => 'Backend\InternshipController@districtdata', 'as' => 'districtwrtstate']);
    // Route::get('internshipstep2', ['uses' => 'Backend\InternshipController@dashboardViewstep2', 'as' => 'internship.step2']);
    // Route::post('alldetailsstep2', ['uses' => 'Backend\InternshipController@alldetailsstep2', 'as' => 'alldetailsstep2']);
    // Route::get('internshipstep3', ['uses' => 'Backend\InternshipController@dashboardViewstep3', 'as' => 'internship.step3']);
    // Route::post('alldetailsstep3', ['uses' => 'Backend\InternshipController@alldetailsstep3', 'as' => 'alldetailsstep3']);

    // Route::get('internshipstep4', ['uses' => 'Backend\InternshipController@dashboardViewstep4', 'as' => 'internship.step4']);
    // Route::post('alldetailsstep4', ['uses' => 'Backend\InternshipController@alldetailsstep4', 'as' => 'alldetailsstep4']);

    // Route::get('viewdetails', ['uses' => 'Backend\InternshipController@viewdetails', 'as' => 'internship.viewdetails']);
    // Route::post('bankdetails', ['uses' => 'Backend\InternshipController@bankdetails', 'as' => 'bankdetails']);

  
	// Route::post('finalsubmit', 'Backend\InternshipController@finalsubmit')->name('internship.finalsubmit');
	// Route::post('userdetails', 'Backend\InternshipController@userdetails')->name('internship.userdetails');
	// Route::get('prefencesstate/{id}', ['uses' => 'Backend\InternshipController@prefnamedata', 'as' => 'prefencesstate']);
    // Route::get('passingyear/{id}', 'Backend\InternshipController@passingyear')->name('internship.passingyear');

    // Route::get('dashboardview', ['uses' => 'Backend\InternshipController@dashboardviewdetails', 'as' => 'internship.dashboardview']);
    // Route::get('track', ['uses' => 'Backend\InternshipController@track', 'as' => 'internship.track']);

    // Route::get('viewfile', ['uses' => 'Backend\InternshipController@viewfile', 'as' => 'viewfile']);
    // Route::get('viewimage', ['uses' => 'Backend\InternshipController@viewimage', 'as' => 'viewimage']);
    //closure route
    // Route::get('contact-us', function(){
    //     return view('backend.internship.contact-us');
    // })->name('contactusInternship');
	
	// Route::get('viewpdffile', ['uses' => 'Backend\InternshipController@viewpdffile', 'as' => 'viewpdffile']);
    // Route::get('viewofferletter', ['uses' => 'Backend\InternshipController@viewofferletter', 'as' => 'viewofferletter']);
	// Route::get('viewconfirmation', ['uses' => 'Backend\InternshipController@viewconfirmation', 'as' => 'viewconfirmation']);
	// Route::post('pfmsform', ['uses' => 'Backend\InternshipController@pfmsform', 'as' => 'pfmsform']);
    // Route::get('viewpfms', ['uses' => 'Backend\InternshipController@viewpfms', 'as' => 'viewpfms']);
// });

/*
 * Frontend Routes
 * Namespaces indicate folder structure
 */
Route::group(['namespace' => 'Frontend', 'as' => 'frontend.'], function () {
    include_route_files(__DIR__ . '/frontend/');
});

/*
 * Backend Routes
 * Namespaces indicate folder structure
 */
/* author:tarun garg date:01-10-2020 */
Route::group(['namespace' => 'Backend', 'prefix' => 'user', 'as' => 'admin.', 'middleware' => ['admin','singlesess']], function () {
    /*
     * These routes need view-backend permission
     * (good if you want to allow more than one group in the backend,
     * then limit the backend features by different roles or permissions)
     *
     * Note: Administrator has all permissions so you do not have to specify the administrator role everywhere.
     * These routes can not be hit if the password is expired
     */
    include_route_files(__DIR__ . '/backend/');
});
/* author:tarun garg date:01-10-2020 */

Route::get('parichay-login', 'Frontend\HomeController@loginUrl')->name('parichay-login');

Route::get('sendemail', 'Frontend\HomeController@sendemail')->name('sendemail');

Route::get('newhomepage', 'Frontend\HomeController@newhomepage')->name('newhomepage');

Route::get('newhomepage1', 'Frontend\HomeController@newhomepage1')->name('newhomepage1');

//------------------ does not exist --------------------//
// Route::get('certificates', 'CertificateController@getCertificates')->name('certificates.index');
// Route::post('certificates/generate', 'CertificateController@generateCertificate')->name('certificates.generate');

Route::get('category/{category}/blogs', 'BlogController@getByCategory')->name('blogs.category');
Route::get('tag/{tag}/blogs', 'BlogController@getByTag')->name('blogs.tag');
Route::get('blog/{slug?}', 'BlogController@getIndex')->name('blogs.index');
Route::post('blog/{id}/comment', 'BlogController@storeComment')->name('blogs.comment');
Route::get('blog/comment/delete/{id}', 'BlogController@deleteComment')->name('blogs.comment.delete');

Route::get('teachers', 'Frontend\HomeController@getTeachers')->name('teachers.index');
Route::get('teachers/{id}/show', 'Frontend\HomeController@showTeacher')->name('teachers.show');

 
Route::get('trendcourse', 'Frontend\HomeController@trendcourse')->name('trendcourse');
Route::get('pilofselflearning', 'Frontend\HomeController@pilofselflearning')->name('pilofselflearning');
Route::get('beneficiaries', 'Frontend\HomeController@beneficiaries')->name('beneficiaries');
Route::get('beneficiaries/beneficiaries-ajax', 'Frontend\HomeController@beneficiaries_ajax')->name('beneficiaries_ajax');
Route::get('analytics', 'Frontend\HomeController@analytics')->name('analytics');
Route::get('designationid/{id}', 'Frontend\HomeController@designationid')->name('designationid');
Route::get('training_charts/{charttype}/{id}/{designationid}', 'Frontend\HomeController@training_charts')->name('training_charts');

Route::get('visitorcount', 'Frontend\HomeController@visitorcount')->name('visitorcount');
//change password /////////////////////////
Route::get('/change-password', ['uses' =>'Frontend\HomeController@changePassword', 'as'=>'change-password']);

//============Course Routes=================//
Route::get('courses', ['uses' => 'CoursesController@all', 'as' => 'courses.all']);
Route::get('course/{slug}', ['uses' => 'CoursesController@show', 'as' => 'courses.show']);
Route::get('course-preview/{slug}', ['uses' => 'CoursesController@coursePreview', 'as' => 'courses.coursePreview']);
//Route::post('course/payment', ['uses' => 'CoursesController@payment', 'as' => 'courses.payment']);
Route::post('course/{course_id}/rating', ['uses' => 'CoursesController@rating', 'as' => 'courses.rating']);
Route::get('category/{category}/courses', ['uses' => 'CoursesController@getByCategory', 'as' => 'courses.category']);
Route::post('courses/{id}/review', ['uses' => 'CoursesController@addReview', 'as' => 'courses.review']);
Route::get('courses/review/{id}/edit', ['uses' => 'CoursesController@editReview', 'as' => 'courses.review.edit']);
Route::post('courses/review/{id}/edit', ['uses' => 'CoursesController@updateReview', 'as' => 'courses.review.update']);
Route::get('courses/review/{id}/delete', ['uses' => 'CoursesController@deleteReview', 'as' => 'courses.review.delete']);
Route::get('/searchCoursebycat/{id}', ['uses' =>'CoursesController@searchCoursebycat', 'as'=>'searchCoursebycat']);
Route::get('/searchCoursebylevel/{id}', ['uses' =>'CoursesController@searchCoursebylevel', 'as'=>'searchCoursebylevel']);
Route::get('/searchCoursebyrate/{id}', ['uses' =>'CoursesController@searchCoursebyrate', 'as'=>'searchCoursebyrate']);
Route::get('/searchcategory/{id}', ['uses' =>'CoursesController@searchcategory', 'as'=>'searchcategory']);
Route::get('/searchsubcategory/{id}', ['uses' =>'CoursesController@searchsubcategory', 'as'=>'searchsubcategory']);

//===========================Footer Quicklinks===============================//
Route::get('/aboutus', ['uses' =>'CoursesController@aboutus', 'as'=>'aboutus']);
Route::get('/contactus', ['uses' =>'CoursesController@contactus', 'as'=>'contactus']);

Route::get('/training-calendar', ['uses' =>'FinancialyearCalendarController@financialyear', 'as'=>'training-calendar']);
Route::get('/gettrainingcalendar', ['uses' =>'FinancialyearCalendarController@gettrainingcalendar', 'as'=>'gettrainingcalendar']);
Route::post('/get-training-title-data', ['uses' =>'FinancialyearCalendarController@getTrainingTitleData', 'as'=>'get-training-title-data']);
Route::post('/trainingcalendar', ['uses' =>'FinancialyearCalendarController@trainingcalendardata', 'as'=>'trainingcalendar']);

/////  New Calender Code 
Route::get('/gettrainingcalendardata', ['uses' =>'FinancialyearCalendarController@gettrainingcalendardata', 'as'=>'gettrainingcalendardata']);
Route::post('/getalltrainingcalendardata', ['uses' =>'FinancialyearCalendarController@getalltrainingcalendardata', 'as'=>'getalltrainingcalendardata']);
Route::get('get-curriculum/{curriculum}', ['uses' => 'FinancialyearCalendarController@getCurriculumDoc', 'as' =>'curriculum.view']);

// Route::get('/training-calendar', ['uses' =>'FinancialyearController@financialyear', 'as'=>'training-calendar']);
// Route::get('/gettrainingcalendar', ['uses' =>'FinancialyearController@gettrainingcalendar', 'as'=>'gettrainingcalendar']);
// Route::post('/get-training-title-data', ['uses' =>'FinancialyearController@getTrainingTitleData', 'as'=>'get-training-title-data']);
// Route::post('/trainingcalendar', ['uses' =>'FinancialyearController@trainingcalendardata', 'as'=>'trainingcalendar']);

// /////  New Calender Code 
// Route::get('/gettrainingcalendardata', ['uses' =>'FinancialyearController@gettrainingcalendardata', 'as'=>'gettrainingcalendardata']);
// Route::get('/getalltrainingcalendardata', ['uses' =>'FinancialyearController@getalltrainingcalendardata', 'as'=>'getalltrainingcalendardata']);

Route::get('/support', ['uses' =>'CoursesController@support', 'as'=>'support']);
Route::get('/email-test', ['uses' =>'CoursesController@emailTest', 'as'=>'email-test']);
Route::get('/sendemail', ['uses' =>'CoursesController@sendemail', 'as'=>'sendemail']);
//==========================Footer Importantlinks========================//
Route::get('/privacy', ['uses' =>'CoursesController@privacypolicy', 'as'=>'privacy']);
Route::get('/terms', ['uses' =>'CoursesController@terms', 'as'=>'terms']);
Route::get('/disclaimer', ['uses' =>'CoursesController@disclaimer', 'as'=>'disclaimer']);
Route::get('/sitemap', ['uses' =>'CoursesController@sitemap', 'as'=>'sitemap']);

// New - Dashboard
Route::get('/new-dashboard', ['uses' =>'FinancialyearCalendarController@newDashboard', 'as'=>'new-dashboard']);
//Route::get('/new-dashboard', ['uses' =>'FinancialyearController@newDashboard', 'as'=>'new-dashboard']);


//============Bundle Routes=================//
Route::get('bundles', ['uses' => 'BundlesController@all', 'as' => 'bundles.all']);
Route::get('bundle/{slug}', ['uses' => 'BundlesController@show', 'as' => 'bundles.show']);
//Route::post('course/payment', ['uses' => 'CoursesController@payment', 'as' => 'courses.payment']);
Route::post('bundle/{bundle_id}/rating', ['uses' => 'BundlesController@rating', 'as' => 'bundles.rating']);
Route::get('category/{category}/bundles', ['uses' => 'BundlesController@getByCategory', 'as' => 'bundles.category']);
Route::post('bundles/{id}/review', ['uses' => 'BundlesController@addReview', 'as' => 'bundles.review']);
Route::get('bundles/review/{id}/edit', ['uses' => 'BundlesController@editReview', 'as' => 'bundles.review.edit']);
Route::post('bundles/review/{id}/edit', ['uses' => 'BundlesController@updateReview', 'as' => 'bundles.review.update']);
Route::get('bundles/review/{id}/delete', ['uses' => 'BundlesController@deleteReview', 'as' => 'bundles.review.delete']);

 
Route::group(['middleware' => 'auth'], function () {
    Route::get('lesson/{course_id}/{slug}/', ['uses' => 'LessonsController@show', 'as' => 'lessons.show']);
    Route::get('lesson-preview/{course_id}/{slug}/', ['uses' => 'LessonsController@lessonPreview', 'as' => 'lessons-preview.lessonPreview']);
    Route::post('lesson/{slug}/test', ['uses' => 'LessonsController@test', 'as' => 'lessons.test']);
    Route::post('lesson/{slug}/retest', ['uses' => 'LessonsController@retest', 'as' => 'lessons.retest']);
    Route::post('video/progress', 'LessonsController@videoProgress')->name('update.videos.progress');
    Route::post('lesson/progress', 'LessonsController@courseProgress')->name('update.course.progress');
});

Route::get('/search', [HomeController::class, 'searchCourse'])->name('search');
Route::get('/search-course', [HomeController::class, 'searchCourse'])->name('search-course');
Route::get('/search-bundle', [HomeController::class, 'searchBundle'])->name('search-bundle');
Route::get('/search-blog', [HomeController::class, 'searchBlog'])->name('blogs.search');


Route::get('/faqs', 'Frontend\HomeController@getFaqs')->name('faqs');

 
/*=============== Theme blades routes ends ===================*/


Route::get('contact', 'Frontend\ContactController@index')->name('contact');
Route::post('contact/send', 'Frontend\ContactController@send')->name('contact.send');
Route::get('coursedetail/{id}', 'Frontend\CoursedetailController@index')->name('coursedetail');
Route::get('courselist/{id}', 'Frontend\CourselistController@index')->name('courselist');
Route::get('subcat_course/{id}', 'Frontend\CourselistController@subcategory')->name('subcat_course');

Route::get('getdepartment', 'Frontend\CourselistController@getdepartment')->name('getdepartment');
Route::get('getcokie', 'Frontend\HomeController@index')->name('getcokie');

Route::get('getdptname', 'Frontend\HomeController@getdptname')->name('getdptname');

/**
 *  redirect url 
 */
Route::get('forget-password', function () {
    return redirect('/');
});
Route::get('intership', function () {
    return redirect('/');
});
Route::get('public', function () {
    return redirect('/');
});
// Route::get('forget-password', 'Frontend\HomeController@index')->name('forget-password');
// Route::get('intership', 'Frontend\HomeController@index')->name('intership');
// Route::get('public', 'Frontend\HomeController@index')->name('public');





Route::get('download', ['uses' => 'Frontend\HomeController@getDownload', 'as' => 'download']);

Route::group(['middleware' => 'auth'], function () {
    // Route::post('cart/checkout', ['uses' => 'CartController@checkout', 'as' => 'cart.checkout']);
    // Route::post('cart/add', ['uses' => 'CartController@addToCart', 'as' => 'cart.addToCart']);
    // Route::get('cart', ['uses' => 'CartController@index', 'as' => 'cart.index']);
    // Route::get('cart/clear', ['uses' => 'CartController@clear', 'as' => 'cart.clear']);
    // Route::get('cart/remove', ['uses' => 'CartController@remove', 'as' => 'cart.remove']);
    // Route::post('cart/apply-coupon',['uses' => 'CartController@applyCoupon','as'=>'cart.applyCoupon']);
    // Route::post('cart/remove-coupon',['uses' => 'CartController@removeCoupon','as'=>'cart.removeCoupon']);
    // Route::post('cart/stripe-payment', ['uses' => 'CartController@stripePayment', 'as' => 'cart.stripe.payment']);
    // Route::post('cart/paypal-payment', ['uses' => 'CartController@paypalPayment', 'as' => 'cart.paypal.payment']);
    // Route::get('cart/paypal-payment/status', ['uses' => 'CartController@getPaymentStatus'])->name('cart.paypal.status');

    // does not exist use a single action controller 
    // Route::get('status', function () {
    //     return view('frontend.cart.status');
    // })->name('status');
    // Route::post('cart/offline-payment', ['uses' => 'CartController@offlinePayment', 'as' => 'cart.offline.payment']);
    Route::post('cart/getnow',['uses'=>'CartController@getNow','as' =>'cart.getnow']);
});

//============= Menu  Manager Routes ===============//
Route::group(['namespace' => 'Backend', 'prefix' => 'admin', 'middleware' => config('menu.middleware')], function () {
    //Route::get('wmenuindex', array('uses'=>'\Harimayco\Menu\Controllers\MenuController@wmenuindex'));
    // Route::post('add-custom-menu', 'MenuController@addcustommenu')->name('haddcustommenu');
    // Route::post('delete-item-menu', 'MenuController@deleteitemmenu')->name('hdeleteitemmenu');
    // Route::post('delete-menug', 'MenuController@deletemenug')->name('hdeletemenug');
    // Route::post('create-new-menu', 'MenuController@createnewmenu')->name('hcreatenewmenu');
    // Route::post('generate-menu-control', 'MenuController@generatemenucontrol')->name('hgeneratemenucontrol');
    // Route::post('update-item', 'MenuController@updateitem')->name('hupdateitem');
    Route::post('save-custom-menu', 'MenuController@saveCustomMenu')->name('hcustomitem');
    Route::post('change-location', 'MenuController@updateLocation')->name('update-location');
});
//------------------ does not exist --------------------//

// Route::get('certificate-verification','Backend\CertificateController@getVerificationForm')->name('frontend.certificates.getVerificationForm');
// Route::post('certificate-verification','Backend\CertificateController@verifyCertificate')->name('frontend.certificates.verify');
// Route::get('certificates/download', ['uses' => 'Backend\CertificateController@download', 'as' => 'certificates.download']);


if(config('show_offers') == 1){
    // Route::get('offers',['uses' => 'CartController@getOffers', 'as' => 'frontend.offers']);
}

 Route::group(['namespace' => 'Frontend', 'as' => 'frontend.'], function () {
   Route::get('/{page?}', [HomeController::class, 'index'])->name('index');
    
 });




