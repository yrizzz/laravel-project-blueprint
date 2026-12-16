<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class EquipmentApiController extends Controller
{
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Equipment::class);

        $equipments = Equipment::query()
            ->with('category:id,name')
            ->orderBy('code')
            ->get()
            ->map(fn (Equipment $equipment): array => [
                'id' => $equipment->id,
                'code' => $equipment->code,
                'name' => $equipment->name,
                'category' => $equipment->category->name,
                'status' => $equipment->status,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Data peralatan berhasil dimuat',
            'data' => $equipments,
        ]);
    }
}
