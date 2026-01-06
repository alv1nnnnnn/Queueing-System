<?php

use App\Livewire\Queue\CallNext;
use App\Livewire\Queue\DisplayBoard;
use App\Livewire\Queue\GetNumber;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/queue', GetNumber::class);
Route::get('/queue/staff', CallNext::class);
Route::get('/queue/display', DisplayBoard::class);
