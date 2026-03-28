<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckVoucherRequest;
use App\Http\Requests\GenerateVoucherRequest;
use App\Http\Resources\CheckVoucherResource;
use App\Http\Resources\GenerateVoucherResource;
use App\Models\Voucher;
use App\Services\SeatGeneratorService;

class VoucherController extends Controller
{
    public function index()
    {
        return Voucher::all();
    }

    public function check(CheckVoucherRequest $request)
    {
        $data = $request->validated();

        $exists = Voucher::where('flight_number', $data['flightNumber'])
            ->where('flight_date', $data['date'])
            ->exists();
        
        return new CheckVoucherResource($exists);
    }

    public function generate(GenerateVoucherRequest $request, SeatGeneratorService $service)
    {
        $data = $request->validated();

        $seats = $service->handle($data);
        
        return new GenerateVoucherResource($seats);
    }
}
