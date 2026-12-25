<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Scopes\CheckInstansi;
use Carbon\Carbon;

class Forum extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'forum';

    protected $fillable = ['judul', 'isi', 'user_id', 'instansi_id'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function staticMode()
    {
        return [
            'mode' => 'forum'
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new CheckInstansi);
        //static::addGlobalScope(new CheckInstansiNullScope);
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function komentar()
    {
        return $this->hasMany(ForumKomentar::class, 'forum_id', 'id');
    }

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function getRingkasanIsiAttribute()
    {
        return Str::words(strip_tags($this->isi), 25, ' ....');
    }

    public function getWaktuCreateAttribute()
    {
        return Carbon::parse($this->created_at)->isoFormat('DD MMMM YYYY');
    }
}
