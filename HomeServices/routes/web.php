<?php

use App\Http\Controllers\SearchController;
use App\Http\Livewire\Admin\AdminAddServiceCategoryComponent;
use App\Http\Livewire\Admin\AdminAddServiceComponent;
use App\Http\Livewire\Admin\AdminAddSlideComponent;
use App\Http\Livewire\Admin\AdminContactComponent;
use App\Http\Livewire\Admin\AdminDashboardComponent;
use App\Http\Livewire\Admin\AdminEditServiceCategoryComponent;
use App\Http\Livewire\Admin\AdminEditServiceComponent;
use App\Http\Livewire\Admin\AdminEditSlideComponent;
use App\Http\Livewire\Admin\AdminServiceCategoryComponent;
use App\Http\Livewire\Admin\AdminServiceComponent;
use App\Http\Livewire\Admin\AdminServiceProvidersComponent;
use App\Http\Livewire\Admin\AdminServicesByCategoryComponent;
use App\Http\Livewire\Admin\AdminSliderComponent;
use App\Http\Livewire\ChangeLocationComponent;
use App\Http\Livewire\ContactComponent;
use App\Http\Livewire\Customer\CustomerDashboardComponent;
use App\Http\Livewire\HomeComponent;
use App\Http\Livewire\ServiceCategoriesComponent;
use App\Http\Livewire\ServiceDetailsComponent;
use App\Http\Livewire\ServicesByCategoryComponent;
use App\Http\Livewire\Sprovider\EditSproviderProfileComponent;
use App\Http\Livewire\Sprovider\SproviderDashboardComponent;

use App\Http\Livewire\Sprovider\SproviderProfileComponent;
use Illuminate\Support\Facades\Route;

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
//Route::middleware([
//    'auth:sanctum',
//    config('jetstream.auth_session'),
//    'verified'
//])->group(function () {
//    Route::get('/dashboard', function () {
//        return view('dashboard');
//    })->name('dashboard');
//});
//Route::get('/', function () {
//    return view('welcome');
//});



Route::get('/',HomeComponent::class)->name('home');

Route::get('service-categories',ServiceCategoriesComponent::class)->name('home.service_categories');

Route::get('/{category_slug}/services',ServicesByCategoryComponent::class)->name('home.services_by_category');

Route::get('service/{service_slug}',ServiceDetailsComponent::class)->name('home.service_details');

Route::get('autocomplete',[SearchController::class,'autocomplete'])->name('autocomplete');
Route::post('/search',[SearchController::class,'searchService'])->name('searchService');

Route::get('/change-location',ChangeLocationComponent::class)->name('home.change-location');

Route::get('contact-us',ContactComponent::class)->name('home.contact');



// For Customer
Route::middleware(['auth:sanctum','verified'])->group(function (){
    Route::get('customer/dashboard',CustomerDashboardComponent::class)->name('customer.dashboard');
});


// For Service Provider
Route::middleware(['auth:sanctum','verified','authsprovider'])->group(function (){
    Route::get('sprovider/dashboard',SproviderDashboardComponent::class)->name('sprovider.dashboard');
    Route::get('sprovider/profile',SproviderProfileComponent::class)->name('sprovider.profile');
    Route::get('sprovider/edit-profile',EditSproviderProfileComponent::class)->name('sprovider.edit_profile');
});


// For Admin
Route::middleware(['auth:sanctum','verified','authadmin'])->group(function (){
    Route::get('admin/dashboard',AdminDashboardComponent::class)->name('admin.dashboard');

    ########## Services Category ##########
    Route::get('admin/service-categories',AdminServiceCategoryComponent::class)->name('admin.service_categories');
    Route::get('admin/service-categories/add',AdminAddServiceCategoryComponent::class)->name('admin.add_service_categories');
    Route::get('admin/service-category/edit/{category_id}',AdminEditServiceCategoryComponent::class)->name('admin.edit_service_category');

    ########## Services ##########
    Route::get('admin/all-services',AdminServiceComponent::class)->name('admin.all-services');
    Route::get('admin/{category_slug}/services',AdminServicesByCategoryComponent::class)->name('admin.services_by_category');
    Route::get('admin/service_add',AdminAddServiceComponent::class)->name('admin.add_service');
    Route::get('admin/service_edit/{service_id}',AdminEditServiceComponent::class)->name('admin.edit_service');

    ########## Slider ##########
    Route::get('admin/slider',AdminSliderComponent::class)->name('admin.slider');
    Route::get('admin/slid/add',AdminAddSlideComponent::class)->name('admin.add_slider');
    Route::get('admin/slid/edit/{slider_id}',AdminEditSlideComponent::class)->name('admin.edit_slider');


    ########## Contact ##########

    Route::get('admin/contact',AdminContactComponent::class)->name('admin.contact');

    ##############
    Route::get('admin/service-provider',AdminServiceProvidersComponent::class)->name('admin.service_providers');

});
