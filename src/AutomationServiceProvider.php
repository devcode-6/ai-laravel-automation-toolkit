<?php

namespace AutomationToolkit\Automation;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facade\Event;
use AutomationToolkit\Automation\Listeners\AutomationEventListener;

class AutomationServiceProvider extends ServiceProvider {
    public function register(): void {

    }

    public function boot(): void {
        $this->publishes([
            __DIR__ . '/../config/automation.php' => config_path('automation.php')
        ], 'automation-config');
        
        Event::listen('*', AutomationEventListener::class);
    }
}