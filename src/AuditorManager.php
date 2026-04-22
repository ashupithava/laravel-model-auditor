<?php

namespace ashupithava\ModelAuditor;

class AuditorManager
{
    protected ?string $reason = null;
    protected bool $enabled = true;

    /**
     * Set a reason that will be attached to the next recorded audit.
     */
    public function withReason(string $reason): static
    {
        $this->reason = $reason;

        return $this;
    }

    /**
     * Retrieve and clear the current reason (consumed once per audit).
     */
    public function flushReason(): ?string
    {
        $reason = $this->reason;
        $this->reason = null;

        return $reason;
    }

    public function disable(): void
    {
        $this->enabled = false;
    }

    public function enable(): void
    {
        $this->enabled = true;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * Run a callback without recording any audits.
     */
    public function withoutAuditing(callable $callback): mixed
    {
        $this->disable();

        try {
            return $callback();
        } finally {
            $this->enable();
        }
    }
}
