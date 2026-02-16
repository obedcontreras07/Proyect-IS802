<?php

namespace App\Livewire\Pais;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pais;

class PaisIndex extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $paises = Pais::where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.pais.pais-index', compact('paises'));
    }
}
