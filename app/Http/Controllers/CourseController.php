<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $courses = $this->isAdmin($user)
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function search(Request $request)
    {
        $search = $request->input('search', '');

        $user = $request->user();

        $query = $this->isAdmin($user)
            ? Course::query()
            : $user->courses();

        if ($search !== '') {
            $query->where(
                'name',
                'like',
                '%' . $search . '%'
            );
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()
            ->courses()
            ->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully.");
    }

    public function show(Course $course)
    {
        $this->authorizeCourse($course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        $this->authorizeCourse($course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $course->update(
            $request->validate($this->rules($course))
        );

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeCourse($course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function isAdmin($user)
    {
        return $user->role === 'admin' || (bool) $user->is_admin;
    }

    private function authorizeCourse(Course $course)
    {
        $user = auth()->user();

        abort_unless(
            $this->isAdmin($user) ||
            (int) $course->user_id === (int) $user->id,
            403
        );
    }

    private function rules(?Course $course = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'name')
                    ->ignore($course?->id),
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'duration' => [
                'required',
                'string',
                'max:255',
            ],
            'fee' => [
                'required',
                'numeric',
                'min:0',
            ],
            'difficulty' => [
                'required',
                'string',
                'max:255',
            ],
            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}