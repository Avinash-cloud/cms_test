<?php

namespace App\Observers;

use Illuminate\Support\Str;

class SlugObserver
{
    public function creating($model)
    {
        $model->slug = $this->generateSlug($model);
    }

    public function updating($model)
    {
        if ($model->isDirty('title')) {
            $model->slug = $this->generateSlug($model, $model->id);
        }
    }

    private function generateSlug($model, $ignoreId = null)
    {
        $base = Str::slug($model->title);
        $slug = $base;
        $i = 1;

        while ($model->newQuery()
            ->where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
