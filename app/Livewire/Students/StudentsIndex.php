<?php

namespace App\Livewire\Students;

use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class StudentsIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';
    
    public $perPage = 10;
    
    // Propiedades para el modal de eliminación
    public $showDeleteModal = false;
    public $studentIdBeingDeleted = null;
    public $studentNameBeingDeleted = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmStudentDeletion($id, $matricula, $nombrePersona)
    {
        $this->studentIdBeingDeleted = $id;
        $this->studentNameBeingDeleted = $matricula . ' - ' . $nombrePersona;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $student = Student::findOrFail($this->studentIdBeingDeleted);
        $student->delete();

        $this->showDeleteModal = false;
        
        session()->flash('success', 'Estudiante eliminado exitosamente.');
    }

    public function render()
    {
        $students = Student::with('persona')
            ->where(function($query) {
                $query->where('matricula', 'like', '%' . $this->search . '%')
                      ->orWhereHas('persona', function($q) {
                          $q->where('nombre', 'like', '%' . $this->search . '%')
                            ->orWhere('apellido', 'like', '%' . $this->search . '%')
                            ->orWhere('dni', 'like', '%' . $this->search . '%');
                      });
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.students.students-index', [
            'students' => $students
        ]);
    }
}
