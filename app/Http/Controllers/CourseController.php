<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::paginate(25);

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): InertiaResponse
    {
        return Inertia::render('Courses/CreateCourse', [
            'levels' => Level::orderBy('id')->get(['id', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:400'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'level_ids' => ['required', 'array', 'min:1'],
            'level_ids.*' => ['integer', 'distinct', 'exists:levels,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $levelIds = $validated['level_ids'];
            unset($validated['level_ids']);

            $course = Course::create($validated);
            $course->levels()->sync($levelIds);
        });

        return redirect()->route('courses.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): InertiaResponse
    {
        return Inertia::render('Courses/CourseEdit', [
            'course' => Course::with('levels')->findOrFail($id),
            'levels' => Level::orderBy('id')->get(['id', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $course = Course::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:400'],
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],
            'level_ids' => ['sometimes', 'required', 'array', 'min:1'],
            'level_ids.*' => ['integer', 'distinct', 'exists:levels,id'],
        ]);

        DB::transaction(function () use ($course, $validated) {
            $levelIds = $validated['level_ids'] ?? null;
            unset($validated['level_ids']);

            $course->update($validated);
            if ($levelIds !== null) {
                $course->levels()->sync($levelIds);
            }
        });

        return redirect()->route('courses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Course::destroy($id);

        return redirect()->route('courses.index');
    }
}
