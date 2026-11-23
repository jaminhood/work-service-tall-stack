<?php

use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Route;

Route::redirect('admin', 'admin/dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

  Route::view('dashboard', 'dashboard')->name('dashboard');
  Volt::route('categories', 'pages.admin.categories')->name('categories');
  Volt::route('categories/{category}', 'pages.admin.category')->name('categories.show');

  Route::prefix('team')->name('team.')->group(function () {
    Volt::route('permissions', 'pages.admin.team.permissions')->name('permissions');
    Volt::route('roles', 'pages.admin.team.roles')->name('roles');
    Volt::route('users', 'pages.admin.team.users')->name('users');
  });

  Route::prefix('pages')->name('pages.')->group(function () {
    Volt::route('/', 'pages.admin.pages.pages')->name('index');
    Volt::route('menus', 'pages.admin.pages.menus')->name('menus');
  });

  Volt::route('n-contact-us', 'pages.admin.n-contact-us')->name('n-contact-us');
  Volt::route('n-applicants', 'pages.admin.n-applicants')->name('n-applicants');
  Volt::route('n-orders', 'pages.admin.n-orders')->name('n-orders');
  // AUTO-GENERATED-ROUTES
});
