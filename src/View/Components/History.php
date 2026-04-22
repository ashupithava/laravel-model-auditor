<?php

namespace ashupithava\ModelAuditor\View\Components;

use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;
use ashupithava\ModelAuditor\Concerns\Auditable;

class History extends Component
{
    public function __construct(
        public Model $model,
        public int $perPage = 10,
        public bool $showUser = true,
        public bool $showReason = true,
        public bool $showIp = false,
    ) {
        if (! in_array(Auditable::class, class_uses_recursive($model))) {
            throw new \InvalidArgumentException(
                get_class($model).' must use the Auditable trait to show audit history.'
            );
        }
    }

    public function render()
    {
        return view('auditor::components.history', [
            'audits' => $this->model->audits()->paginate($this->perPage),
        ]);
    }
}
