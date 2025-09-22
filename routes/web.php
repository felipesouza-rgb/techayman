<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\CompanyComponent;
use App\Http\Livewire\ProjectComponent;
use App\Http\Livewire\DashboardComponent;
use App\Http\Livewire\BacklogComponent;
use App\Http\Livewire\ChangelogComponent;
use App\Http\Livewire\ReminderComponent;
use Livewire\Livewire;


Route::get('/', function() {
    return view('dashboard');
});

Route::get('/dashboard', DashboardComponent::class)->name('dashboard');
Route::get('/', DashboardComponent::class);

Route::get('/companies', CompanyComponent::class)->name('companies');
Route::get('/projects', ProjectComponent::class)->name('projects');
Route::get('/backlogs', BacklogComponent::class)->name('backlogs');
Route::get('/changelogs', ChangelogComponent::class)->name('changelogs');
Route::get('/reminders', ReminderComponent::class)->name('reminders');
