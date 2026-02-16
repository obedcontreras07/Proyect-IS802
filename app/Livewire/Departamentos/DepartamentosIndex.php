<?php

namespace App\Livewire\Departamentos;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Departamento;

class DepartamentosIndex extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $departamentos = Departamento::with('pais')
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orWhereHas('pais', function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.departamentos.departamentos-index', compact('departamentos'));
    }
}
