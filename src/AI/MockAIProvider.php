<?php

namespace AutomationToolkit\Atomation\AI;

class MockAIProvider implements AIProviderInterface {
    public function generate(string $prompt): string {
        return "AI generated content for prompt" . $prompt;
    }
}