<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::namespace("Admin")->prefix('admin')->group(function(){
	Auth::routes();
	Route::get('/', 'DashboardController@index')->name('admin.home');
	Route::get('/appointment-count', 'DashboardController@getAppointments');
	Route::get('/provider-lead-count', 'DashboardController@getLeadsCount');
	
	Route::get('/services', 'ServicesController@index')->name('admin.services');
	Route::get('/service-list', 'ServicesController@serviceList');
	Route::get('/add-service', 'ServicesController@addService');
	Route::post('/service', 'ServicesController@saveService');
	Route::get('/service/edit/{id}', 'ServicesController@getService');
	Route::post('/update-service', 'ServicesController@updateService');
	Route::get('/delete-service/{id}', 'ServicesController@deleteService');


// Provirder Services

	
	Route::get('/provider-services', 'ServicesController@providerService')->name('admin.provider_services');
	Route::get('/provider-service-list', 'ServicesController@providerServiceList');
	Route::get('/provider-service/edit/{id}', 'ServicesController@getProviderService');
	Route::post('/update-provider-service', 'ServicesController@updateProviderService');

	

	

	Route::get('/delete-provider/{id}', 'ProviderController@delete');
	Route::get('/view-provider/{id}', 'ProviderController@detail');
	Route::get('/providers', 'ProviderController@providers');
	Route::get('/provider-list', 'ProviderController@providerList');
	Route::get('/provider-vcall-verification/{id}', 'ProviderController@editCallVerification');
	Route::post('/update-call-verification', 'ProviderController@updateCallVerification');
	Route::post('/provider-change-upload-document', 'ProviderController@changeUploadDocument');
	Route::post('/add-provider-service', 'ProviderController@addProviderService');
	Route::get('/get-provider-service-list', 'ProviderController@getProviderServiceList');

	
	
	Route::get('/booking/{type}/{user_id}', 'AppointmentController@booking');
	Route::get('/booking-list', 'AppointmentController@bookingList');
	Route::get('/view-booking/{id}', 'AppointmentController@bookingDetail');
	Route::get('/users', 'UserController@users');
	Route::get('/user-list', 'UserController@userList');

	Route::get('/leads', 'AppointmentController@leads');
	Route::get('/lead/edit/{id}', 'AppointmentController@editLead');
	Route::post('/lead/update', 'AppointmentController@updateLead');


	Route::get('/lead-list', 'AppointmentController@leadList');
	Route::get('/verify-document/{id}', 'ProviderController@verifyDocument');
	
	Route::namespace('Auth')->group(function(){
		Route::get('/login', 'LoginController@showLoginForm')->name('admin.login');
		Route::post('/login', 'LoginController@login');
		Route::post('logout', 'LoginController@logout')->name('admin.logout');
	});

	Route::get('/finance-reports', 'AppointmentController@financeReports');
	Route::get('/credits', 'CreditController@index');
	Route::get('/credit/edit/{id}', 'CreditController@editCredit');
	Route::post('/credit/update', 'CreditController@updateCredit');
	Route::get('/credit-user-list', 'CreditController@getUserList');
	Route::post('credit-send-invite','CreditController@sendInvite');

	Route::get('/provider-lead-list', 'AppointmentController@providerLeadList');
	Route::get('/provider-appointment-list', 'AppointmentController@providerAppointmentList');

	/*Staff*/
	Route::get('/staff', 'StaffController@index');
	Route::get('/staff-list', 'StaffController@staffList');
	Route::get('/staff/add', 'StaffController@addStaff');
	Route::post('/staff/save', 'StaffController@saveStaff');
	Route::get('/staff/edit/{id}', 'StaffController@editStaff');
	Route::post('/staff/update', 'StaffController@updateStaff');
	Route::get('/staff/delete/{id}', 'StaffController@deleteStaff');
	


	/*Financial reports*/
	Route::get('/provider-earning', 'AppointmentController@providerEarning');
	Route::get('/load-provider-earning-list', 'AppointmentController@loadProviderEarningList');
	Route::get('/provider-credit-purchase', 'AppointmentController@providerCreditPurchase');
	Route::get('/load-provider-credit-purchase-list', 'AppointmentController@loadProviderCreditPurchase');
	

	/* User Lead History*/
	Route::get('/user-lead-history', 'UserController@loadLeadHistory');



	/* My Account*/
	Route::get('/myaccount/change-profile-image', 'AccountController@changeProfilePicture');
	Route::post('/myaccount/upload-profile-image', 'AccountController@uploadProfilePicture');


	Route::get('/stripe-form', 'StripeController@form')->name('stripeForm');
Route::post('/stripe-form/submit', 'StripeController@submit')->name('stripeSubmit');
Route::get('/stripe-response/{id}', 'StripeController@response')->name('stripeResponse');
	   
	
});


Route::get('/home', 'HomeController@index')->name('home');

