<?php

namespace App\Http\Controllers;

use App\Models\PricingRate;
use App\Models\Vehicle;

class HomeController extends Controller
{
    /**
     * Display the welcome page with a selection of vehicles and resort destinations.
     */
    public function index()
    {
        $vehicles = Vehicle::where('status', 'Active')->take(3)->get();
        $destinations = PricingRate::getResortDestinationsWithRates();
        $minVehicleRate = 0.0;

        $aspenPackages = PricingRate::aspenPackages();
        $aspenRates    = PricingRate::aspenRates();

        return view('welcome', compact('vehicles', 'destinations', 'minVehicleRate', 'aspenPackages', 'aspenRates'));
    }
}
