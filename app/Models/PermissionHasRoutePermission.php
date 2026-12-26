<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PermissionHasRoutePermission extends Pivot
{
    public $incrementing = true;
}
