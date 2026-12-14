<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/kategoriler', 'pages::categories')->name('categories');
Route::livewire('/hizmet-veren/{user:slug}', 'pages::providers.show')->name('providers.show');
Route::livewire('/bahsis', 'pages::tip')->name('tip');
