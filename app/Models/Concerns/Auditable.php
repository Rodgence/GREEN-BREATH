<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            AuditLog::record('created', $model, [], $model->getAttributes());
        });

        static::updated(function ($model) {
            $changes = collect($model->getChanges())
                ->except(['updated_at', 'remember_token'])
                ->all();

            if ($changes === []) {
                return;
            }

            $original = collect($model->getOriginal())
                ->only(array_keys($changes))
                ->all();

            AuditLog::record('updated', $model, $original, $changes);
        });

        static::deleted(function ($model) {
            AuditLog::record('deleted', $model, $model->getOriginal(), []);
        });
    }

    public function auditLabel(): string
    {
        return class_basename($this).' #'.$this->getKey();
    }
}
