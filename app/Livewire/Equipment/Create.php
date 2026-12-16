<?php

namespace App\Livewire\Equipment;

use App\Livewire\Forms\EquipmentForm;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Tambah Peralatan')]
class Create extends Component
{
    use AuthorizesRequests;

    public EquipmentForm $form;

    public function mount(): void
    {
        $this->authorize('create', Equipment::class);
    }

    public function save(): void
    {
        $this->authorize('create', Equipment::class);

        $equipment = $this->form->store();

        session()->flash('toast', [
            'type' => 'success',
            'message' => "Peralatan {$equipment->code} berhasil ditambahkan.",
        ]);

        $this->redirectRoute('equipments.index');
    }

    public function render(): View
    {
        return view('livewire.equipment.create', [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
