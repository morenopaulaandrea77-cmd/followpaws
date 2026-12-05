<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vacuna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VacunaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $vacunas = Vacuna::query()
            ->when($request->query('mascota'), fn ($q, $m) => $q->where('mascota_nombre', $m))
            ->orderBy('proxima_dosis')
            ->orderBy('mascota_nombre')
            ->get();

        return response()->json($vacunas);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->reglas());
        $data['estado'] = $data['estado'] ?? 'Al día';

        return response()->json(Vacuna::create($data), 201);
    }

    public function show(Vacuna $vacuna): JsonResponse
    {
        return response()->json($vacuna);
    }

    public function update(Request $request, Vacuna $vacuna): JsonResponse
    {
        $vacuna->update($request->validate($this->reglas(parcial: true)));

        return response()->json($vacuna);
    }

    public function destroy(Vacuna $vacuna): JsonResponse
    {
        $vacuna->delete();

        return response()->json(['message' => 'Vacuna eliminada.']);
    }

    private function reglas(bool $parcial = false): array
    {
        $req = $parcial ? 'sometimes' : 'required';

        return [
            'mascota_nombre'    => [$req, 'string', 'max:100'],
            'vacuna'            => [$req, 'string', 'max:150'],
            'ultima_aplicacion' => [$req, 'date'],
            'proxima_dosis'     => [$req, 'date'],
            'estado'            => ['sometimes', 'in:Al día,Por renovar,Vencida'],
        ];
    }
}
