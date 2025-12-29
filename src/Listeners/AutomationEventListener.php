<?php

namespace AutomationToolkit\Automation\Listeners;

use AutomationToolkit\Automation\AutomationManager;

class AutomationEventListener {
    public function handle(object $event): void {
        AutomationManager::when($event)->run();
    }
}