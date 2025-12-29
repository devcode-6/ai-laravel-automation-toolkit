<?php

namespace AutomationToolkit\Automation;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facade\Event;
use AutomationToolkit\Automation\Listeners\AutomationEventListener;

class AutomationServiceProvider extends ServiceProvider {
    public function register(): void {

    }

    public function boot(): void {
        Event::listen('*', AutomationEventListener::class);
    }
}