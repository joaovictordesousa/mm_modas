<?php

namespace App\Http\Controllers;

use App\Models\Vendas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendas = Vendas::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('dashboard', compact('vendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $vendas = Vendas::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('vendas', compact('vendas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $items = $request->input('items', []);

        if (is_array($items)) {
            foreach ($items as &$item) {
                if (is_array($item) && isset($item['valor_unitario']) && is_string($item['valor_unitario'])) {
                    $price = trim($item['valor_unitario']);

                    if (str_contains($price, ',')) {
                        $price = str_replace('.', '', $price);
                        $price = str_replace(',', '.', $price);
                    }

                    $item['valor_unitario'] = $price;
                }
            }

            unset($item);
        }

        $request->merge(['items' => $items]);

        $validated = $request->validate([
            'cliente_nome' => ['required', 'string', 'max:255'],
            'cliente_telefone' => ['required', 'string', 'max:20'],
            'cliente_documento' => ['nullable', 'string', 'max:20'],
            'forma_pagamento' => ['required', 'in:dinheiro,pix,cartao_credito,cartao_debito,transferencia'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*' => ['required', 'array:descricao,quantidade,valor_unitario'],
            'items.*.descricao' => ['required', 'string', 'max:255'],
            'items.*.quantidade' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.valor_unitario' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'observacoes' => ['nullable', 'string', 'max:5000'],
        ], [
            'items.required' => 'Adicione pelo menos um item à venda.',
            'items.*.descricao.required' => 'Informe o nome ou descrição de cada item.',
            'items.*.quantidade.min' => 'A quantidade de cada item deve ser pelo menos 1.',
            'items.*.valor_unitario.min' => 'O valor de cada item deve ser maior que zero.',
        ]);

        $items = collect($validated['items'])->values()->map(fn (array $item) => [
            'descricao' => $item['descricao'],
            'quantidade' => (int) $item['quantidade'],
            'valor_unitario' => number_format((float) $item['valor_unitario'], 2, '.', ''),
        ])->all();

        $totalCents = array_sum(array_map(
            fn (array $item) => $item['quantidade'] * (int) round((float) $item['valor_unitario'] * 100),
            $items,
        ));

        if ($totalCents > 9_999_999_999) {
            return back()
                ->withInput()
                ->withErrors(['items' => 'O total da venda não pode ultrapassar R$ 99.999.999,99.']);
        }

        $total = $totalCents / 100;

        Vendas::create([
            'user_id' => $request->user()->id,
            'cliente_nome' => $validated['cliente_nome'],
            'cliente_telefone' => $validated['cliente_telefone'],
            'cliente_documento' => $validated['cliente_documento'] ?? null,
            'forma_pagamento' => $validated['forma_pagamento'],
            'itens' => $items,
            'total' => number_format($total, 2, '.', ''),
            'observacoes' => $validated['observacoes'] ?? null,
        ]);

        return redirect()
            ->route('dashboard.vendas')
            ->with('success', 'Venda cadastrada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vendas $vendas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vendas $vendas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vendas $vendas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendas $vendas)
    {
        //
    }
}
