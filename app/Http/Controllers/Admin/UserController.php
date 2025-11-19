<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\TeacherAssignment; // Importar el modelo de asignaciones de profesores
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtenemos todos los usuarios, excepto el Super Admin (ID 1)
        // Usamos paginación por si la lista es muy larga
        $users = User::where('id', '!=', 1)
                     ->orderBy('name')
                     ->paginate(10);
                     
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Simplemente mostramos el formulario de creación
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validamos los datos del formulario
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_DOCENTE, User::ROLE_ALUMNO])],
            'grade' => ['nullable', 'required_if:role,' . User::ROLE_ALUMNO, 'integer', Rule::in([1, 2, 3, 4, 5, 6])],
            'section' => ['nullable', 'required_if:role,' . User::ROLE_ALUMNO, 'string', Rule::in(['A', 'B', 'C', 'D', 'E'])],
            'assignments' => ['array', 'nullable', 'required_if:role,' . User::ROLE_DOCENTE],
            'assignments.*' => ['string', 'regex:/^[1-6]-[A-E]$/'], // Valida cada elemento del array
        ]);

        // Preparamos los datos para la creación
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'grade' => null,
            'section' => null,
        ];

        // Si el rol es Alumno, añadimos grado y sección
        if ($request->role == User::ROLE_ALUMNO) {
            $userData['grade'] = $request->grade;
            $userData['section'] = $request->section;
        }

        // Creamos el nuevo usuario
        $user = User::create($userData);

        // Si el rol es Docente, guardamos sus asignaciones
        if ($request->role == User::ROLE_DOCENTE && $request->has('assignments')) {
            foreach ($request->assignments as $assignment) {
                list($grade, $section) = explode('-', $assignment);
                $user->assignments()->create([
                    'grade' => (int) $grade,
                    'section' => $section,
                ]);
            }
        }

        // Redirigimos a la lista de usuarios con un mensaje de éxito
        return redirect()->route('admin.users.index')->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified resource.
     * (No usaremos la vista 'show' por ahora, 'edit' es suficiente)
     */
    public function show(User $user)
    {
        // Redirigir a la vista de edición
        return redirect()->route('admin.users.edit', $user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Seguridad: No permitir editar al Super Admin (ID 1)
        if ($user->id == 1) {
            return redirect()->route('admin.users.index')->with('error', 'No se puede editar al Super Administrador.');
        }

        // Si el usuario es un docente, cargamos sus asignaciones
        if ($user->isDocente()) {
            $user->load('assignments');
        }

        // Pasamos el usuario a la vista de edición
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Seguridad: No permitir editar al Super Admin (ID 1)
        if ($user->id == 1) {
            return redirect()->route('admin.users.index')->with('error', 'No se puede editar al Super Administrador.');
        }

        // Validamos los datos
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Nos aseguramos de que el email sea único, ignorando al usuario actual
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_DOCENTE, User::ROLE_ALUMNO])],
            // La contraseña es opcional (nullable)
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'grade' => ['nullable', 'required_if:role,' . User::ROLE_ALUMNO, 'integer', Rule::in([1, 2, 3, 4, 5, 6])],
            'section' => ['nullable', 'required_if:role,' . User::ROLE_ALUMNO, 'string', Rule::in(['A', 'B', 'C', 'D', 'E'])],
            'assignments' => ['array', 'nullable', 'required_if:role,' . User::ROLE_DOCENTE],
            'assignments.*' => ['string', 'regex:/^[1-6]-[A-E]$/'], // Valida cada elemento del array
        ]);

        // Si el campo password no está vacío, lo actualizamos
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Si está vacío, lo quitamos del array para no sobreescribir la contraseña existente
            unset($data['password']);
        }

        // Gestionamos los campos de grado y sección
        if ($data['role'] == User::ROLE_ALUMNO) {
            $data['grade'] = $request->grade;
            $data['section'] = $request->section;
        } else {
            // Si no es un alumno, nos aseguramos de que no tenga grado ni sección
            $data['grade'] = null;
            $data['section'] = null;
        }

        // Actualizamos al usuario
        $user->update($data);

        // Gestionamos las asignaciones del docente
        $user->assignments()->delete(); // Eliminamos todas las asignaciones existentes

        if ($data['role'] == User::ROLE_DOCENTE && $request->has('assignments')) {
            foreach ($request->assignments as $assignment) {
                list($grade, $section) = explode('-', $assignment);
                $user->assignments()->create([
                    'grade' => (int) $grade,
                    'section' => $section,
                ]);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Seguridad MUY IMPORTANTE:
        // 1. No se puede eliminar al Super Admin (ID 1)
        // 2. Un usuario no se puede eliminar a sí mismo
        if ($user->id == 1) {
            return back()->with('error', 'No se puede eliminar al Super Administrador.');
        }
        if ($user->id == Auth::id()) {
            return back()->with('error', 'No puedes eliminarte a ti mismo.');
        }

        // Eliminamos al usuario
        $user->delete();

        return back()->with('success', 'Usuario eliminado exitosamente.');
    }
}