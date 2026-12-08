<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $query = Teacher::query();
        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('domain', 'like', "%{$search}%")
                    ->orWhere('diplomas', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%");
            });
        }
        if ($domain = $request->query('domain')) {
            $query->where('domain', $domain);
        }
        $teachers = $query->orderBy('last_name')->orderBy('first_name')->paginate(9)->withQueryString();
        $domains = Teacher::query()->select('domain')->distinct()->orderBy('domain')->pluck('domain');

        return view('teachers.index', compact('teachers', 'domains'));
    }

    public function create(): View
    {
        return view('teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', 'unique:teachers,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'domain' => ['required', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:180'],
            'diplomas' => ['required', 'string', 'max:5000'],
            'bio' => ['nullable', 'string', 'max:5000'],
        ]);
        $teacher = Teacher::create($data);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Le professeur a bien été ajouté à l’annuaire.');
    }

    public function show(Teacher $teacher): View
    {
        return view('teachers.show', compact('teacher'));
    }
}
