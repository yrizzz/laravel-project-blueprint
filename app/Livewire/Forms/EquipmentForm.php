<?php

namespace App\Livewire\Forms;

use App\Models\Equipment;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * Single source of the equipment validation rules, shared by the create and edit components.
 */
class EquipmentForm extends Form
{
    public ?Equipment $equipment = null;

    public string $code = '';

    public string $name = '';

    public string $category_id = '';

    public string $status = Equipment::STATUS_ACTIVE;

    public function setEquipment(Equipment $equipment): void
    {
        $this->equipment = $equipment;
        $this->code = $equipment->code;
        $this->name = $equipment->name;
        $this->category_id = (string) $equipment->category_id;
        $this->status = $equipment->status;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipments', 'code')->ignore($this->equipment?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'status' => ['required', Rule::in(Equipment::STATUSES)],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'code' => 'kode',
            'name' => 'nama',
            'category_id' => 'kategori',
            'status' => 'status',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'code.unique' => 'Kode peralatan sudah digunakan.',
            'category_id.integer' => 'Kategori yang dipilih tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ];
    }

    public function store(): Equipment
    {
        return Equipment::create($this->validate());
    }

    public function update(): void
    {
        $this->equipment->update($this->validate());
    }
}
