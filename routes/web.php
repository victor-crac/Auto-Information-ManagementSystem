<?php

use App\Livewire\Company\CompleteProfile;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\RolesTable;
use App\Livewire\CreateRole;
use App\Livewire\RolesEdit;
use App\Livewire\ManageUserRoles;
use App\Livewire\Admin\CreateCompany;
use App\Livewire\Company\Director;
use App\Models\Company;
use App\Livewire\PermitBatchListComponent;
use App\Livewire\PermitBookingFormComponent;
use App\Livewire\MyBookingsComponent;
use App\Livewire\Admin\PermitBatchManagerComponent;
use App\Livewire\Admin\CreateEvents;
use App\Livewire\Company\Register;
use App\Livewire\Events\ListEvents;
use App\Livewire\Admin\DocumentUpload;
use App\Livewire\Company\Documents;
use App\Livewire\Admin\ManageDocuments;
use App\Livewire\Admin\Invoices\UploadInvoice;
use App\Livewire\Certificates\Index;
use App\Http\Controllers\CertificateController;
use App\Livewire\Admin\MembershipPayment;
use App\Livewire\Calendar;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/invoices/upload', UploadInvoice::class)->name('invoices.upload');
});


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified','complete-profile'])
    ->name('dashboard');
// Certificates
Route::get('/admin/certificates', Index::class)
    ->name('certificates.index');
Route::get('/certificate/verify/{uuid}', [CertificateController::class, 'verify'])->name('verify.certificate');

Route::get('/companies/{company}/add-director', function (Company $company) {
    return view('livewire.company.add-director', compact('company'));
})->name('livewire.company.add-director');


//Track membership

Route::get('/membership-payments', MembershipPayment::class)
    ->name('membership.payments');

// Alternative route with parameter for specific year
Route::get('/membership-payments/{year?}', MembershipPayment::class)
    ->name('membership.payments.year')
    ->where('year', '[0-9]{4}');

Route::middleware(['auth'])->get('/admin/permits', PermitBatchManagerComponent::class)->name('admin.permits');

Route::get('/roles', RolesTable::class)->name('roles.index');
Route::get('/roles/create', CreateRole::class)->name('roles.create');
Route::get('/roles/{role}/edit', RolesEdit::class)->name('roles.edit');
Route::get('/manage-user-roles', ManageUserRoles::class)->name('users.roles');

Route::get('/admin/create-company', CreateCompany::class)->name('admin.create-company');
Route::get('/add-director',Director::class)->name('livewire.company.director');
///Documents Module
Route::get('/company/documents', Documents::class)->name('company.documents');
Route::get('/admin/documents/upload', DocumentUpload::class)->name('admin.documents.upload');
Route::get('/admin/documents', ManageDocuments::class)->name('admin.documents');



//certificates
use App\Livewire\Company\CompanyCertificate;

Route::middleware('auth')->group(function () {
    Route::get('/member/certificate', CompanyCertificate::class)->name('member.certificate');
    // Other authenticated routes
});

use App\Livewire\Company\CompanyInvoice;
Route::middleware('auth')->group(function () {
    Route::get('/member/invoice', CompanyInvoice::class)->name('member.invoice');
    // Other authenticated routes
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/permits', PermitBatchListComponent::class)->name('permits.index');
    Route::get('/permits/{batch}/book', PermitBookingFormComponent::class)->name('permits.book');
    Route::get('/my-bookings', MyBookingsComponent::class)->name('permits.my');

    // Events
    Route::get('/admin/events/create', CreateEvents::class)->name('admin.events.create');
    Route::get('/company/register', Register::class)->name('company.register');
    // with id
    Route::get('/company/register/{eventId}', Register::class)->name('company.register');
    //list events
     Route::get('/events', ListEvents::class)->name('events.list');
    Route::get('/events/{eventId}/register', Register::class)->name('events.register');
    Route::get('/calendar', Calendar::class)->name('calendar.view');
    //INVOICES



});


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});


//pdf



// Route for profile completion
Route::get('/company/complete-profile', CompleteProfile::class)
    ->name('company.profile.complete');



require __DIR__.'/auth.php';
