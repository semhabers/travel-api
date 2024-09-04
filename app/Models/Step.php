<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Step extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'latitude', 'longitude', 'description', 'eventDayTime'];

    public static function booted(): void {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function Journey(): BelongsTo{
        return $this->belongsTo(Journey::class);
    }

    public function Days(): int{
        return 0;
    }

    public function Image(): HasMany{
        return $this->hasMany(Image::class);
    }
}
