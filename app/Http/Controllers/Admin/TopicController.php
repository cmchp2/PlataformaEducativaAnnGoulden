<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Añadido
use App\Models\User; // Añadido (ya existía, pero se asegura)
use App\Models\TeacherAssignment; // Añadido

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $query = Topic::query();

        if ($user->isDocente()) {
            // Si es docente, cargamos sus asignaciones y filtramos por los grados
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            $query->whereIn('grade_level', $assignedGrades);
        }
        // Para Admin y SuperAdmin, no hay filtro adicional

        $topics = $query->orderBy('grade_level')->orderBy('name')->get();
        return view('admin.topics.index', compact('topics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.topics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'grade_level' => 'required|integer|min:1|max:6', // Asumiendo 6 grados de primaria
        ]);

        Topic::create($validated);

        return redirect()->route('admin.topics.index')->with('success', 'Tema creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Topic $topic)
    {
        // Autorización: Solo SuperAdmin/Admin pueden ver todos los temas.
        // Docentes solo pueden ver temas de sus grados asignados.
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar temas de este grado.');
            }
        }
        // No usaremos la vista "show" por ahora, redirigimos a editar.
        return redirect()->route('admin.topics.edit', $topic);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Topic $topic)
    {
        // Autorización: Solo SuperAdmin/Admin pueden ver todos los temas.
        // Docentes solo pueden ver temas de sus grados asignados.
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar temas de este grado.');
            }
        }
        return view('admin.topics.edit', compact('topic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Topic $topic)
    {
        // Autorización: Solo SuperAdmin/Admin pueden ver todos los temas.
        // Docentes solo pueden ver temas de sus grados asignados.
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar temas de este grado.');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'grade_level' => 'required|integer|min:1|max:6',
        ]);

        $topic->update($validated);

        return redirect()->route('admin.topics.index')->with('success', 'Tema actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Topic $topic)
    {
        // Autorización: Solo SuperAdmin/Admin pueden ver todos los temas.
        // Docentes solo pueden ver temas de sus grados asignados.
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar temas de este grado.');
            }
        }
        
        $topic->delete();

        return redirect()->route('admin.topics.index')->with('success', 'Tema eliminado exitosamente.');
    }
}