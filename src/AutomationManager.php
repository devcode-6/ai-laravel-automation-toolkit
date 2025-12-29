<?php

namespace AutomationToolkit\Automation;

use AutomationToolkit\Automation\Actions\ActionInterface;

class AutomationManager {
    protected mixed $trigger = null;
    protected mixed $condition = null;
    protected array $actions = [];

    public static function when(mixed $trigger): self {
        $instance = new self();
        $instance->trigger = $trigger;

        return $instance;
    }

    public function if(callable $condition): self
    {
        $this->condition = $condition;

        return $this;
    }

    // public function then(callable $action): self
    public function then(ActionInterface $action): self
    {
        $this->actions[] = $action;

        return $this;
    }

    protected function shouldRun(): bool
    {
        if ($this->condition === null) {
            return true;
        }

        return (bool) call_user_func($this->condition, $this->trigger);
    }

    public function run(): void
    {
        if (! $this->shouldRun()) {
            return;
        }

        foreach ($this->actions as $action) {
            call_user_func($action, $this->trigger);
        }
    }

    /* public function run(): void
    {
        // 1. Check condition (if exists)
        if ($this->condition) {
            $result = call_user_func($this->condition, $this->trigger);

            if ($result !== true) {
                return;
            }
        }

        // 2. Execute all actions
        foreach ($this->actions as $action) {
            call_user_func($action, $this->trigger);
        }
    } */

}