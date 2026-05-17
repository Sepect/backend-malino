<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Services\Manager\BookingService;
use Illuminate\Http\Request;

class EarningController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $earnings = $this->bookingService->getEarnings($managerId);

        return response()->json(['data' => $earnings]);
    }
}
