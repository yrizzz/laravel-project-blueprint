<?php

namespace App\Livewire\Equipment;

use App\Livewire\Forms\EquipmentForm;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Peralatan')]
class Edit extends Component
{
    use AuthorizesRequests;

    public EquipmentForm $form;

    public function mount(Equipment $equipment): void
    {
        $this->authorize('update', $equipment);

        $this->form->setEquipment($equipment);
    }

    public function save(): void
    {
        $this->authorize('update', $this->form->equipment);

        $this->form->update();

        session()->flash('toast', [
            'type' => 'success',
            'message' => "Peralatan {$this->form->equipment->code} berhasil diperbarui.",
        ]);

        $this->redirectRoute('equipments.index');
    }

    public function render(): View
    {
        return view('livewire.equipment.edit', [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
