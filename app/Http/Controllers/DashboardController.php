<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'isAuthenticated' => $request->user() !== null,
            'courses' => Course::with(['category:id,name', 'levels:id,name'])
                ->orderBy('id')
                ->get(['id', 'name', 'description', 'category_id'])
                ->map(fn (Course $course) => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'description' => $course->description,
                    'category' => $course->category?->name,
                    'levels' => $course->levels->pluck('name'),
                ]),
        ]);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'usersSummary' => $user->can('view user') ? [
                'total' => User::count(),
                'recent' => User::latest('id')->limit(3)->get(['id', 'name'])
                    ->map(fn (User $user) => $user->only('id', 'name')),
            ] : null,
            'rolesSummary' => $user->can('view role') ? [
                'total' => Role::where('guard_name', 'web')->count(),
                'recent' => Role::where('guard_name', 'web')->latest('id')->limit(3)->get(['id', 'name']),
            ] : null,
            'categoriesSummary' => $user->can('view category') ? [
                'total' => Category::count(),
                'recent' => Category::latest('id')->limit(3)->get(['id', 'name']),
            ] : null,
            'coursesSummary' => $user->can('view course') ? [
                'total' => Course::count(),
                'recent' => Course::latest('id')->limit(3)->get(['id', 'name']),
            ] : null,
        ]);
    }
}
