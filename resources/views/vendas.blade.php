@php($isEditing = isset($venda))

<x-app-layout>
    <!-- 1. O Header deve conter APENAS o título -->
    <x-slot name="header">
        <div>
            <span class="eyebrow text-xs uppercase tracking-widest text-gray-400">ÁREA DE ADMINISTRADOR</span>
            <h1 class="page-title font-serif text-3xl text-gray-900 mt-1">{{ $isEditing ? 'EDITAR VENDA' : 'REGISTRO DE VENDAS' }}</h1>
        </div>
    </x-slot>

    <!-- 2. O Conteúdo Principal fica FORA do slot -->
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Confira os dados da venda:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $isEditing ? route('dashboard.vendas.update', $venda) : route('dashboard.vendas.store') }}" method="POST" data-sale-form>
                @csrf
                @if ($isEditing)
                    @method('PATCH')
                @endif

                <!-- Card Principal -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">

                    <!-- Seção 1: Dados do Cliente -->
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Dados do Cliente
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="cliente_nome" class="block text-sm font-medium text-gray-700 mb-1">Nome do Cliente</label>
                                <input type="text" name="cliente_nome" id="cliente_nome" value="{{ old('cliente_nome', $venda->cliente_nome ?? '') }}" maxlength="255" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="Ex: João da Silva" required>
                            </div>
                            <div>
                                <label for="cliente_documento" class="block text-sm font-medium text-gray-700 mb-1">CPF / CNPJ</label>
                                <input type="text" name="cliente_documento" id="cliente_documento" value="{{ old('cliente_documento', $venda->cliente_documento ?? '') }}" inputmode="numeric" maxlength="18" data-mask="cpf-cnpj" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="000.000.000-00">
                            </div>
                            <div>
                                <label for="cliente_telefone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                                <input type="text" name="cliente_telefone" id="cliente_telefone" value="{{ old('cliente_telefone', $venda->cliente_telefone ?? '') }}" inputmode="tel" maxlength="15" data-mask="phone" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="(00) 00000-0000" required>
                            </div>
                            <div>
                                <label for="forma_pagamento" class="block text-sm font-medium text-gray-700 mb-1">Forma de pagamento</label>
                                <select name="forma_pagamento" id="forma_pagamento" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                                    <option value="">Selecione a forma de pagamento</option>
                                    <option value="dinheiro" @selected(old('forma_pagamento', $venda->forma_pagamento ?? '') === 'dinheiro')>Dinheiro</option>
                                    <option value="pix" @selected(old('forma_pagamento', $venda->forma_pagamento ?? '') === 'pix')>Pix</option>
                                    <option value="cartao_credito" @selected(old('forma_pagamento', $venda->forma_pagamento ?? '') === 'cartao_credito')>Cartão de crédito</option>
                                    <option value="cartao_debito" @selected(old('forma_pagamento', $venda->forma_pagamento ?? '') === 'cartao_debito')>Cartão de débito</option>
                                    <option value="transferencia" @selected(old('forma_pagamento', $venda->forma_pagamento ?? '') === 'transferencia')>Transferência</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Seção 2: Itens da Venda -->
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Itens da Venda
                            </h3>
                            <button type="button" data-add-item class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Adicionar Item
                            </button>
                        </div>

                        <div class="space-y-4" data-item-list>
                            @foreach (old('items', $isEditing ? $venda->itens : [['descricao' => '', 'quantidade' => 1, 'valor_unitario' => '']]) as $index => $item)
                                <div class="grid grid-cols-12 gap-4 items-end bg-gray-50 p-4 rounded-lg border border-gray-200" data-sale-item>
                                    <div class="col-span-12 md:col-span-5">
                                        <label for="item-descricao-{{ $index }}" class="block text-xs font-medium text-gray-500 mb-1">Produto / Serviço</label>
                                        <input id="item-descricao-{{ $index }}" name="items[{{ $index }}][descricao]" value="{{ $item['descricao'] ?? '' }}" maxlength="255" required data-item-description placeholder="Ex.: Vestido floral" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    </div>
                                    <div class="col-span-4 md:col-span-2">
                                        <label for="item-quantidade-{{ $index }}" class="block text-xs font-medium text-gray-500 mb-1">Qtd.</label>
                                        <input id="item-quantidade-{{ $index }}" name="items[{{ $index }}][quantidade]" type="number" value="{{ $item['quantidade'] ?? 1 }}" min="1" max="100000" step="1" required data-item-quantity class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-center">
                                    </div>
                                    <div class="col-span-5 md:col-span-2">
                                        <label for="item-valor-{{ $index }}" class="block text-xs font-medium text-gray-500 mb-1">Valor unit. (R$)</label>
                                        <input id="item-valor-{{ $index }}" name="items[{{ $index }}][valor_unitario]" type="text" value="{{ $item['valor_unitario'] ?? '' }}" inputmode="decimal" maxlength="12" placeholder="0,00" required data-item-price class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-right">
                                    </div>
                                    <div class="col-span-2 md:col-span-2 text-right pb-2">
                                        <span class="font-medium text-gray-800" data-item-total>R$ 0,00</span>
                                    </div>
                                    <div class="col-span-1 md:col-span-1 flex justify-end pb-1">
                                        <button type="button" data-remove-item class="text-red-500 hover:text-red-700 p-1" title="Remover item" aria-label="Remover item">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <template data-item-template>
                            <div class="grid grid-cols-12 gap-4 items-end bg-gray-50 p-4 rounded-lg border border-gray-200" data-sale-item>
                                <div class="col-span-12 md:col-span-5">
                                    <label for="item-descricao-__INDEX__" class="block text-xs font-medium text-gray-500 mb-1">Produto / Serviço</label>
                                    <input id="item-descricao-__INDEX__" name="items[__INDEX__][descricao]" maxlength="255" required data-item-description placeholder="Ex.: Vestido floral" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                </div>
                                <div class="col-span-4 md:col-span-2">
                                    <label for="item-quantidade-__INDEX__" class="block text-xs font-medium text-gray-500 mb-1">Qtd.</label>
                                    <input id="item-quantidade-__INDEX__" name="items[__INDEX__][quantidade]" type="number" value="1" min="1" max="100000" step="1" required data-item-quantity class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-center">
                                </div>
                                <div class="col-span-5 md:col-span-2">
                                    <label for="item-valor-__INDEX__" class="block text-xs font-medium text-gray-500 mb-1">Valor unit. (R$)</label>
                                    <input id="item-valor-__INDEX__" name="items[__INDEX__][valor_unitario]" type="text" inputmode="decimal" maxlength="12" placeholder="0,00" required data-item-price class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-right">
                                </div>
                                <div class="col-span-2 md:col-span-2 text-right pb-2"><span class="font-medium text-gray-800" data-item-total>R$ 0,00</span></div>
                                <div class="col-span-1 md:col-span-1 flex justify-end pb-1">
                                    <button type="button" data-remove-item class="text-red-500 hover:text-red-700 p-1" title="Remover item" aria-label="Remover item">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Seção 3: Rodapé do Formulário (Resumo e Ações) -->
                    <div class="p-6 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="text-sm text-gray-500 w-full md:w-auto">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                            <textarea name="observacoes" maxlength="5000" class="w-full md:w-80 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" rows="2" placeholder="Informações adicionais...">{{ old('observacoes', $venda->observacoes ?? '') }}</textarea>
                        </div>

                        <div class="flex flex-col items-end gap-4 w-full md:w-auto">
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Total da Venda</p>
                                <p class="font-serif text-2xl text-gray-900" data-sale-total>R$ 0,00</p>
                            </div>

                            <div class="flex gap-3 w-full md:w-auto">
                                <a href="{{ route('dashboard') }}" class="w-full md:w-auto text-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                                    Cancelar
                                </a>
                                <button type="submit" class="w-full md:w-auto px-6 py-2 bg-gray-900 border border-transparent rounded-md text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition">
                                    {{ $isEditing ? 'Atualizar Venda' : 'Salvar Venda' }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

            <section class="mt-10" aria-labelledby="vendas-recentes">
                <div class="mb-4 flex items-center justify-between">
                    <h2 id="vendas-recentes" class="text-xl font-medium text-gray-900">Vendas recentes</h2>
                    <span class="text-sm text-gray-500">{{ $vendas->total() }} {{ $vendas->total() === 1 ? 'venda' : 'vendas' }}</span>
                </div>
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    @forelse ($vendas as $venda)
                        <article class="flex flex-col gap-3 border-b border-gray-100 p-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $venda->cliente_nome }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ count($venda->itens) }} {{ count($venda->itens) === 1 ? 'item' : 'itens' }} · {{ $venda->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <p class="font-semibold text-gray-900">R$ {{ number_format((float) $venda->total, 2, ',', '.') }}</p>
                        </article>
                    @empty
                        <p class="p-6 text-sm text-gray-500">As vendas cadastradas aparecerão aqui.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $vendas->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
