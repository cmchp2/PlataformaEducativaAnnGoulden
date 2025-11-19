<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Topic;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();

        // 1. Obtener las asignaciones del docente (pares de grado y sección)
        $assignments = $teacher->assignments()->select('grade', 'section')->get();

        // 2. Obtener los IDs de los alumnos que coinciden con esas asignaciones
        $studentIds = collect();
        foreach ($assignments as $assignment) {
            $ids = User::where('role', 'Alumno')
                       ->where('grade', $assignment->grade)
                       ->where('section', $assignment->section)
                       ->pluck('id');
            $studentIds = $studentIds->merge($ids);
        }
        $studentIds = $studentIds->unique();

        $students = User::whereIn('id', $studentIds)->get();

        // 3. Obtener los temas que corresponden a los grados del docente
        $assignedGrades = $assignments->pluck('grade')->unique();
        $topics = Topic::whereIn('grade_level', $assignedGrades)->withCount('questions')->get();

        // 4. Calcular estadísticas de progreso para cada alumno
        $studentsWithStats = [];
        foreach ($students as $student) {
            // Total de preguntas fijas en los temas de su grado
            $totalQuestionsInGrade = Question::whereHas('topic', function ($query) use ($student) {
                $query->where('grade_level', $student->grade);
            })->count();

            // Total de preguntas únicas respondidas correctamente por el alumno
            $correctlyAnsweredCount = DB::table('question_progress')
                ->where('user_id', $student->id)
                ->where('is_correct', true)
                ->distinct('question_id')
                ->count('question_id');
            
            $completionPercentage = ($totalQuestionsInGrade > 0)
                ? round(($correctlyAnsweredCount / $totalQuestionsInGrade) * 100)
                : 0;

            $studentsWithStats[] = [
                'student' => $student,
                'completion_percentage' => $completionPercentage,
                'correct_count' => $correctlyAnsweredCount,
                'total_questions' => $totalQuestionsInGrade,
            ];
        }

        // 5. Encontrar las preguntas más difíciles (con más intentos fallidos)
        $topicIds = $topics->pluck('id');
        $difficultQuestions = DB::table('question_progress')
            ->join('questions', 'question_progress.question_id', '=', 'questions.id')
            ->whereIn('questions.topic_id', $topicIds)
            ->where('question_progress.is_correct', false)
            ->select('questions.id', 'questions.question_text', DB::raw('COUNT(question_progress.id) as failed_attempts'))
            ->groupBy('questions.id', 'questions.question_text')
            ->orderByDesc('failed_attempts')
            ->limit(5)
            ->get();

        // 6. Pasar todos los datos a la vista
        return view('docente.dashboard', [
            'totalStudentCount' => $students->count(),
            'studentsWithStats' => $studentsWithStats,
            'difficultQuestions' => $difficultQuestions,
            'topicCount' => $topics->count(),
        ]);
    }
}
