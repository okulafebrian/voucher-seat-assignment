<?php

namespace App\Services;

use App\Enums\AircraftType;
use App\Models\Voucher;
use Illuminate\Support\Arr;

class SeatGeneratorService
{
    public function handle($data)
    {
        $aircraft = AircraftType::from($data['aircraft']);

        $numbers = Arr::random($aircraft->rowRange(), 3);
        $letters = Arr::random($aircraft->seatsPerRow(), 3);

        $seats = [];
        foreach ($numbers as $key => $number) {
            $seats[] = $number . $letters[$key];
        }

        Voucher::create([
            'crew_name' => $data['name'],
            'crew_id' => $data['id'],
            'flight_number' => $data['flightNumber'], 
            'flight_date' => $data['date'], 
            'aircraft_type' => $data['aircraft'],
            'seat1' => $seats[0],
            'seat2' => $seats[1],
            'seat3' => $seats[2]
        ]);

        return $seats;
    }
}