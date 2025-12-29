<?php

namespace AutomationToolkit\Automation;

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

    public function then(callable $action): self
    {
        $this->actions[] = $action;

        return $this;
    }

    public function run(): void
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
    }

}