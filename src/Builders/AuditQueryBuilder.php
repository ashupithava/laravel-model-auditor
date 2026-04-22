<?php

namespace ashupithava\ModelAuditor\Builders;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use ashupithava\ModelAuditor\Models\Audit;

class AuditQueryBuilder
{
    protected \Illuminate\Database\Eloquent\Builder $query;

    public function __construct(protected Model $model)
    {
        $this->query = Audit::where('auditable_type', get_class($model))
            ->where('auditable_id', $model->getKey())
            ->latest();
    }

    /**
     * Filter audits that changed a specific field.
     */
    public function field(string $field): static
    {
        $this->query->whereJsonContainsKey('new_values->'.$field);

        return $this;
    }

    /**
     * Filter by event type: created, updated, deleted, restored.
     */
    public function event(string $event): static
    {
        $this->query->where('event', $event);

        return $this;
    }

    /**
     * Filter audits made by a specific user.
     */
    public function byUser(int $userId): static
    {
        $this->query->where('user_id', $userId);

        return $this;
    }

    /**
     * Filter audits after a given date.
     */
    public function since(string|Carbon $date): static
    {
        $this->query->where('created_at', '>=', Carbon::parse($date));

        return $this;
    }

    /**
     * Filter audits before a given date.
     */
    public function before(string|Carbon $date): static
    {
        $this->query->where('created_at', '<=', Carbon::parse($date));

        return $this;
    }

    /**
     * Filter audits within a date range.
     */
    public function between(string|Carbon $from, string|Carbon $to): static
    {
        return $this->since($from)->before($to);
    }

    /**
     * Filter audits that have a reason attached.
     */
    public function withReason(): static
    {
        $this->query->whereNotNull('reason');

        return $this;
    }

    /**
     * Limit the number of results.
     */
    public function limit(int $count): static
    {
        $this->query->limit($count);

        return $this;
    }

    /**
     * Execute the query and return a collection of Audit models.
     */
    public function get(): Collection
    {
        return $this->query->get();
    }

    /**
     * Return the first matching audit.
     */
    public function first(): ?Audit
    {
        return $this->query->first();
    }

    /**
     * Return the count of matching audits.
     */
    public function count(): int
    {
        return $this->query->count();
    }

    /**
     * Paginate results.
     */
    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->query->paginate($perPage);
    }
}
