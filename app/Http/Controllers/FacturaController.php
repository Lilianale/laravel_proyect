<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        // Validar datos
        $validated = $request->validate([
            'cliente' => 'required|string|max:255',
            'producto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0'
        ]);

        // Asumir 12% si no viene iva
        $iva = $validated['iva'] ?? 12;

        // Calcular subtotal, iva, total
        $subtotal = $validated['cantidad'] * $validated['precio_unitario'];
        $ivaMonto = $subtotal * ($iva / 100);
        $total = $subtotal + $ivaMonto;

        return view('resultado_factura', [
            'cliente' => $validated['cliente'],
            'producto' => $validated['producto'],
            'cantidad' => $validated['cantidad'],
            'precio_unitario' => $validated['precio_unitario'],
            'subtotal' => $subtotal,
            'iva' => $iva,
            'ivaMonto' => $ivaMonto,
            'total' => $total
        ]);
    }
}
