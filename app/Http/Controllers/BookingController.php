<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $fields = $request->validate([
            'destination' => ['required', 'string'],
            'hotel' => ['nullable', 'string'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after_or_equal:check_in'],
            'guests' => ['required', 'string'],
            'price' => ['required', 'integer'],
            'customer_name' => ['required', 'string'],
            'customer_email' => ['required', 'email'],
            'payment_method' => ['nullable', 'string'],
        ]);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'destination' => $fields['destination'],
            'hotel' => $fields['hotel'],
            'check_in' => $fields['check_in'],
            'check_out' => $fields['check_out'],
            'guests' => $fields['guests'],
            'price' => $fields['price'],
            'customer_name' => $fields['customer_name'],
            'customer_email' => $fields['customer_email'],
            'payment_method' => $fields['payment_method'] ?? 'Credit/Debit Card',
            'status' => 'confirmed',
        ]);

        return redirect('/profile')->with('success', 'Your package has been successfully booked!');
    }
}
