<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

/*Route::middleware('auth:api')->get('/user', function (Request $request) {
return $request->user();
});*/

// Route::post('login', 'AccountController@login');
// Route::post('signup', 'AccountController@register');
// Route::post('social-login', 'AccountController@socialLogin');
// Route::post('reset-password', 'AccountController@resetPassword');

 
// Route::group(['middleware' => 'jwt.auth'], function () {
    
//     Route::post('logout', 'AccountController@logout');
//     Route::post('change-password', 'AccountController@changePassword');
//     Route::get('get-user-detail', 'AccountController@getAuthUser');
 
// });

Route::prefix('v1')->group(function () {
    Route::post('login', 'Api\AuthController@login');
    Route::post('register', 'Api\AuthController@register');
    Route::post('client_register', 'Api\AuthController@clienRegister');
    Route::post('social_login', 'Api\AuthController@socialLogin');
    Route::get('country_list','Api\AuthController@country_list');
    Route::get('services_list','Api\AuthController@services_list');
    
    Route::get('check-email','Api\AuthController@sendEmailOtp');

    Route::get('faq-client','Api\ProviderController@faqClient');
    Route::get('faq-provider','Api\ProviderController@faqProvider');

    Route::get('test-wallet','Api\ProviderController@testWallet');
    Route::get('cwallet','Api\ProviderController@creditWallet');
    Route::get('dwallet','Api\ProviderController@debitWallet');
    Route::get('spay','Api\ProviderController@spay');
    

    
    Route::group(['middleware' => 'auth:api'], function () {
//clent api
        // Route::get('get-user-detail', 'AccountController@getAuthUser');
        Route::post('clent_profile_update', 'Api\AuthController@client_profile_update');
        Route::post('create-lead', 'Api\ProviderController@createAppointment');
        Route::get('client-lead-list', 'Api\ProviderController@requestList');
        Route::get('client-lead-provider', 'Api\ProviderController@leadProvider');
        Route::get('notification-list', 'Api\ProviderController@notificationList');

        
        
        Route::get('provider-list', 'Api\ProviderController@providerList');
        Route::post('create-appointment', 'Api\ProviderController@confirmAppointment');
        Route::get('provider_detail', 'Api\ProviderController@providerDetail');
        Route::post('appointment-rating', 'Api\ProviderController@clientAppointmentRating');

        Route::get('getUser', 'Api\AuthController@getUser');
        Route::post('profile-update', 'Api\AuthController@profile_update');
        Route::post('logout', 'Api\AuthController@logout');
        Route::post('provider-document', 'Api\ProviderController@upoadDocument');
        Route::post('add-provider-service', 'Api\ProviderController@addProviderService');

        Route::get('lead_list','Api\ProviderController@leadList');
        Route::get('appointment_list','Api\ProviderController@appointmentList');
        Route::get('lead-detail','Api\ProviderController@leadDetail');
        Route::get('appointment-detail','Api\ProviderController@appointmentDetail');
        Route::get('lead-confirm','Api\ProviderController@leadConfirm');
        Route::get('client-lead-update','Api\ProviderController@clientLeadUpdate');
        
        Route::get('update-appointment-status','Api\ProviderController@updateStatus');
        Route::get('appointment-graph','Api\ProviderController@getAppointmentGraph');
        Route::get('lead-graph','Api\ProviderController@leadGraph');

        Route::post('upload-client-profile-picture', 'Api\ProviderController@uploadClientProfilePicture');
        Route::post('upload-lead-location-picture', 'Api\ProviderController@uploadLeadLocationPicture');
        Route::post('update-lead-info','Api\ProviderController@updateLeadInfo');
        Route::post('update-appointment-info','Api\ProviderController@updateAppointmentInfo');
        Route::post('upload-before-after-image','Api\ProviderController@uploadBeforeAfterImage');
        Route::post('add-service-category','Api\ProviderController@addServiceCategory');

        // Update provider info.
        Route::post('update-provider-postcode','Api\ProviderController@updateProviderPostcode');
        Route::post('update-provider-phone-number','Api\ProviderController@updateProviderPhoneNumber');
        Route::post('update-provider-email','Api\ProviderController@updateProviderEmail');
        Route::post('update-provider-paypal','Api\ProviderController@updateProviderPaypal');
        Route::post('update-provider-availability','Api\ProviderController@updateProviderAvailability');

        // Upload document single
        Route::post('upoad-document-single','Api\ProviderController@upoadDocumentSingle');
        
        
        // Stripe Payment
        Route::post('/process-payment', 'Api\StripeController@processPayment');
        
    });
});
