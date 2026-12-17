<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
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

    public function create(): View|RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        if ($teacher) {
            return redirect()->route('teachers.show', $teacher);
        }

        return view('teachers.create', ['teacher' => null, 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->teacher()->exists()) {
            return redirect()->route('teachers.show', $request->user()->teacher);
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', 'unique:teachers,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'domain' => ['required', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:180'],
            'has_taught_before' => ['required', 'boolean'],
            'annee_experience' => ['nullable', 'string', Rule::in(array_keys(Teacher::EXPERIENCE_OPTIONS))],
            'diplomas' => ['required', 'string', 'max:5000'],
            'bio' => ['nullable', 'string', 'max:5000'],
        ]);
        $teacher = $request->user()->teacher()->create($data);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Votre fiche a bien été ajoutée à l’annuaire.');
    }

    public function edit(Request $request, Teacher $teacher): View
    {
        abort_unless((int) $teacher->user_id === (int) $request->user()->id, 403);

        return view('teachers.create', ['teacher' => $teacher, 'editing' => true]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        abort_unless((int) $teacher->user_id === (int) $request->user()->id, 403);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('teachers', 'email')->ignore($teacher->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'domain' => ['required', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:180'],
            'has_taught_before' => ['required', 'boolean'],
            'annee_experience' => ['nullable', 'string', Rule::in(array_keys(Teacher::EXPERIENCE_OPTIONS))],
            'diplomas' => ['required', 'string', 'max:5000'],
            'bio' => ['nullable', 'string', 'max:5000'],
        ]);
        $teacher->update($data);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Votre fiche a bien été mise à jour.');
    }

    public function show(Teacher $teacher): View
    {
        return view('teachers.show', compact('teacher'));
    }
}
