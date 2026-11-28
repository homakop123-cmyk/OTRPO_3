<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class Locomotive extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'description',
        'characteristics',
        'details',
        'production_start',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'production_start' => 'date',
        ];
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => mb_strtoupper($value),
        );
    }

    protected function type(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => Str::title($value),
        );
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Проверка прав на уровне модели (Events / Closures)
    protected static function booted(): void
    {
        static::updating(function (Locomotive $locomotive) {
            if (Auth::check() && Gate::denies('update-locomotive', $locomotive)) {
                return false;
            }
        });

        static::deleting(function (Locomotive $locomotive) {
            if (! Auth::check()) {
                return;
            }

            $ability = $locomotive->isForceDeleting() ? 'force-delete-locomotive' : 'delete-locomotive';

            if (Gate::denies($ability, $locomotive)) {
                return false;
            }
        });

        static::restoring(function (Locomotive $locomotive) {
            if (Auth::check() && Gate::denies('restore-locomotive')) {
                return false;
            }
        });
    }
}
