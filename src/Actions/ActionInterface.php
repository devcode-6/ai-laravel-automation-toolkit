<?php

namespace AutomationToolkit\Automation\Actions;

// use

interface ActionInterface {
    public function execute(mixed $trigger): void;
}