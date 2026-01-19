<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

trait HasTranslation
{
    public function translations(): HasMany
    {
        $related = app(Translation::class);

        $related->setTable(Str::singular($this->getTable()) . '_translations');
        $related->fillable($this->translationFillable ?? []);
        $related->setCasts($this->translationCasts ?? []);

        return $this->newHasMany(
            $related->newQuery(), $this, $related->getTable() . '.' . $this->getForeignKey(), $this->getKeyName()
        );
    }

    public function getTranslationFillable(): array
    {
        return $this->translationFillable;
    }
}
