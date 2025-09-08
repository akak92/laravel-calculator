<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculatorRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function suma(CalculatorRequest $request): JsonResponse
    {
        $data = $request->validated();
        $result = $data['a'] + $data['b'];
        return response()->json(['operation' => 'suma', 'a' => $data['a'], 'b' => $data['b'], 'result' => $result]);
    }

    public function resta(CalculatorRequest $request): JsonResponse
    {
        $data = $request->validated();
        $result = $data['a'] - $data['b'];
        return response()->json(['operation' => 'resta', 'a' => $data['a'], 'b' => $data['b'], 'result' => $result]);
    }

    public function producto(CalculatorRequest $request): JsonResponse
    {
        $data = $request->validated();
        $result = $data['a'] * $data['b'];
        return response()->json(['operation' => 'producto', 'a' => $data['a'], 'b' => $data['b'], 'result' => $result]);
    }

    public function division(CalculatorRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ((float)$data['b'] === 0.0) {
            return response()->json([
                'message' => 'División por cero no permitida.',
                'errors'  => ['b' => ['El divisor no puede ser 0.']]
            ], 422);
        }

        $result = $data['a'] / $data['b'];
        return response()->json(['operation' => 'division', 'a' => $data['a'], 'b' => $data['b'], 'result' => $result]);
    }
}
