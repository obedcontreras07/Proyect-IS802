<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // $this->student es el parámetro de ruta (modelo o ID)
        $studentId = $this->route('student') ? $this->route('student')->id : null;

        return [
            'persona_id' => [
                'required',
                'exists:personas,id',
                Rule::unique('students', 'persona_id')->ignore($studentId),
            ],
            'matricula' => [
                'required',
                'string',
                Rule::unique('students', 'matricula')->ignore($studentId),
            ],
        ];
    }
}
