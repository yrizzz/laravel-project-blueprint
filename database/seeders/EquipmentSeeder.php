<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

/**
 * Sample equipment for local development and the assessment demo.
 * Existing codes are left untouched, so edits made in the app survive a re-seed.
 */
class EquipmentSeeder extends Seeder
{
    /** @var list<array{code: string, name: string, category: string, status: string}> */
    private const EQUIPMENTS = [
        ['code' => 'EQ-001', 'name' => 'Laptop Dell Latitude 5440', 'category' => 'Elektronik', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-002', 'name' => 'Monitor LG 24 Inch', 'category' => 'Elektronik', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-003', 'name' => 'Proyektor Epson EB-X51', 'category' => 'Elektronik', 'status' => Equipment::STATUS_INACTIVE],
        ['code' => 'EQ-004', 'name' => 'Meja Kerja Kayu 120 cm', 'category' => 'Furniture', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-005', 'name' => 'Kursi Kantor Ergonomis', 'category' => 'Furniture', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-006', 'name' => 'Lemari Arsip 4 Laci', 'category' => 'Furniture', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-007', 'name' => 'Printer HP LaserJet Pro', 'category' => 'Peralatan Kantor', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-008', 'name' => 'Mesin Penghancur Kertas', 'category' => 'Peralatan Kantor', 'status' => Equipment::STATUS_INACTIVE],
        ['code' => 'EQ-009', 'name' => 'Papan Tulis Whiteboard 120x240', 'category' => 'Perlengkapan', 'status' => Equipment::STATUS_ACTIVE],
        ['code' => 'EQ-010', 'name' => 'Dispenser Air Minum', 'category' => 'Perlengkapan', 'status' => Equipment::STATUS_ACTIVE],
    ];

    public function run(): void
    {
        $categoryIds = Category::pluck('id', 'name');

        foreach (self::EQUIPMENTS as $equipment) {
            Equipment::firstOrCreate(
                ['code' => $equipment['code']],
                [
                    'name' => $equipment['name'],
                    'category_id' => $categoryIds[$equipment['category']],
                    'status' => $equipment['status'],
                ],
            );
        }
    }
}
