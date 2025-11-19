<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question; // <--- ¡ESTA ES LA LÍNEA CLAVE!
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // ¡Importante para manejar archivos!
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // Añadido
use App\Models\User; // Añadido
use App\Models\TeacherAssignment; // Añadido

class QuestionController extends Controller
{
    /**
     * Muestra una lista de todas las preguntas.
     */
    public function index()
    {
        $user = Auth::user();
        $query = Question::with('topic');

        if ($user->isDocente()) {
            // Si es docente, cargamos sus asignaciones y filtramos por los grados
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            $query->whereHas('topic', function ($q) use ($assignedGrades) {
                $q->whereIn('grade_level', $assignedGrades);
            });
        }
        // Para Admin y SuperAdmin, no hay filtro adicional

        $questions = $query->latest()->paginate(10);
        return view('admin.questions.index', compact('questions'));
    }

    /**
     * Muestra el formulario para crear una nueva pregunta.
     */
    public function create()
    {
        $user = Auth::user();
        $query = Topic::query();

        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            $query->whereIn('grade_level', $assignedGrades);
        }
        
        $topics = $query->orderBy('name')->get(); // Necesitamos los temas para el dropdown
        return view('admin.questions.create', compact('topics'));
    }

    /**
     * Guarda una nueva pregunta en la base de datos.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            $topic = Topic::find($request->topic_id);
            if (!$topic || !in_array($topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para crear preguntas para temas de este grado.');
            }
        }

        $validatedData = $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'question_text' => 'required|string|min:5',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2MB Max
            'option_1' => 'required|string|max:255',
            'option_2' => 'required|string|max:255',
            'option_3' => 'required|string|max:255',
            'option_4' => 'required|string|max:255',
            'option_5' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:1|max:5',
            'difficulty_level' => 'required|integer|min:1',
            'explanation' => 'nullable|string',
        ]);

        // Manejar la subida de la imagen
        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('public/questions');
            $validatedData['image_path'] = $path;
        }

        Question::create($validatedData);

        return redirect()->route('admin.questions.index')
                         ->with('success', 'Pregunta creada exitosamente.');
    }

    /**
     * Muestra el formulario para editar una pregunta existente.
     */
    public function edit(Question $question)
    {
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($question->topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar preguntas de temas de este grado.');
            }
        }

        $topics = Topic::orderBy('name')->get();
        return view('admin.questions.edit', compact('question', 'topics'));
    }

    /**
     * Actualiza una pregunta existente en la base de datos.
     */
    public function update(Request $request, Question $question)
    {
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($question->topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar preguntas de temas de este grado.');
            }
        }

        $validatedData = $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'question_text' => 'required|string|min:5',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2MB Max
            'option_1' => 'required|string|max:255',
            'option_2' => 'required|string|max:255',
            'option_3' => 'required|string|max:255',
            'option_4' => 'required|string|max:255',
            'option_5' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:1|max:5',
            'difficulty_level' => 'required|integer|min:1',
            'explanation' => 'nullable|string',
        ]);

        // Manejar la subida de una *nueva* imagen
        if ($request->hasFile('image_path')) {
            // Borrar la imagen antigua si existe
            if ($question->image_path) {
                Storage::delete($question->image_path);
            }
            // Guardar la nueva imagen
            $path = $request->file('image_path')->store('public/questions');
            $validatedData['image_path'] = $path;
        }

        $question->update($validatedData);

        return redirect()->route('admin.questions.index')
                         ->with('success', 'Pregunta actualizada exitosamente.');
    }

    /**
     * Elimina una pregunta de la base de datos.
     */
    public function destroy(Question $question)
    {
        $user = Auth::user();
        if ($user->isDocente()) {
            $assignedGrades = $user->assignments->pluck('grade')->unique()->toArray();
            if (!in_array($question->topic->grade_level, $assignedGrades)) {
                abort(403, 'No tienes permiso para gestionar preguntas de temas de este grado.');
            }
        }

        // Borrar la imagen asociada antes de borrar el registro
        if ($question->image_path) {
            Storage::delete($question->image_path);
        }

        $question->delete();

        return redirect()->route('admin.questions.index')
                         ->with('success', 'Pregunta eliminada exitosamente.');
    }
}