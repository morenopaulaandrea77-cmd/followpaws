<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $citas = Cita::query()
            ->when($request->query('mascota'), fn ($q, $m) => $q->where('mascota_nombre', $m))
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return response()->json($citas);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->reglas());
        $data['estado'] = $data['estado'] ?? 'Pendiente';

        return response()->json(Cita::create($data), 201);
    }

    public function show(Cita $cita): JsonResponse
    {
        return response()->json($cita);
    }

    public function update(Request $request, Cita $cita): JsonResponse
    {
        $cita->update($request->validate($this->reglas(parcial: true)));

        return response()->json($cita);
    }

    public function destroy(Cita $cita): JsonResponse
    {
        $cita->delete();

        return response()->json(['message' => 'Cita eliminada.']);
    }

    // Mismas reglas que usa el formulario web (Livewire)
    private function reglas(bool $parcial = false): array
    {
        $req = $parcial ? 'sometimes' : 'required';

        return [
            'mascota_nombre' => [$req, 'string', 'max:100'],
            'fecha'          => [$req, 'date'],
            'hora'           => [$req, 'string', 'max:10'],
            'motivo'         => [$req, 'string', 'max:180'],
            'veterinario'    => [$req, 'string', 'max:120'],
            'estado'         => ['sometimes', 'in:Confirmada,Pendiente,Completada,Cancelada'],
        ];
    }
}
