<?php

namespace App\Livewire\Equipment;

use App\Models\Equipment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * The listing itself is loaded in the browser from GET /api/equipments;
 * this component only renders the page shell and handles deletion.
 */
#[Title('Katalog Peralatan')]
class Index extends Component
{
    use AuthorizesRequests;

    public function mount(): void
    {
        $this->authorize('viewAny', Equipment::class);
    }

    public function delete(int $equipmentId): void
    {
        $equipment = Equipment::findOrFail($equipmentId);

        $this->authorize('delete', $equipment);

        $equipment->delete();

        $this->dispatch('equipment-deleted');
        $this->dispatch('toast', type: 'success', message: "Peralatan {$equipment->code} berhasil dihapus.");
    }

    public function render(): View
    {
        return view('livewire.equipment.index');
    }
}
