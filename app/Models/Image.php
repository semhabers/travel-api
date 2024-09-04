<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Image extends Model
{
    use HasFactory;

    protected $fillable = ['filename'];

    public static function booted(): void {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function Step(): BelongsTo{
        return $this->belongsTo(Step::Class);
    }

    public function Journey(): BelongsTo{
        return $this->belongsTo(Journey::class);
    }
}
