<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Volt::route('/', 'welcome')->name('home');
Volt::route('/ai-insights', 'ai-insights')->name('ai-insights');


