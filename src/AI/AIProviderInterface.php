<?php

namespace AutomationToolkit\Automation\AI;

interface AIProviderInterface {
    public function generate(string $prompt): string;
}