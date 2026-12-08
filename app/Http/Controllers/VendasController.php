<?php

namespace App\Http\Controllers;

use App\Models\Vendas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VendasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Vendas::query()->where('user_id', auth()->id());

        $vendas = (clone $query)
            ->latest()
            ->paginate(10, ['*'], 'vendas_page');

        $now = now();
        $faturamentoMes = (clone $query)
            ->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
            ->sum('total');

        $faturamentoAno = (clone $query)
            ->whereBetween('created_at', [$now->copy()->startOfYear(), $now->copy()->endOfYear()])
            ->sum('total');

        $relatorioClientes = (clone $query)
            ->selectRaw('cliente_nome, cliente_documento, COUNT(*) as quantidade_vendas, SUM(total) as total_faturado, MAX(created_at) as ultima_venda')
            ->groupBy('cliente_nome', 'cliente_documento')
            ->orderByDesc('total_faturado')
            ->paginate(10, ['*'], 'clientes_page');

        return view('dashboard', compact('vendas', 'faturamentoMes', 'faturamentoAno', 'relatorioClientes'));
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

    public function edit(Vendas $venda): View
    {
        $venda = $this->ownedSale($venda);
        $vendas = Vendas::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('vendas', compact('vendas', 'venda'));
    }

    public function update(Request $request, Vendas $venda): RedirectResponse
    {
        $venda = $this->ownedSale($venda);
        $venda->update($this->saleAttributes($this->validatedSaleData($request)));

        return redirect()->route('dashboard')->with('success', 'Venda atualizada com sucesso.');
    }

    public function destroy(Vendas $venda): RedirectResponse
    {
        $this->ownedSale($venda)->delete();

        return redirect()->route('dashboard')->with('success', 'Venda excluída com sucesso.');
    }

    private function ownedSale(Vendas $venda): Vendas
    {
        abort_unless((int) $venda->user_id === (int) auth()->id(), 404);

        return $venda;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Vendas::create([
            ...$this->saleAttributes($this->validatedSaleData($request)),
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Venda cadastrada com sucesso.');
    }

    private function validatedSaleData(Request $request): array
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

        return $request->validate([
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
    }

    private function saleAttributes(array $validated): array
    {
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
            throw ValidationException::withMessages([
                'items' => 'O total da venda não pode ultrapassar R$ 99.999.999,99.',
            ]);
        }

        return [
            'cliente_nome' => $validated['cliente_nome'],
            'cliente_telefone' => $validated['cliente_telefone'],
            'cliente_documento' => $validated['cliente_documento'] ?? null,
            'forma_pagamento' => $validated['forma_pagamento'],
            'itens' => $items,
            'total' => number_format($totalCents / 100, 2, '.', ''),
            'observacoes' => $validated['observacoes'] ?? null,
        ];
    }
}
