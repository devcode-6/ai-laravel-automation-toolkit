<?php

namespace AutomationToolkit\Automation\Actions;

use Illuminate\Support\Facades\Log;

class LogAction implements ActionInterface {
    public function __construct(
        protected string $message
    ){}

    public function execute(mixed $trigger): void {
        Log::info($this->message, [
            'trigger' => $trigger,
        ]);
    }
}