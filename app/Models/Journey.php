<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * Post
 *
 * @mixin Eloquent
 */
class Journey extends Model
{
    use HasFactory;
    use HasUuids;
    protected  $fillable = ['name', 'description'];
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static function booted(): void {
        static::creating(function ($model) {
            $model->id = Str::uuid();
            $model->user_id = \Auth::user()->id;
        });
    }

    public function StartDate(): \DateTime{
        $firstStep = $this->Steps()->orderBy('eventDayTime')->first();
        return $firstStep->eventDayTime;
    }

    public function EndDate(): \DateTime{
        $firstStep = $this->Steps()->orderBy('eventDayTime', 'desc')->first();
        return $firstStep->eventDayTime;
    }

    public function Steps(): HasMany {
        return $this->hasMany(Step::class);
    }

    public function User(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function Image(): BelongsTo{
        return $this->belongsTo(Image::class, 'image_id');
    }
}
