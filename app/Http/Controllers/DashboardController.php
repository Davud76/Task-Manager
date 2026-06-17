<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {

            return view('dashboard', [
                'isAdmin' => true,
                'totalTasks' => Task::count(),
                'completedTasks' => Task::where('status', 'Completed')->count(),
                'pendingTasks' => Task::where('status', 'Pending')->count(),
                'totalCategories' => Category::count(),
                'totalUsers' => User::count(),
            ]);

        } else {

            return view('dashboard', [
                'isAdmin' => false,
                'totalTasks' => Task::where('user_id', Auth::id())->count(),
                'completedTasks' => Task::where('user_id', Auth::id())
                    ->where('status', 'Completed')
                    ->count(),
                'pendingTasks' => Task::where('user_id', Auth::id())
                    ->where('status', 'Pending')
                    ->count(),
                'totalCategories' => 0,
                'totalUsers' => 0,
            ]);

        }
    }
}