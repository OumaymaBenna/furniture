<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        // Logique pour afficher le formulaire de réservation
        return view('booking.create');
    }
}
