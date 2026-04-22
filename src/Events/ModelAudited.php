<?php

namespace ashupithava\ModelAuditor\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use ashupithava\ModelAuditor\Models\Audit;

class ModelAudited
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Audit $audit,
        public readonly Model $model,
    ) {}
}
