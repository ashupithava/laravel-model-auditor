<?php

namespace ashupithava\ModelAuditor\Observers;

use Illuminate\Database\Eloquent\Model;
use ashupithava\ModelAuditor\Events\ModelAudited;
use ashupithava\ModelAuditor\Facades\Auditor;
use ashupithava\ModelAuditor\Models\Audit;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'created', [], $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $dirty = $model->getDirty();
        $changed = $this->filterAuditableFields($model, $dirty);

        if (empty($changed)) {
            return;
        }

        $oldValues = array_intersect_key($model->getOriginal(), $changed);

        $this->record($model, 'updated', $oldValues, $changed);
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'deleted', $model->getOriginal(), []);
    }

    public function restored(Model $model): void
    {
        $this->record($model, 'restored', [], $model->getAttributes());
    }

    private function record(Model $model, string $event, array $oldValues, array $newValues): void
    {
        if (! Auditor::isEnabled()) {
            return;
        }

        $audit = Audit::create([
            'user_id'        => $this->resolveUserId(),
            'user_type'      => $this->resolveUserType(),
            'auditable_type' => get_class($model),
            'auditable_id'   => $model->getKey(),
            'event'          => $event,
            'old_values'     => $oldValues,
            'new_values'     => $newValues,
            'reason'         => Auditor::flushReason(),
            'ip_address'     => request()?->ip(),
            'user_agent'     => request()?->userAgent(),
        ]);

        event(new ModelAudited($audit, $model));
    }

    private function filterAuditableFields(Model $model, array $dirty): array
    {
        $include = $model->auditInclude();
        $exclude = $model->auditExclude();

        if (! empty($include)) {
            $dirty = array_intersect_key($dirty, array_flip($include));
        }

        return array_diff_key($dirty, array_flip($exclude));
    }

    private function resolveUserId(): mixed
    {
        return auth()->id();
    }

    private function resolveUserType(): ?string
    {
        return auth()->check() ? get_class(auth()->user()) : null;
    }
}
