<?php

namespace App\Http\Controllers\Api;

use App\Services\ServiceCenterManager;
use Illuminate\Http\Request;

class ServiceCenterRequestsController
{
    public function get1cCars()
    {
        return response()->json(ServiceCenterManager::getCarsList());
    }

    public function getCarRepairHistory(Request $request)
    {
        return response()->json(ServiceCenterManager::getCarRepairHistory($request->vin));
    }

    public function getBitrix24Cars(Request $request)
    {
    }
}
