<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CachedUserProvider extends EloquentUserProvider
{
    public function retrieveById($identifier)
    {
        $cacheKey = 'user_' . $identifier;

        return cache()->remember($cacheKey, now()->addHours(8), function () use ($identifier) {
            $model = $this->createModel();

            return $this->newModelQuery($model)
                ->with([
                    'user' => static function (MorphTo $morphTo): void {
                        $morphTo->withoutGlobalScopes();
                    },
                ])
                ->where($model->getAuthIdentifierName(), $identifier)
                ->first();
        });
    }
}
