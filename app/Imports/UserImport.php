<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class UserImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new User([
            'name'     => $row['name'],
            'email'    => $row['email'],
            'password' => Hash::make($row['password']), // Hash the password
            'role'     => $row['role'],
            'grade'    => $row['grade'] ?? null, // Optional for non-students
            'section'  => $row['section'] ?? null, // Optional for non-students
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => ['required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_DOCENTE, User::ROLE_ALUMNO])],
            'grade' => ['nullable', 'required_if:role,' . User::ROLE_ALUMNO, 'integer', Rule::in([1, 2, 3, 4, 5, 6])],
            'section' => ['nullable', 'required_if:role,' . User::ROLE_ALUMNO, 'string', Rule::in(['A', 'B', 'C', 'D', 'E'])],
        ];
    }
}
