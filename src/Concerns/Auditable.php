<?php

namespace ashupithava\ModelAuditor\Concerns;

use ashupithava\ModelAuditor\Builders\AuditQueryBuilder;
use ashupithava\ModelAuditor\Models\Audit;
use ashupithava\ModelAuditor\Observers\AuditObserver;

trait Auditable
{
    /**
     * Boot the trait and register the observer automatically.
     */
    public static function bootAuditable(): void
    {
        static::observe(AuditObserver::class);
    }

    /**
     * Columns that should never be audited (e.g. timestamps, passwords).
     * Override in your model to customise.
     */
    public function auditExclude(): array
    {
        return array_merge(
            ['created_at', 'updated_at', 'deleted_at'],
            $this->auditExcludeFields ?? []
        );
    }

    /**
     * Only audit these columns. If empty, all columns (minus excluded) are audited.
     * Override in your model to customise.
     */
    public function auditInclude(): array
    {
        return $this->auditIncludeFields ?? [];
    }

    /**
     * Polymorphic relation to all audits for this model instance.
     */
    public function audits(): AuditQueryBuilder
    {
        return new AuditQueryBuilder($this);
    }

    /**
     * Restore the model to the state captured in a given audit.
     */
    public function rollbackTo(int $auditId): bool
    {
        $audit = Audit::findOrFail($auditId);

        if ($audit->auditable_type !== static::class || $audit->auditable_id != $this->getKey()) {
            throw new \InvalidArgumentException('Audit does not belong to this model.');
        }

        return \DB::transaction(function () use ($audit) {
            $this->fill($audit->old_values)->save();

            return true;
        });
    }

    /**
     * Get the latest audit record for this model.
     */
    public function latestAudit(): ?Audit
    {
        return Audit::where('auditable_type', static::class)
            ->where('auditable_id', $this->getKey())
            ->latest()
            ->first();
    }
}
