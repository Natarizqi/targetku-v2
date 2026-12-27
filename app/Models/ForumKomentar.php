<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Concerns\BelongsToTenantViaParent;

use Carbon\Carbon;

class ForumKomentar extends Model
{
    use BelongsToTenantViaParent;
    use HasFactory;
    use SoftDeletes;

    protected $table = 'forum_komentar';

    protected $fillable = ['forum_id', 'user_id', 'komentar', 'status', 'parent_id'];

    public function tenantParentRelation(): string
    {
        return 'forum';
    }

    public function forum()
    {
        return $this->belongsTo(Forum::class, 'forum_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function getWaktuKomentarAttribute()
    {
        $waktu = $this->created_at;

        return Carbon::parse($waktu)->diffForHumans();
    }

    public function child()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
