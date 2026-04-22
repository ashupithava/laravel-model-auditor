<?php

namespace ashupithava\ModelAuditor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Audit extends Model
{
    protected $table = 'audits';

    protected $fillable = [
        'user_id',
        'user_type',
        'auditable_type',
        'auditable_id',
        'event',
        'old_values',
        'new_values',
        'reason',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * The model that was audited.
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * The user who triggered the change.
     */
    public function user(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get a human-readable diff of the changes.
     */
    public function diff(): array
    {
        $diff = [];

        foreach ($this->new_values as $field => $newValue) {
            $diff[$field] = [
                'old' => $this->old_values[$field] ?? null,
                'new' => $newValue,
            ];
        }

        return $diff;
    }

    /**
     * Check if a specific field was changed in this audit.
     */
    public function changedField(string $field): bool
    {
        return array_key_exists($field, $this->new_values ?? []);
    }
}
