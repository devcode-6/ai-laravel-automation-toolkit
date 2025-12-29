<?php

namespace AutomationToolkit\Automation\DispatchJobAction;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Bus;


class DispatchJobAction implements ActionInterface {
    public function __construct(
        ShouldQueue $job
    ){}

    public function execute(mixed $trigger): void {
        Bus::dispatch($this->job);
    }
}
