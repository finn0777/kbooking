<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Placeholder for admin dashboard stats
        return response()->json([
            'message' => 'Welcome to the admin dashboard',
            'stats' => [
                'total_users' => \App\Models\User::count(),
                'total_spaces' => \App\Models\Space::count(),
                'total_bookings' => \App\Models\Booking::count(),
            ]
        ]);
    }

    public function allUsers()
    {
        // Fetch all users for the admin
        $users = \App\Models\User::orderBy('created_at', 'desc')->paginate(15);
        return response()->json($users);
    }
}
