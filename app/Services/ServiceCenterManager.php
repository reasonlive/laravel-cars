<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ServiceCenterManager
{
    private const string CAR_NOT_FOUND_MESSAGE = 'Автомобиль не найден';
    private const string OWNER_NOT_DEFINED = 'Не определен владелец автомобиля';
    private const string DEVELOPER_1C_TEAPOT = 'Переданы неверные параметры';
    private const string OWNER_NOT_AUTHORIZED = 'Владелец автомобиля не авторизован';
    private const string CAR_NOT_AUTHORIZED = 'Автомобиль не авторизован';
    private static function request(string $url, string $method = 'GET', array $body = [])
    {
        return Http::withHeaders(['Authorization' => 'Bearer ' . env('SERVICE_CENTER_TOKEN')])
            ->get($url, $body);
    }

    public static function getCarsList(): array
    {
        if (App::environment('local')) {
            $response = self::request(env('APP_URL') . '/service/1c/car/list');
        }
        else {
            $response = self::request(env('SERVICE_CENTER_API_URL') . '/ExchangeAuto/hs/ExchangeAuto/ListCars');
        }

        return $response->json();
    }

    public static function getCarRepairHistory(string $vin)
    {
        $response = self::request(
            env('SERVICE_CENTER_API_URL') . '/ExchangeAuto/hs/ExchangeAuto/CarsHistory',
            body: ['VIN' => $vin]
        );

        if (in_array($response->body(), [
            self::CAR_NOT_AUTHORIZED,
            self::CAR_NOT_FOUND_MESSAGE,
            self::OWNER_NOT_AUTHORIZED,
            self::OWNER_NOT_DEFINED,
            self::DEVELOPER_1C_TEAPOT
        ])) {
            Log::error('SERVICE_CENTER_API: ' . $response->body());
            return ['data' => null];
        }

        return $response->json();
    }
}
