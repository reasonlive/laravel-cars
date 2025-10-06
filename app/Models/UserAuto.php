<?php

namespace App\Models;

use App\Enums\UserAuto\BodyType;
use App\Enums\UserAuto\EngineType;
use App\Enums\UserAuto\FuelType;
use App\Enums\UserAuto\KppType;
use App\Enums\UserAuto\PrivodType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAuto extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'data' => 'array',
        'media' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getFuelType(): string
    {
        if ($type = $this->oil_type) {
            return strtolower(FuelType::getName(FuelType::from(strtoupper($type))));
        }
        else if ($type = $this->engine_type) {
            return strtolower(EngineType::getName(EngineType::from(strtoupper($type))));
        }
        else {
            return 'бензин';
        }
    }

    public function getFullName(): string
    {
        return strtoupper($this->brand) . ' ' . $this->model . ' ' . $this->engine_name . ' ' . $this->privod;
    }

    public function getCharacteristics(): string
    {
        return $this->engine_vol * 1000
            . ' см. куб. '
            . $this->getFuelType()
            . ', '
            . $this->engine_power
            . 'л.с. '
            . $this->engine_name
            . ', '
            . ($this->year ? ($this->year . ' г.') : '');
    }

    public function getKpp($locale = 'ru'): string|null
    {
        return $this->kpp ? KppType::getName($this->kpp, $locale) : null;
    }

    public function getBodyType($locale = 'ru'): string|null
    {
        return $this->type_kuzov ? BodyType::getName($this->type_kuzov, $locale) : null;
    }

    public function getEngineType($locale = 'ru'): string|null
    {
        return $this->type_kuzov ? EngineType::getName($this->engine_type, $locale) : null;
    }
}
