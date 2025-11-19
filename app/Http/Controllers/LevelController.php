<?php

namespace App\Http\Controllers;

use App\Models\Level; // Importamos el modelo Level
use Illuminate\Http\Request;
use Illuminate\View\View; // Importamos la clase View

class LevelController extends Controller
{
    //Muestra una lista de todos los niveles.
    public function index(): View
    {
        $levels = Level::all(); // Obtenemos todos los niveles desde la base de datos
        return view('levels.index', ['levels' => $levels]); // Retornamos la vista y le pasamos la variable $levels
    }
    //Muestra un nivel específico basado en su ID.
    public function show(Level $level): View
    {
        return view('levels.show', ['level' => $level]);
    }
}