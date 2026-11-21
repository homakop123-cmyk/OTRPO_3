<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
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
}
