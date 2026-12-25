<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;

class CachedUserProvider extends EloquentUserProvider
{
    public function retrieveById($identifier)
    {
        $cacheKey = 'user_' . $identifier;

        return cache()->remember($cacheKey, now()->addHours(8), function () use ($identifier) {
            $model = $this->createModel();

            return $this->newModelQuery($model)
                ->with('user')
                ->where($model->getAuthIdentifierName(), $identifier)
                ->first();
        });
    }
}
