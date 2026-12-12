<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('role');
        $events = Event::with('creator');

        if (! $user->isAdmin()) {
            $events->where('is_published', true);
        }

        $evenements = $events->orderBy('start_date', 'desc')->paginate(15);

        return view('dashboard', compact('user', 'evenements'));
    }
}
