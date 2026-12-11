<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\OperatorstaffController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\Admin\OperatorController;
use App\Http\Controllers\Admin\AdminNumsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportingController;
use App\Http\Controllers\Admin\PostOfficeController;
use App\Http\Controllers\Admin\PDF\AgentPdfController;
use App\Http\Controllers\Agent\AgentRequestController;
use App\Http\Controllers\Admin\CommunicationController;
use App\Http\Controllers\Admin\SupportTicketsController;
use App\Http\Controllers\Admin\AdvertiserReportContoller;
use App\Http\Controllers\Admin\PublicationBlogController;
use App\Http\Controllers\Admin\GlobalMonitoringController;
use App\Http\Controllers\Admin\PublicationAlertController;
use App\Http\Controllers\Admin\AdvertiserReviewsController;
use App\Http\Controllers\Admin\AgentNotificationController;
use App\Http\Controllers\Admin\Analytics\ConsolesController;
use App\Http\Controllers\Admin\CenterNotificationController;
use App\Http\Controllers\Admin\EscortNotificationController;
use App\Http\Controllers\Admin\GlobalNotificationController;
use App\Http\Controllers\Admin\ViewerNotificationController;
use App\Http\Controllers\Admin\AdminNoteboxReportController;
use App\Http\Controllers\Admin\AdminPunterBoxController;
use App\Http\Controllers\Admin\Mannagement\SetFeesVariablesUsers;
use App\Http\Controllers\Admin\ShareholderNotificationController;
use App\Http\Controllers\MyAdvertiser\PricingsummariesController;
use App\Http\Controllers\Admin\GlobalMonitoringLoggedInController;
use App\Http\Controllers\Admin\MediaVerificationController;
use App\Http\Controllers\Admin\ReportAdvertiserSuspensionContoller;
use App\Http\Controllers\User\Dashboard\UserController;
use App\Http\Controllers\Admin\FeeDiscountController;
use App\Http\Controllers\Admin\AgentExcelDataManageController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ShareholderController;
use App\Http\Controllers\Admin\CommunityController;
use App\Http\Controllers\Admin\ProductOrderController;
use App\Http\Controllers\Viewer\PunterBoxController;
use App\Http\Controllers\Admin\ImpersonateController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Escort\Concierge\ProductController;
use App\Http\Controllers\Admin\AgentMonthlyReportController;
use App\Http\Controllers\Admin\OperatorMonthlyReportController;
use App\Http\Controllers\Admin\ConciergeReportController;
use App\Http\Controllers\Admin\VisaMigrationRequestController;
use App\Http\Controllers\Admin\SeoManagementController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\Administration\SupportServicController;
use App\Http\Controllers\Admin\EmailServiceController;
use App\Http\Controllers\Admin\Management\ReportingController as ManagementReportingController;
use App\Http\Controllers\Admin\Management\ViewerTemplateController;
use App\Http\Controllers\Escort\PaymentController as EscortPaymentController;


####### Track user info like device last page visit city ip address etc ########
Route::middleware(['TrackLoginUserInfo'])->group(function () {
  Route::get('/dashboard', 'DashboardController@index')->name('admin.index');
});


Route::post('advertiser/payments/adjustment', [EscortPaymentController::class, 'paymentAdjustment'])->name('operation.payment.adjustment');
Route::post('advertiser/payments/process', [EscortPaymentController::class, 'processPayment'])->name('operation.payment.process');

Route::get('/update-account', [DashboardController::class, 'edit'])->name('admin.account.edit');
Route::post('/update-account', [DashboardController::class, 'update'])->name('admin.account.update');
Route::get('/change-password', [DashboardController::class, 'editPassword'])->name('admin.change.password');
Route::post('/change-password', [DashboardController::class, 'updatePassword'])->name('admin.update.password');
Route::post('/change-password-expiry', [UserController::class, 'updatePasswordExpiry'])->name('admin.update.password.expiry');
//Route::get('/profile-information', [EscortController::class, 'ProfileInformation'])->name('escort.profile.information');
Route::get('/upload-my-avatar', [DashboardController::class, 'uploadAvatar'])->name('admin.profile.avatar');
Route::post('upload-avatar/{id}', [DashboardController::class, 'storeMyAvatar'])->name('admin.save.avatar');
Route::post('remove-avatar', [DashboardController::class, 'removeMyAvatar'])->name('admin.avatar.remove');

Route::get('submit_ticket', [SupportTicketsController::class, 'createSubmitTicket'])->name('support-ticket.create.admin');
Route::post('submit_ticket', [SupportTicketsController::class, 'submit_ticket'])->name('admin.support-ticket.create');
Route::get('support_tickets', [SupportTicketsController::class, 'index'])->name('admin.support-ticket.list');
Route::get('support_tickets/dataTable', [SupportTicketsController::class, 'dataTable'])->name('admin.support-ticket.dataTable');
Route::get('support_tickets/conversations/{id?}', [SupportTicketsController::class, 'conversations'])->name('admin.support-ticket.conversations');
Route::post('support_tickets/save_message', [SupportTicketsController::class, 'save_message'])->name('admin.support-ticket.saveMessage');
Route::put('support_tickets/status/{id}/{statusId}', [SupportTicketsController::class, 'status_update'])->name('support-ticket.status.update');


Route::get('service-category', 'ServiceCategoryController@index')->name('admin.service.categories.index');

Route::get('global-monitoring', 'AttemptLoginController@index')->name('admin.global-monitoring');
// Route::get('global-monitoring', 'AttemptLoginController@index')->name('admin.monitor');
Route::get('global-online-monitoring', 'AttemptLoginController@showOnlieUsers')->name('admin.monitor.online');

Route::get('online-monitoring-staff', 'AttemptLoginController@showOnlieStaff')->name('admin.monitor.onlineStaff');
Route::get('online-monitoring-staff/data-table', 'AttemptLoginController@OnlineStaff')->name('admin.monitor.showOnlineStaff');
Route::get('global-online-monitoring/data-table', 'AttemptLoginController@dataTable')->name('admin.monitor.onlineUser');
Route::get('global-monitoring/data-table', 'AttemptLoginController@dataTable')->name('admin.monitor.attemptLogin');
Route::get('service', 'ServiceController@index')->name('admin.service.index');
Route::get('service/data-table', 'ServiceController@dataTable')->name('admin.service.datatable');
Route::post('service/save/{id?}', 'ServiceController@save')->name('admin.service.save');

Route::delete('service/delete/{id?}', 'ServiceController@delete')->name('admin.service.delete');
Route::get('pages', 'PageController@index')->name('admin.page.index');
Route::get('pages-details/{slug}', 'PageController@show')->name('admin.page.show');
Route::get('pages-edit/{id?}', 'PageController@edit')->name('admin.page.edit');
Route::get('pages-duplicate/{id}', 'PageController@duplicate')->name('admin.page.duplicate');
Route::get('create-page', 'PageController@create')->name('admin.page.create');
Route::post('pages-edit/{id?}', 'PageController@update')->name('admin.page.update');
Route::get('pages/{id}', 'PageController@destroy')->name('admin.page.destroy');
Route::get('page-listing/data-table', 'PageController@pageListAjaxdatatable')->name('admin.pages.dataTable');
Route::post('pages-published/{id?}', 'PageController@published')->name('admin.page.published');

Route::get('/management/All-user', 'AttemptLoginController@showAllUsers')->name('admin.management.allUser');
Route::get('all-user/data-table', 'AttemptLoginController@allUserDatatable')->name('admin.management.allUserDatatable');
Route::get('change-security-level/{id}', 'AttemptLoginController@changeSecurityLevel')->name('admin.management.changeSecurityLevel');
Route::post('/update-user/{id}', 'AttemptLoginController@updateSecurityLevel')->name('admin.update.updateSecurityLevel');
Route::post('/check-otp/{id}', 'AttemptLoginController@checkOTP')->name('admin.checkOTP');
Route::get('/management/set-fees', [SetFeesVariablesUsers::class, 'setFees'])->name('admin.set-fees');
Route::get('Analytics/consoles', [ConsolesController::class, 'consoles'])->name('consoles');
Route::get('consoles-list-all-users', [ConsolesController::class, 'allUserDatatable'])->name('admin.Analytics.consolesDataTable');


Route::get('management/fee-discount', [FeeDiscountController::class, 'index'])->name('fee-discount');
Route::post('management/fee-discount/get-advertiser-detail', [FeeDiscountController::class, 'getAdvertiserDetail'])->name('advertiser.detail');
Route::get('management/fee-discount/search-member', [FeeDiscountController::class, 'searchMember'])->name('advertiser.search_member');
Route::post('management/fee-discount/apply', [FeeDiscountController::class, 'applyFeeDiscount'])->name('advertiser.apply_fee_discount');
Route::post('management/fee-discount/renew', [FeeDiscountController::class, 'renewFeeDiscount'])->name('advertiser.renew_fee_discount');
Route::get('management/fee-discount/listing', [FeeDiscountController::class, 'getFeeDiscountListing'])->name('advertiser.get_fee_discounts_listing');
Route::post('management/fee-discount/cancel', [FeeDiscountController::class, 'cancelFeeDiscount'])->name('advertiser.cancel_fee_discount');
Route::get('management/fee-discount/advertiser-history', [FeeDiscountController::class, 'getAdvertiserHistory'])->name('advertiser.get_advertiser_history');

Route::get('global-monitoring', function () {
  return view('admin.global-monitoring');
})->name('admin.global-monitoring');



Route::get('massage-centre-listings', [GlobalMonitoringController::class, 'massageCenterListing'])->name('admin.massage-centre-listings');
Route::get('/data-table-listing/{type?}', [GlobalMonitoringController::class, 'dataTableListingAjax'])->name('escort.current.list.dataTableListing');
Route::get('/data-table-single-listing/{id?}', [GlobalMonitoringController::class, 'dataTableSingleListingAjax'])->name('escort.current.single-list.dataTableListing');


Route::post('/massage-center-listing/{type?}', [GlobalMonitoringController::class, 'massageCenterListingAjax'])->name('admin.massage.center.dataTableListing');

Route::get('escort-listings', [GlobalMonitoringController::class, 'escortListing'])->name('admin.escort-listings');
Route::get('/data-table-escort-listing/{type?}', [GlobalMonitoringController::class, 'dataTableEscortListingAjax'])->name('escort.current.list.escort-dataTableListing');
Route::get('/data-table-escort-single-listing/{id?}', [GlobalMonitoringController::class, 'dataTableEscortSingleListingAjax'])->name('escort.current.single-list.escort-dataTableListing');
Route::get('/suspend-purchase/{purchase}', [GlobalMonitoringController::class, 'suspendListedProfile'])->name('admin.suspend_listed_profile');
Route::get('/suspend-center-purchase/{purchase}', [GlobalMonitoringController::class, 'suspendCenterListedProfile'])->name('admin.center.suspend_listed_profile');
Route::patch('/reinstate/{type}/{purchase}', [GlobalMonitoringController::class, 'reinstateAdvertiserProfileListing'])->name('admin.reinstate.listing');

# Logged in users monitoring routes
Route::get('users-online', [GlobalMonitoringLoggedInController::class, "index"])->name('admin.logged-in-users');
Route::get('get-logged-in-users-by-ajax', [GlobalMonitoringLoggedInController::class, "getLoggedInUserDataTableListingAjax"])->name('admin.get-logged-in-users-by-ajax');
Route::get('get-logged-in-single-user-deatils-ajax/{id}', [GlobalMonitoringLoggedInController::class, "getLoggedInSingleUserDetailsAjax"])->name('admin.get-logged-in-single-user-detail-with-ajax');
Route::post('print-logged-in-single-user-deatils', [GlobalMonitoringLoggedInController::class, "printLoggedInUserSingleDetails"])->name('print.logged.user.single-details');
Route::get('logged-user-status-update/{id}', [GlobalMonitoringLoggedInController::class, "loggedUserStatusUpdate"])->name('logged-user-status-update');


// Route::get('logged-in-users', function(){
//     return view('admin.logged-in-users');
// })->name('admin.logged-in-users');

# Visitors module
Route::get('visitors', [VisitorController::class, 'index'])->name('admin.visitors');
Route::get('get-visitors-by-ajax', [VisitorController::class, "getVisitorsByAjax"])->name('admin.visitors-by-ajax');
// Route::get('visitors', function(){
//     return view('admin.visitors');
// })->name('admin.visitors');

// OC(M) Shareholder

Route::get('shareholders/annual-report', function () {
  return view('admin.management.shareholders.annual-report');
})->name('admin.annual-report');

Route::get('shareholders/directors', function () {
  return view('admin.management.shareholders.directors');
})->name('admin.directors');

Route::get('shareholders/portfolio', function () {
  return view('admin.management.shareholders.portfolio');
})->name('admin.portfolio');

Route::get('shareholders/e4u-revenue', function () {
  return view('admin.management.shareholders.e4u-revenue');
})->name('admin.e4u-revenue');

Route::get('shareholders/registrations', function () {
  return view('admin.management.shareholders.registrations');
})->name('admin.registrations');

Route::get('shareholders/shareholder', function () {
  return view('admin.management.shareholders.shareholder');
})->name('admin.shareholder');

Route::get('shareholders/share-value', function () {
  return view('admin.management.shareholders.share-value');
})->name('admin.share-value');

Route::get('shareholders/annual-profit-and-loss', function () {
  return view('admin.management.shareholders.annual-profit-and-loss');
})->name('admin.annual-profit-and-loss');

Route::get('shareholders/balance-sheet', function () {
  return view('admin.management.shareholders.balance-sheet');
})->name('admin.balance-sheet');

Route::get('shareholders/constitution', function () {
  return view('admin.management.shareholders.constitution');
})->name('admin.constitution');

Route::get('shareholders/minutes', function () {
  return view('admin.management.shareholders.minutes');
})->name('admin.minutes');

Route::get('shareholders/newsletter', function () {
  return view('admin.management.shareholders.newsletter');
})->name('admin.newsletter');

Route::get('shareholders/shareholder-notices', function () {
  return view('admin.management.shareholders.shareholder-notices');
})->name('admin.shareholder-notices');

Route::get('shareholders/subsidiaries-balance-sheet', function () {
  return view('admin.management.shareholders.subsidiaries-balance-sheet');
})->name('admin.subsidiaries-balance-sheet');

Route::get('shareholders/subsidiaries-annual-profit-and-loss', function () {
  return view('admin.management.shareholders.subsidiaries-annual-profit-and-loss');
})->name('admin.subsidiaries-annual-profit-and-loss');

Route::get('shareholders/updates', function () {
  return view('admin.management.shareholders.updates');
})->name('admin.updates');


Route::get('/pinup-listings', [GlobalMonitoringController::class, 'pinupListing'])->name('admin.pin-up-listings');
Route::get('/get-pinup-listing', [GlobalMonitoringController::class, 'getPinupListing'])->name('admin.global_monitoring.get_pinup_listing');


Route::get('database', function () {
  return view('admin.database');
})->name('admin.database');

Route::get('accounting-reports', function () {

  return view('admin.accounting-reports');
})->name('admin.accounting-reports');

Route::get('reporting', function () {
  return view('admin.reporting');
})->name('admin.reporting');


Route::get('cms/email-templates', function () {
  return view('admin.management.cms.email-templates');
})->name('admin.email-templates');


# Advertiser report section
Route::get('reports/advertiser-reports', [AdvertiserReportContoller::class, 'index'])->name('admin.advertiser-reports');
Route::get('advertiser-reports-ajax', [AdvertiserReportContoller::class, 'getReportByAjax'])->name('admin.advertiser-reports.ajax');
Route::get('member-single-escort-reports-ajax', [AdvertiserReportContoller::class, 'getSingleMemberEscortReport'])->name('admin.single-member-reports.ajax');
Route::get('print-single-escort-reports', [AdvertiserReportContoller::class, 'printSingleMemberEscortReport'])->name('admin.print.single-member-reports');
Route::post('advertiser-report-status', [AdvertiserReportContoller::class, 'updateMemberReportStatus'])->name('admin.advertiser.report-status');

# Advertiser reviews section
Route::get('reports/advertiser-reviews', [AdvertiserReviewsController::class, 'index'])->name('admin.advertiser-reviews');
Route::get('advertiser-reviews-ajax', [AdvertiserReviewsController::class, 'getReviewsByAjax'])->name('admin.advertiser-reviews.ajax');
Route::get('member-single-escort-reviews-ajax', [AdvertiserReviewsController::class, 'getSingleMemberEscortReviews'])->name('admin.single-member-reviews.ajax');
Route::get('print-single-reviews', [AdvertiserReviewsController::class, 'printSingleMemberEscortReviews'])->name('admin.print.single-member-reviews');
Route::post('advertiser-reviews-status', [AdvertiserReviewsController::class, 'updateMemberReviewsStatus'])->name('admin.advertiser.reviews-status');

// Route::get('advertiser-reviews',function(){
//     return view('admin.advertiser-reviews');
// })->name('admin.advertiser-reviews');

Route::get('get_registration_report', [ReportingController::class, 'getRegistrationReport'])->name('admin.get_registration_report');
Route::get('reports/registrations-reports', [ReportingController::class, 'userRegistrationReport'])->name('admin.registrations-reports');
Route::post('change-user-status', [ReportingController::class, 'changeUserStatus'])->name('admin.change-user-status');
// Route::get('registrations-reports',function(){
//     return view('admin.reporting.registrations');
// })->name('admin.registrations-reports');


Route::get('management/dashboard', function () {
  return view('admin.management.management');
})->name('admin.management');

Route::get('management/operator/commission-summary', function () {
  return view('admin.management.operator.commission-summary');
})->name('admin.commission-summary');



Route::get('/management/statistics/num', function () {
  return view('admin.management.statistics.num');
})->name('admin.num');


route::get('/reports/media-verification', [MediaVerificationController::class, 'index'])->name('admin.media-verification');
route::get('/reports/media-verification-list', [MediaVerificationController::class, 'mediaVerificationLList'])->name('admin.media-verification-list');
route::get('/reports/media-verification-image', [MediaVerificationController::class, 'mediaVerificationImage'])->name('admin.media-verification-image');
route::get('/reports/media-masseurs-image', [MediaVerificationController::class, 'getProfileImages'])->name('admin.getProfileImages');
route::post('/reports/update-media-verification', [MediaVerificationController::class, 'updateMediaVerification'])->name('admin.update-media-verification');
route::get('/gallery-pdf/{id}/{user_id}', [MediaVerificationController::class, 'galleryPdf'])->name('admin.gallery-pdf');
route::post('/reports/masseurs-media-verification-list', [MediaVerificationController::class, 'masseursMediaVerificationList'])->name('admin.masseurs_media-verification-list');
route::post('/reports/masseurs-media-verification-tag', [MediaVerificationController::class, 'masseursMediaVerificationTag'])->name('admin.masseurs_media-verification-tag');
route::post('/reports/update-masseurs-media-verification', [MediaVerificationController::class, 'updateMasseursMediaVerification'])->name('admin.update-masseurs-media-verification');
route::get('/masseur-gallery-pdf/{id}/{masseur_id}', [MediaVerificationController::class, 'masseurGalleryPdf'])->name('admin.masseur-gallery-pdf');
Route::get('support-tickets', function () {
  return view('admin.support-tickets');
})->name('admin.support-tickets');


Route::get('reports-punterbox-ajax', [AdminPunterBoxController::class, 'showReportOnDashboardAjax'])->name('admin.punterbox.ajax');
Route::post('reports-punterbox-status', [AdminPunterBoxController::class, 'updateStatus'])->name('admin.punterbox.status.ajax');

Route::post('update-pricing-detail', [PricingsummariesController::class, 'storePricingDetail'])->name('admin.save.pricing.details');
Route::get('pricingsummaries-datatable', [PricingsummariesController::class, 'PricingDataTable'])->name('admin.myPricing.dataTable');
Route::get('concierge_services_datatable', [PricingsummariesController::class, 'concierge_services_datatable'])->name('admin.concierge_services_datatable');
Route::post('update_fees_data', [PricingsummariesController::class, 'update_fees_data'])->name('admin.update_fees_data');

Route::get('fee_support_services', [PricingsummariesController::class, 'fee_support_services_datatable'])->name('admin.fee_support_services');
Route::get('loyalty_program_advertisers', [PricingsummariesController::class, 'loyalty_program_datatable'])->name('admin.loyalty_program_advertisers');
Route::get('agent_operator_fees', [PricingsummariesController::class, 'agent_operator_fees_datatable'])->name('admin.agent_operator_fees');
Route::get('commision_playbox_fees', [PricingsummariesController::class, 'commision_playbox_fees_datatable'])->name('admin.commision_playbox_fees');


Route::get('database/manage-email', function () {
  return view('admin.database.manage-email');
})->name('manage-email');


Route::get('database/manage-sim', function () {
  return view('admin.database.manage-sim');
})->name('manage-sim');

// Guidelines

Route::get('guidelines/agents-guidelines', function () {
  return view('admin.guidelines.agents-guidelines');
})->name('admin.agents-guidelines');

Route::get('guidelines/escorts-guidelines', function () {
  return view('admin.guidelines.escorts-guidelines');
})->name('admin.escorts-guidelines');

Route::get('guidelines/viewers-guidelines', function () {
  return view('admin.guidelines.viewer-guidelines');
})->name('admin.viewers-guidelines');

Route::get('guidelines/massage-centres-guidelines', function () {
  return view('admin.guidelines.massage-centres-guidelines');
})->name('admin.massage-centres-guidelines');

Route::get('guidelines/operator-guidelines', function () {
  return view('admin.guidelines.operator-guidelines');
})->name('admin.operator-guidelines');

Route::get('guidelines/shareholders-guidelines', function () {
  return view('admin.guidelines.shareholders-guidelines');
})->name('admin.shareholders-guidelines');



Route::get('reports/agent-requests', function () {
  return view('admin.reports.agent-requests');
})->name('admin.agent-requests');



// Route::get('reports/num',function(){
//     return view('admin.reports.num');
// })->name('admin.num');

Route::get('/post-office/reports', [PostOfficeController::class, 'addPostOfficeReport'])->name('admin.reports');
Route::get('/post-office/send-reports', [PostOfficeController::class, 'listingPostOfficeReport'])->name('admin.send-reports');

Route::get('reports/num', [AdminNumsController::class, 'index'])->name('admin.num');
Route::get('reports-num-ajax', [AdminNumsController::class, 'showReportOnDashboardAjax'])->name('admin.num.ajax');
Route::post('reports-num-status', [AdminNumsController::class, 'updateStatus'])->name('admin.num.status.ajax');
Route::get('reports-num-email', [AdminNumsController::class, 'viewReport'])->name('admin.num.status.email');


Route::get('reports/transaction-summary', [TransactionController::class, 'index'])->name('admin.payment.transaction_summary');
Route::get('get-transaction-summary', [TransactionController::class, 'transactionSummaryDatatable'])->name('admin.payment.transaction_summary.datatable');
Route::post('payments/detail', [TransactionController::class, 'paymentDetail'])->name('admin.payment.detail');
Route::get('payments/{payment}/print', [TransactionController::class, 'printPaymentDetail'])->name('admin.payment.detail.print');

/** Manage Suppliers */
Route::get('/management/manage-suppliers', [SupplierController::class, 'supplierList'])->name('admin.manage-suppliers');
Route::post('/management/add-supplier', [SupplierController::class, 'addSupplier'])->name('admin.add.supplier');
Route::get('supplier_list_data_table', [SupplierController::class, 'supplierDataList'])->name('admin.supplier_list_data_table');
Route::get('/get_supplier/{id}', [SupplierController::class, 'getSupplier'])->name('admin.get.supplier');
Route::get('/edit-supplier/{id}', [SupplierController::class, 'editSupplier'])->name('admin.edit-supplier');
Route::post('/store-supplier', [SupplierController::class, 'updateSupplier'])->name('admin.store-supplier');
Route::get('/view-supplier/{id}', [SupplierController::class, 'viewSupplier'])->name('admin.view-supplier');
Route::post('/print-supplier', [SupplierController::class, 'printSupplierDetails'])->name('admin.print_supplier');
Route::post('/suspend-supplier', [SupplierController::class, 'suspendSupplier'])->name('admin.suspend-supplier');
Route::post('/active-supplier-account', [SupplierController::class, 'activateUser'])->name('admin.active-supplier-account');
Route::post('/approve-supplier-account', [SupplierController::class, 'approveSupplierAccount'])->name('admin.approve_supplier_account');

/** Manage shareholders */
Route::get('/management/manage-shareholders', [ShareholderController::class, 'shareholderList'])->name('admin.manage-shareholders');
Route::post('/management/add-shareholder', [ShareholderController::class, 'addShareholder'])->name('admin.add.shareholder');
Route::get('shareholder_list_data_table', [ShareholderController::class, 'shareholderDataList'])->name('admin.shareholder_list_data_table');
Route::get('/get_shareholder/{id}', [ShareholderController::class, 'getShareholder'])->name('admin.get.shareholder');
Route::get('/edit-shareholder/{id}', [ShareholderController::class, 'editShareholder'])->name('admin.edit-shareholder');
Route::post('/store-shareholder', [ShareholderController::class, 'updateShareholder'])->name('admin.store-shareholder');
Route::get('/view-shareholder/{id}', [ShareholderController::class, 'viewShareholder'])->name('admin.view-shareholder');
Route::post('/print-shareholder', [ShareholderController::class, 'printShareholderDetails'])->name('admin.print_shareholder');
Route::post('/suspend-shareholder', [ShareholderController::class, 'suspendShareholder'])->name('admin.suspend-shareholder');
Route::post('/active-shareholder-account', [ShareholderController::class, 'activateUser'])->name('admin.active-shareholder-account');
Route::post('/approve-shareholder-account', [ShareholderController::class, 'approveShareholderAccount'])->name('admin.approve_shareholder_account');
Route::post('/delete-shareholder-account', [ShareholderController::class, 'deleteUser'])->name('admin.delete.shareholder.account');
Route::delete('/key-contact-delete', [ShareholderController::class, 'destroy'])->name('admin.delete.shareholder.contact');



Route::get('reports/advertiser-suspensions', [ReportAdvertiserSuspensionContoller::class, 'index'])->name('admin.advertiser-suspensions');
Route::get('reports/advertiser-suspensions-list-ajax/{advertiserType}', [ReportAdvertiserSuspensionContoller::class, 'advertiserSuspensionDataTableListingAjax'])->name('admin.advertiser-suspensions-list-ajax');
Route::get('reports/e4u-suspensions', [ReportAdvertiserSuspensionContoller::class, 'suspendedByAdmin'])->name('admin.e4u-advertiser-suspension');
Route::get('reports/admin-suspensions-list-ajax/{advertiserType}', [ReportAdvertiserSuspensionContoller::class, 'adminSuspensionDataTableListingAjax'])->name('admin.admin-suspensions-list-ajax');
Route::get('reports/advertiser-cancellations', [ReportAdvertiserSuspensionContoller::class, 'cancelledByAdvertiser'])->name('admin.advertiser-cancellations');
Route::get('reports/advertiser-cancellation-list-ajax/{advertiserType}', [ReportAdvertiserSuspensionContoller::class, 'advertiserCancellationDataTableListingAjax'])->name('admin.advertiser-cancellation-list-ajax');


Route::get('admin/dataTable', [AgentRequestController::class, 'dataTable'])->name('admin.dataTable');
Route::post('send-notiification', [NotificationController::class, 'sendNotification'])->name('admin.send-notiification');
/** Staff */
Route::get('/management/staff', [StaffController::class, 'staff_list'])->name('admin.staff');
Route::post('/management/add-staff', [StaffController::class, 'add_sfaff'])->name('admin.add-staff');
Route::get('staff_list_data_table', [StaffController::class, 'staff_data_list'])->name('admin.staff_list_data_table');
Route::post('/suspend-staff', [StaffController::class, 'suspend_staff'])->name('admin.suspend-staff');
Route::post('/active-staff-account', [StaffController::class, 'activate_user'])->name('admin.active-staff-account');
Route::get('/edit-staff/{id}', [StaffController::class, 'editStaff'])->name('admin.edit-staff');
Route::post('/store-staff', [StaffController::class, 'update_staff'])->name('admin.store-staff');
Route::get('/view-staff/{id}', [StaffController::class, 'viewStaff'])->name('admin.view-staff');
Route::post('/approve-staff-account', [StaffController::class, 'approve_staff_account'])->name('admin.approve_staff_account');
Route::post('/print-staff', [StaffController::class, 'printStaffDetails'])->name('admin.print_staff');

/** Operator */
Route::get('/management/operator-manage', [OperatorController::class, 'operator_list'])->name('admin.operator-manage');
Route::post('/management/add-operator', [OperatorController::class, 'add_operator'])->name('admin.add.operator');
Route::get('operator_list_data_table', [OperatorController::class, 'operator_data_list'])->name('admin.operator_list_data_table');
Route::get('/edit-operator/{id}', [OperatorController::class, 'editOperator'])->name('admin.edit-operator');
Route::post('/store-operator', [OperatorController::class, 'updateOperator'])->name('admin.store-operator');
Route::get('/view-operator/{id}', [OperatorController::class, 'viewOperator'])->name('admin.view-operator');
Route::post('/print-operator', [OperatorController::class, 'printOperatorDetails'])->name('admin.print_operator');
Route::post('/suspend-operator', [OperatorController::class, 'suspend_operator'])->name('admin.suspend-operator');
Route::post('/active-operator-account', [OperatorController::class, 'activate_user'])->name('admin.active-operator-account');
Route::post('/approve-operator-account', [OperatorController::class, 'approve_operator_account'])->name('admin.approve_operator_account');

/** Operator Staff */
Route::get('/management/operator-staff', [OperatorstaffController::class, 'staff_list'])->name('admin.operator.staff');
Route::post('/management/operator-add-staff', [OperatorstaffController::class, 'add_sfaff'])->name('admin.operator.add-staff');
Route::get('operator-staff_list_data_table', [OperatorstaffController::class, 'staff_data_list'])->name('admin.operator.staff_list_data_table');
Route::post('/suspend-operator-staff', [OperatorstaffController::class, 'suspend_staff'])->name('admin.operator.suspend-staff');
Route::post('/active-operator-staff-account', [OperatorstaffController::class, 'activate_user'])->name('admin.operator.active-staff-account');
Route::get('/edit-operator-staff/{id}', [OperatorstaffController::class, 'editStaff'])->name('admin.operator.edit-staff');
Route::post('/store-operator-staff', [OperatorstaffController::class, 'update_staff'])->name('admin.operator.store-staff');
Route::get('/view-operator-staff/{id}', [OperatorstaffController::class, 'viewStaff'])->name('admin.operator.view-staff');
Route::post('/approve-operator-staff-account', [OperatorstaffController::class, 'approve_staff_account'])->name('admin.operator.approve_staff_account');
Route::post('/print-operator-staff', [OperatorstaffController::class, 'printStaffDetails'])->name('admin.operator.print_staff');


Route::get('/management/agent', [AgentController::class, 'agent_list'])->name('admin.agent');
Route::post('/suspend-agent', [AgentController::class, 'suspend_agent'])->name('admin.suspend-agent');
Route::post('/update-agent', [AgentController::class, 'update_agent'])->name('admin.update-agent');
Route::post('/add-agent', [AgentController::class, 'add_agent'])->name('admin.add-agent');
Route::post('/check-agent-email', [AgentController::class, 'check_agent_email'])->name('admin.check-agent-email');
Route::post('/approve-agent-account', [AgentController::class, 'approve_agent_account'])->name('admin.approve-agent-account');
Route::post('/active-agent-account', [AgentController::class, 'activate_user'])->name('admin.active-agent-account');
Route::post('/agent/delete-file', [AgentController::class, 'deleteAgentFile'])->name('admin.agent.delete.file');

Route::get('agent_list_data_table', [AgentController::class, 'agent_data_list'])->name('admin.agent_list_data_table');

//Centres Notification system for admin

Route::get('notifications/centres/list', [CenterNotificationController::class, 'index'])->name('admin.centres.notifications.index');
Route::post('/notifications/centres/store', [CenterNotificationController::class, 'store'])->name('admin.centres.notifications.store');
Route::get('/notifications/centres/{id}/show', [CenterNotificationController::class, 'show'])->name('admin.centres.notifications.show');
Route::post('/notifications/centres/{id}/status', [CenterNotificationController::class, 'updateStatus'])->name('admin.centres.notifications.status');
Route::get('/notifications/centres/pdf-download/{id}', [CenterNotificationController::class, 'pdfDownload'])->name('admin.centres.pdf.download');
Route::get('/notifications/centres/{id}/edit', [CenterNotificationController::class, 'edit'])->name('admin.centres.notifications.edit');
Route::post('/notifications/centres/{id}/update', [CenterNotificationController::class, 'update'])->name('admin.centres.notifications.update');

//Agent Notification system for admin
Route::get('notifications/agents/list', [AgentNotificationController::class, 'index'])->name('admin.agent.notifications.index');
Route::post('/notifications/agent/store', [AgentNotificationController::class, 'store'])->name('admin.agent.notifications.store');
Route::get('/notifications/agent/{id}', [AgentNotificationController::class, 'show'])->name('admin.agent.notifications.show');
Route::post('/notifications/agent/{id}/suspend', [AgentNotificationController::class, 'updateStatus'])->name('admin.agent.notifications.suspend');
Route::post('/notifications/agent/{id}/status', [AgentNotificationController::class, 'changeStatus'])->name('admin.agent.notifications.status');
Route::get('/notifications/agent/pdf-download/{id}', [AgentNotificationController::class, 'pdfDownload'])->name('admin.agent.pdf.download');
Route::get('/notifications/agent/{id}/edit', [AgentNotificationController::class, 'edit'])->name('admin.agent.notifications.edit');
Route::post('/notifications/agent/{id}/update', [AgentNotificationController::class, 'update'])->name('admin.agent.notifications.update');

//Agent Notification system for admin
Route::get('notifications/shareholders/list', [ShareholderNotificationController::class, 'index'])->name('admin.shareholders.notifications.index');
Route::post('/notifications/shareholders/store', [ShareholderNotificationController::class, 'store'])->name('admin.shareholders.notifications.store');
Route::get('/notifications/shareholders/{id}', [ShareholderNotificationController::class, 'show'])->name('admin.shareholders.notifications.show');
Route::post('/notifications/shareholders/{id}/suspend', [ShareholderNotificationController::class, 'updateStatus'])->name('admin.shareholders.notifications.suspend');
Route::post('/notifications/shareholders/{id}/status', [ShareholderNotificationController::class, 'changeStatus'])->name('admin.shareholders.notifications.status');
Route::get('/notifications/shareholders/pdf-download/{id}', [ShareholderNotificationController::class, 'pdfDownload'])->name('admin.shareholders.pdf.download');
Route::get('/notifications/shareholders/{id}/edit', [ShareholderNotificationController::class, 'edit'])->name('admin.shareholders.notifications.edit');
Route::post('/notifications/shareholders/{id}/update', [ShareholderNotificationController::class, 'update'])->name('admin.shareholders.notifications.update');


//Viewer Notification system for admin

Route::get('notifications/viewer/list', [ViewerNotificationController::class, 'index'])->name('admin.viewer.notification.index');
Route::post('/notifications/viewer/store', [ViewerNotificationController::class, 'store'])->name('admin.viewer.notification.store');
Route::get('/notifications/viewer/{id}', [ViewerNotificationController::class, 'show'])->name('admin.viewer.notifications.show');
Route::post('/notifications/viewer/{id}/suspend', [ViewerNotificationController::class, 'updateStatus'])->name('admin.viewer.notifications.suspend');
Route::post('/notifications/viewer/{id}/status', [ViewerNotificationController::class, 'changeStatus'])->name('admin.viewer.notifications.status');
Route::get('/notifications/viewer/pdf-download/{id}', [ViewerNotificationController::class, 'pdfDownload'])->name('admin.viewer.pdf.download');
Route::get('/notifications/viewer/{id}/edit', [ViewerNotificationController::class, 'edit'])->name('admin.viewer.notifications.edit');
Route::post('/notifications/viewer/{id}/update', [ViewerNotificationController::class, 'update'])->name('admin.viewer.notifications.update');

//Global Notification system for admin

Route::get('notifications/global/list', [GlobalNotificationController::class, 'index'])->name('admin.global.notification.index');
Route::post('/notifications/global/store', [GlobalNotificationController::class, 'store'])->name('admin.global.notification.store');
Route::get('/notifications/global/{id}', [GlobalNotificationController::class, 'show'])->name('admin.global.notifications.show');
Route::post('/notifications/global/{id}/suspend', [GlobalNotificationController::class, 'changeStatus'])->name('admin.global.notifications.suspend');
Route::post('/notifications/global/{id}/status', [GlobalNotificationController::class, 'updateStatus'])->name('admin.global.notifications.status');
Route::get('/notifications/global/pdf-download/{id}', [GlobalNotificationController::class, 'pdfDownload'])->name('admin.global.pdf.download');
Route::get('/notifications/global/{id}/edit', [GlobalNotificationController::class, 'edit'])->name('admin.global.notifications.edit');
Route::post('/notifications/global/{id}/update', [GlobalNotificationController::class, 'update'])->name('admin.global.notifications.update');

//Escort Notification system for admin

Route::get('notifications/escort/list', [EscortNotificationController::class, 'index'])->name('admin.escort.notifications.index');
Route::post('/notifications/escort/store', [EscortNotificationController::class, 'store'])->name('admin.escort.notifications.store');
Route::get('/notifications/escort/{id}/show', [EscortNotificationController::class, 'show'])->name('admin.escort.notifications.show');
Route::post('/notifications/escort/{id}/status', [EscortNotificationController::class, 'updateStatus'])->name('admin.escort.notifications.status');
Route::get('/notifications/escort/pdf-download/{id}', [EscortNotificationController::class, 'pdfDownload'])->name('admin.escort.pdf.download');
Route::get('/notifications/escort/{id}/edit', [EscortNotificationController::class, 'edit'])->name('admin.escort.notifications.edit');
Route::post('/notifications/escort/{id}/update', [EscortNotificationController::class, 'update'])->name('admin.escort.notifications.update');


//Public page Alert for Footer section
Route::get('publications/alert/list', [PublicationAlertController::class, 'index'])->name('admin.publications.alert.index');
Route::post('/publications/alert/store', [PublicationAlertController::class, 'store'])->name('admin.publications.alert.store');
Route::get('/publications/alert/{id}/show', [PublicationAlertController::class, 'show'])->name('admin.publications.alert.show');
Route::post('/publications/alert/{id}/status', [PublicationAlertController::class, 'updateStatus'])->name('admin.publications.alert.status');
//Route::get('/publications/alert/pdf-download/{id}', [PublicationAlertController::class, 'pdfDownload'])->name('admin.publications.alert.pdf.download');
Route::get('/publications/alert/{id}/edit', [PublicationAlertController::class, 'edit'])->name('admin.publications.alert.edit');
Route::post('/publications/alert/{id}/update', [PublicationAlertController::class, 'update'])->name('admin.publications.alert.update');
//For New Notice
Route::post('publications/notice/store', [PublicationAlertController::class, 'noticeStore'])->name('admin.publications.alert.noticeStore');
Route::get('/publications/notice/show', [PublicationAlertController::class, 'noticeShow'])->name('admin.publications.alert.noticeShow');


//Publication Blog
Route::get('publications/blog/list', [PublicationBlogController::class, 'index'])->name('admin.publications.blog.index');
Route::post('/publications/blog/store', [PublicationBlogController::class, 'store'])->name('admin.publications.blog.store');
Route::get('/publications/blog/{id}/show', [PublicationBlogController::class, 'show'])->name('admin.publications.blog.show');
Route::post('/publications/blog/{id}/status', [PublicationBlogController::class, 'updateStatus'])->name('admin.publications.blog.status');
Route::get('/publications/blog/pdf-download/{id}', [PublicationBlogController::class, 'pdfDownload'])->name('admin.publications.blog.pdf.download');
Route::get('/publications/blog/{id}/edit', [PublicationBlogController::class, 'edit'])->name('admin.publications.blog.edit');
Route::post('/publications/blog/{id}/update', [PublicationBlogController::class, 'update'])->name('admin.publications.blog.update');

//communications module
Route::get('/reports/communication/list', [CommunicationController::class, 'index'])->name('admin.reports.communication.index');
Route::get('/reports/communication/{id}/show', [CommunicationController::class, 'show'])->name('admin.reports.communication.show');


//Management Agent Date List
Route::get('management/agent-data/data-list', [AgentExcelDataManageController::class, 'dataList'])->name('admin.dashboard.agent.data-list');
Route::post('management/agent-date/import-excel', [AgentExcelDataManageController::class, 'massageCenterInport'])->name('admin.dashboard.agent.import-excel');
Route::post('management/agent-data/{id}/data-list-status', [AgentExcelDataManageController::class, 'dataListStatus'])->name('admin.dashboard.agent.data.list.status');
Route::get('management/agent-date/{id}/data-list-edit', [AgentExcelDataManageController::class, 'dataListEdit'])->name('admin.dashboard.agent.data.list.edit');
Route::get('management/agent-data/{id}/data-list-print', [AgentExcelDataManageController::class, 'dataListPrint'])->name('admin.dashboard.agent.data.list.print');



Route::get('/e4u-policies/code-of-conduct', function () {
  return view('admin.e4u-policies.code-of-conduct');
})->name('admin.code-of-conduct');


Route::get('/e4u-policies/data-breach-plan', function () {
  return view('admin.e4u-policies.data-breach-plan');
})->name('admin.data-breach-plan');

Route::get('/e4u-policies/discipline-and-termination', function () {
  return view('admin.e4u-policies.discipline-and-termination');
})->name('admin.discipline-and-termination');

Route::get('/e4u-policies/fitness-for-work', function () {
  return view('admin.e4u-policies.fitness-for-work');
})->name('admin.fitness-for-work');

Route::get('/e4u-policies/grievance', function () {
  return view('admin.e4u-policies.grievance');
})->name('admin.grievance');

Route::get('/e4u-policies/health-and-safety', function () {
  return view('admin.e4u-policies.health-and-safety');
})->name('admin.health-and-safety');

Route::get('/e4u-policies/information-use', function () {
  return view('admin.e4u-policies.information-use');
})->name('admin.information-use');

Route::get('/e4u-policies/leave', function () {
  return view('admin.e4u-policies.leave');
})->name('admin.leave');

Route::get('/e4u-policies/personal-telephone-use', function () {
  return view('admin.e4u-policies.personal-telephone-use');
})->name('admin.personal-telephone-use');

Route::get('/e4u-policies/position-descriptions', function () {
  return view('admin.e4u-policies.position-descriptions');
})->name('admin.position-descriptions');

Route::get('/e4u-policies/smoking', function () {
  return view('admin.e4u-policies.smoking');
})->name('admin.smoking');

Route::get('/e4u-policies/social-media', function () {
  return view('admin.e4u-policies.social-media');
})->name('admin.social-media');



// Community

Route::get('/community/abbreviations', function () {
  return view('admin.community.abbreviations');
})->name('admin.abbreviations');

Route::get('/community/classification-laws', function () {
  return view('admin.community.classification-laws');
})->name('admin.classification-laws');

Route::get('/community/local-laws', function () {
  return view('admin.community.local-laws');
})->name('admin.local-laws');


Route::get('/community/pricing-summary', [CommunityController::class, 'pricingSummary'])->name('admin.pricing-summary');
// Route::get('/admin-dashboard/notifications/global',function(){
//     return view('admin.notifications.global');
// })->name('admin.global');

// Route::get('/management/data-list',function(){
//     return view('admin.management.data-list-centres.index');
// })->name('admin.data-list');


// ye Operation Management Notification hai administration kanhi 

Route::get('/management/notifications/global-notifications', function () {
  return view('admin.management.notifications.global.index');
})->name('admin.global-notifications');

Route::get('/management/notifications/agents-notifications', function () {
  return view('admin.management.notifications.agents.index');
})->name('admin.agents-notifications');

Route::get('/management/notifications/escorts-notifications', function () {
  return view('admin.management.notifications.escorts.index');
})->name('admin.escorts-notifications');

Route::get('/management/notifications/centres-notifications', function () {
  return view('admin.management.notifications.centres.index');
})->name('admin.centres-notifications');

Route::get('/management/notifications/shareholders-notifications', function () {
  return view('admin.management.notifications.shareholders.index');
})->name('admin.shareholders-notifications');

 

Route::get(
    '/management/notifications/viewers-notifications',
    [ViewerTemplateController::class, 'index']
)->name('admin.viewer-template');
Route::get('/management/notifications/viewers-notifications/list',[ViewerTemplateController::class, 'list'])->name('admin.viewer-template.list');
Route::post( '/management/notifications/viewers-notifications/store',[ViewerTemplateController::class, 'store'])->name('admin.viewer-template.store');
Route::put('/viewer-template/{id}', [ViewerTemplateController::class, 'update'])
    ->name('admin.viewer-template.update');

    Route::patch('/viewer-template/{id}/status', [
    ViewerTemplateController::class,
    'updateStatus'
])->name('admin.viewer-template.update-status');
Route::get('/viewer-template/{id}/print', [
    ViewerTemplateController::class,
    'printPdf'
])->name('admin.viewer-template.print');
// end

################### PDF ###################
Route::post('/generate-agent-info-pdf', [AgentPdfController::class, 'generate_agent_info_pdf'])->name('admin.generate-agent-info-pdf');

Route::get('/management/influencer', function () {
  return view('admin.management.reports.influencer');
})->name('admin.influencer');

Route::get('/management/credits', function () {
  return view('admin.management.reporting.credits');
})->name('admin.credits');

Route::get('/management/email-management', function () {
  return view('admin.management.email-management');
})->name('email-management');

Route::get('/management/sim-management', function () {
  return view('admin.management.sim-management');
})->name('sim-management');


Route::get('/support/pricing', function () {
  return view('admin.support.pricing');
})->name('pricing');

Route::get('/support/abbreviations', function () {
  return view('admin.support.abbreviations');
})->name('abbreviations');

Route::get('/support/classification-laws', function () {
  return view('admin.support.classification-laws');
})->name('classification-laws');

Route::get('/support/laws', function () {
  return view('admin.support.laws');
})->name('laws');

Route::get('/support/post', function () {
  return view('admin.support.post');
})->name('post');

Route::get('/website/global-notifications', function () {
  return view('admin.website.global-notifications');
})->name('global-notifications');

Route::get('/website/maintenance', function () {
  return view('admin.website.maintenance');
})->name('maintenance');

Route::get('/Analytics/publicpages', function () {
  return view('admin.Analytics.publicpages');
})->name('publicpages');

// Route::get('/Analytics/consoles',function(){
//     return view('admin.Analytics.consoles');
// })->name('consoles');

// Route::get('/Concierge/email-service-request', function () {
//   return view('admin.Concierge.email-service-request');
// })->name('email-service-request');

// Route::prefix('Concierge')->group(function () {});

Route::get('/Concierge/mobile-sim-request', function () {
  return view('admin.Concierge.mobile-sim-request');
})->name('mobile-sim-request');

// Route::get('/Concierge/product-request', function () {
//     return view('admin.Concierge.product-request');
// })->name('product-request');

Route::prefix('reports')->name('admin.')->group(function () {
  Route::get('/product-order-history', [ProductOrderController::class, 'orders'])->name('escort.orders');
  Route::get('/order-list', [ProductOrderController::class, 'orderList'])->name('escort.orders.list');
  Route::post('/order-complete', [ProductOrderController::class, 'orderComplete'])->name('escort.order.complete');
  Route::get('/order-details', [ProductOrderController::class, 'getOrderDetails'])->name('escort.order.details');
  Route::get('/print-order-details/{id}', [ProductOrderController::class, 'printOrderDetail'])->name('print.order.details');
});

Route::get('/concierge/visa-migration-request', [VisaMigrationRequestController::class, 'index'])->name('admin.visa.migration.index');
Route::get('/concierge/visa-migration-request/lists', [VisaMigrationRequestController::class, 'lists'])->name('admin.visa.migration.lists');
Route::post('/concierge/visa-migration-request/update/status', [VisaMigrationRequestController::class, 'updateStatus'])->name('admin.visa.migration.update.status');

Route::get('concierge/email-service-request', [EmailServiceController::class, 'index'])
  ->name('admin.email-service-request');

Route::get('concierge/email-service-request/list', [EmailServiceController::class, 'list'])
  ->name('admin.email-service-request.list');

Route::post('concierge/email-service-request', [EmailServiceController::class, 'updateStatus'])
  ->name('admin.email-service-request.status');


Route::get('/reporting/email-request', function () {
  return view('admin.reporting.email-request');
})->name('admin.email-request');

Route::get('/reporting/mobile-request', function () {
  return view('admin.reporting.mobile-request');
})->name('admin.mobile-request');

Route::get('/reporting/admin-product-request', function () {
  return view('admin.reporting.admin-product-request');
})->name('admin.admin-product-request');

Route::get('reports/punterbox', function () {
  return view('admin.reports.punterbox');
})->name('admin.punterbox');


Route::get('/management/competitor-database', function () {
  return view('admin.management.competitor-database');
})->name('admin.competitor-database');

Route::get('/management/memberships', function () {
  return view('admin.management.memberships');
})->name('admin.memberships');



Route::prefix('management')
  ->name('management.')
  ->group(function () {
    Route::prefix('statistics')->name('statistics.')->group(function () {
      Route::get('/report-email', [StatisticsController::class, 'emailReport'])->name('email');
      Route::get('/report-membership', [StatisticsController::class, 'membershipReport'])->name('membership');
      Route::get('/report-product', [StatisticsController::class, 'productReport'])->name('product');
      Route::get('/report-profile', [StatisticsController::class, 'profileReport'])->name('profile');
      Route::get('/report-sim', [StatisticsController::class, 'simReport'])->name('sim');
      Route::get('/report-tours', [StatisticsController::class, 'tourReport'])->name('tour');
    });

    Route::prefix('reporting')->name('reporting.')->group(function () {
      Route::get('/revenue', [ManagementReportingController::class, 'revenue'])->name('revenue');
      Route::get('/concierge-payments', [ConciergeReportController::class, 'index'])->name('concierge_payments');
      Route::get('/report-credit', [ManagementReportingController::class, 'creditReport'])->name('credit');
    });
  });

Route::prefix('administration')
  ->name('administration.')
  ->group(function () {
    Route::prefix('support-services')->name('support-services.')->group(function () {
      Route::get('/financial-report', [SupportServicController::class, 'financialReport'])->name('financial_report');
      Route::get('/process-payment', [SupportServicController::class, 'processPayment'])->name('process_payment');
      Route::get('/summary', [SupportServicController::class, 'summary'])->name('summary');
      Route::get('/summary/data', [SupportServicController::class, 'summaryData'])->name('summary_data');
    });
  });


Route::get('support-services/financial-report', function () {
  return view('admin.support-services.financial-report');
})->name('admin.financial-report');

Route::get('support-services/process-payment', function () {
  return view('admin.support-services.process-payment');
})->name('admin.process-payment');


Route::get('/reports/credit', function () {
  return view('admin.reports.credit');
})->name('admin.credit');



Route::get('/management/statistics/listings', function () {
  return view('admin.management.statistics.listings');
})->name('admin.listings');


Route::get('/management/legbox-report', function () {
  return view('admin.management.legbox-report');
})->name('admin.legbox-report');

Route::get('/management/logs-staff', function () {
  return view('admin.management.logs-staff');
})->name('admin.logs-staff');

Route::get('/management/manage-influencers', function () {
  return view('admin.management.influencer.manage-influencers');
})->name('admin.manage-influencers');

/*  Route::get('/management/manage-shareholders',function(){
    return view('admin.management.manage-shareholders.add-shareholder');
})->name('admin.manage-shareholders');
 */
Route::get('/management/dashboard', function () {
  return view('admin.management.dashboard');
})->name('admin.dashboard');

Route::get('reference-lookup', function () {
  return view('admin.reference-lookup.index');
})->name('admin.reference-lookup');



Route::get('/management/concierge', [ConciergeReportController::class, 'index'])->name('admin.concierge-reports.index');
Route::get('/management/concierge/report/{type?}', [ConciergeReportController::class, 'getReport'])->name('admin.report.details');
Route::post('/management/concierge/report/approve', [ConciergeReportController::class, 'approveReport'])->name('admin.report.approve');
// Route::post('/management/concierge/supplier/report/email', [ConciergeReportController::class, 'supplierReportEmail'])->name('admin.send.supplier.pdf');


// function () {
//   return view('admin.Concierge.payment-reconciliation');
// }

Route::get('/management/application', function () {
  return view('admin.management.logs.application');
})->name('admin.application');


Route::get('/management/revision', function () {
  return view('admin.management.logs.revision');
})->name('admin.revision');

Route::get('/management/security', function () {
  return view('admin.management.logs.security');
})->name('admin.security');


Route::get('/management/email-management', function () {
  return view('admin.management.email-management');
})->name('admin.email-management');

Route::get('/management/escorts-templates', function () {
  return view('admin.management.cms.escorts-templates');
})->name('admin.escorts-templates');

Route::get('/management/centres-templates', function () {
  return view('admin.management.cms.centres-templates');
})->name('admin.centres-templates');

Route::get('/management/operator-templates', function () {
  return view('admin.management.cms.operator-templates');
})->name('admin.operator-templates');

Route::get('/management/agent-templates', function () {
  return view('admin.management.cms.agent-templates');
})->name('admin.agent-templates');

Route::get('/management/shareholder-templates', function () {
  return view('admin.management.cms.shareholder-templates');
})->name('admin.shareholder-templates');

Route::get('/management/viewer-templates', function () {
  return view('admin.management.cms.viewer-templates');
})->name('admin.viewer-templates');

Route::get('/management/e4u-templates', function () {
  return view('admin.management.cms.e4u-templates');
})->name('admin.e4u-templates');

Route::get('/management/post-office', function () {
  return view('admin.management.post-office');
})->name('admin.post-office');


// Route::get('/notifications/global',function(){
//     return view('admin.notifications.global');
// })->name('admin.global');


// Route::get('/notifications/agents',function(){
//     return view('admin.notifications.agents');
// })->name('admin.agents');

// Route::get('/notifications/viewers',function(){
//     return view('admin.notifications.viewers');
// })->name('admin.viewers');


// Route::get('/notifications/escorts', function () {
//     return view('admin.notifications.escorts');
// })->name('admin.escorts');

// Route::get('/publications/blog', function () {
//     return view('admin.publications.blog.index');
// })->name('admin.blog');

Route::get('publications/alerts', function () {
  return view('admin.publications.alerts');
})->name('admin.alerts');


Route::get('feedback', [DashboardController::class, 'feedback'])
  ->name('admin.feedback');

Route::get('feedback-reports-ajax', [DashboardController::class, 'getSingleFeedbacktReport'])->name('admin.feedback-reports-ajax');


Route::get('feedback-list', [DashboardController::class, 'feedbackList'])
  ->name('admin.feedback.dataTable');

Route::post('feedback-status-change', [DashboardController::class, 'feedbackStatusChange'])
  ->name('admin.feedback.status.change');

Route::get('print-single-feedback-reports', [DashboardController::class, 'printSingleFeedbackReport'])->name('admin.print.single-feedback-reports');

Route::get('/management/punterbox-reports', function () {
  return view('admin.management.punterbox-report');
})->name('admin.punterbox-reports');

Route::get('/management/notebox', function () {
  return view('admin.management.reports.notebox');
})->name('admin.notebox');

Route::get('/management/notebox', [AdminNoteboxReportController::class, 'index'])->name('admin.notebox');
Route::get('/management/notebox/{id}', [AdminNoteboxReportController::class, 'show'])->name('admin.notebox.show');
Route::post('/management/notebox/status', [AdminNoteboxReportController::class, 'updateStatus'])->name('admin.notebox.updateStatus');

Route::get('/management/messages', function () {
  return view('admin.management.messages');
})->name('admin.messages');

Route::get('/switch-login/{id}', [ImpersonateController::class, 'switchLogin'])->name('admin.switch-to-child');
Route::get('back-to-parent', [ImpersonateController::class, 'backToParent'])->name('admin.back-to-parent');

//Agent Monthly repors
Route::get('management/fees/monthly-report', [AgentMonthlyReportController::class, 'monthlyReport'])->name('admin.agents-monthly-report');

Route::get('management/fees/monthly-report-list', [AgentMonthlyReportController::class, 'monthlyReportAjax'])->name('admin.fees.monthly-report-ajax');
Route::post('management/fees/view-monthly-report', [AgentMonthlyReportController::class, 'viewMonthlyReport'])->name('admin.fees.view.detail');
Route::post('management/fees/update-monthly-report', [AgentMonthlyReportController::class, 'updateMonthlyReportStatus'])->name('admin.fees.update.status.detail');
Route::post('management/fees/print-monthly-report', [AgentMonthlyReportController::class, 'printMonthlyFee'])->name('admin.print.monthly.fee');
Route::post('management/fees/query', [AgentMonthlyReportController::class, 'viewQuery'])->name('admin.fees.view.query');
Route::post('management/fees/pay-detail', [AgentMonthlyReportController::class, 'viewPayAgentreport'])->name('admin.fees.view.pay-detail');
Route::post('management/fees/print-pay-detail', [AgentMonthlyReportController::class, 'printPayAgentreport'])->name('admin.fees.print.pay-detail');


//SEO in OC(M)

Route::get('management/seo', [SeoManagementController::class, 'seoManagement'])->name('admin.seo');
Route::get('management/seo/data', [SeoManagementController::class, 'getSeoData'])->name('admin.seo.data');
Route::post('management/seo', [SeoManagementController::class, 'saveSeoData'])->name('admin.seo.save');
// Operator Monthly Report

Route::get('management/operator/monthly-fee-reports', [OperatorMonthlyReportController::class, 'monthlyReport'])->name('admin.monthly-fee-reports');
Route::get('management/operator/monthly-report-list', [OperatorMonthlyReportController::class, 'monthlyReportAjax'])->name('admin.operator.monthly-report-ajax');
Route::post('management/operator/view-monthly-report', [OperatorMonthlyReportController::class, 'viewMonthlyReport'])->name('admin.operator.view.monthly.detail');
Route::post('management/operator/update-monthly-report', [OperatorMonthlyReportController::class, 'updateMonthlyReportStatus'])->name('admin.operator.update.status.detail');
Route::post('management/operator/print-monthly-report', [OperatorMonthlyReportController::class, 'printMonthlyFee'])->name('admin.print.monthly.operator.report');
Route::post('management/operator/query', [OperatorMonthlyReportController::class, 'viewQuery'])->name('admin.operator.view.query');
Route::post('management/operator/pay-detail', [OperatorMonthlyReportController::class, 'viewPayOperatorRreport'])->name('admin.operator.view.pay-detail');
Route::post('management/operator/print-pay-detail', [OperatorMonthlyReportController::class, 'printPayOperatorReport'])->name('admin.operator.print.pay-detail');

Route::post('/management/update-password', [StaffController::class, 'updatePassword'])->name('admin.update.password');
