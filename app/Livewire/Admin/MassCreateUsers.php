<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UserImport;
use Exception;

class MassCreateUsers extends Component
{
    use WithFileUploads;

    public $file;

    public function mount()
    {
        // Verificar que el usuario tiene el rol adecuado para estar aquí.
        // Aunque ya está protegido por middleware, es una buena práctica.
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin()) {
            abort(403, 'Acción no autorizada.');
        }
    }

    public function importUsers()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new UserImport, $this->file);
            
            // Mensaje de éxito y redirigir
            session()->flash('success', 'Usuarios importados correctamente.');
            return redirect()->route('admin.users.index');

        } catch (Exception $e) {
            // Manejo de errores
            session()->flash('error', 'Hubo un error al importar el archivo: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.mass-create-users')
               ->layout('layouts.app'); // Asegurarse de que use el layout principal
    }
}