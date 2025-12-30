<?php

namespace AutomationToolkit\Automation\AI;

use AutomationToolkit\Automation\AI\AIProviderInterface;

class GenerateContentAction implements AIProviderInterface {
    protected AIProviderInterface $ai;
    protected string $prompt;

    public function __construct(AIProviderInterface $ai, string $prompt) {
        $this->ai = $ai;
        $this->prompt = $prompt;
    }

    public function execute(mixed $trigger): void {
        /* $content = $this->ai->generate($this->prompt);
        logger()->info('AI Content Generated: ', ['content' => $content]); */

        if(! config('automation.ai.enabled')) {
            logger()->info('AI is disabled, using fallback content');
            $content = config('automation.ai.fallback_text');
        } else {
            try {
                $content = $this->ai->generate($this->prompt);
            } catch (\Throwable $e) {
                logger()->error('AI Failed: ', ['error' => $e->getMessage()]);

                $content = config('automation.ai.fallback_text');
            }
        }
        logger()->info('Final AI Content: ', ['content' => $content]);
    }
}