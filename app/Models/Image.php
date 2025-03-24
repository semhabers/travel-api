<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Image extends Model
{
    protected $fillable = ['filename'];

    public $incrementing = false;

//    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static function booted(): void {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function Step(): BelongsTo{
        return $this->belongsTo(Step::Class);
    }
}
