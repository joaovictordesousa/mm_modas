<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="eyebrow">ÁREA DA CLIENTE</span>
            <h1 class="page-title">Seu espaço</h1>
        </div>
    </x-slot>

    <div class="app-container dashboard-content py-8">

        <!-- 1. Card de Boas-vindas -->
        <section class="welcome-card">
            <div class="welcome-copy">
                <span class="eyebrow eyebrow-light">QUE BOM TER VOCÊ</span>
                <h2>Olá, {{ Auth::user()->name }}.</h2>
                <p>Seu espaço está pronto. Aqui você pode cuidar da sua conta com tranquilidade.</p>
                <a class="welcome-link" href="{{ route('profile.edit') }}">Gerenciar meu perfil <span aria-hidden="true">→</span></a>
            </div>
            <div class="welcome-art" aria-hidden="true">
                <span class="art-orbit art-orbit-one"></span>
                <span class="art-orbit art-orbit-two"></span>
                <span class="art-monogram">M</span>
                <span class="art-sparkle">✳</span>
            </div>
        </section>

        <!-- 2. Tabela de Vendas (Agora ela vem logo depois do card roxo) -->
        <section class="mt-10" aria-labelledby="dashboard-sales-heading">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="eyebrow">ACOMPANHAMENTO</span>
                    <h2 id="dashboard-sales-heading" class="mt-2 font-serif text-2xl font-normal text-gray-900">Vendas cadastradas</h2>
                </div>
                <a href="{{ route('dashboard.vendas') }}" class="inline-flex items-center justify-center rounded-lg bg-[#743e53] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#603447] shadow-sm">
                    Registrar venda <span class="ml-2" aria-hidden="true">+</span>
                </a>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold">Cliente</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Contato</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Pagamento</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Data</th>
                                <th scope="col" class="px-6 py-4 text-right font-semibold">Total</th>
                                <th scope="col" class="px-6 py-4 text-center font-semibold">Ações</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($vendas as $venda)
                                <tr class="group transition hover:bg-gray-50/60">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-medium text-gray-900">{{ $venda->cliente_nome }}</span>
                                            @if ($venda->cliente_documento)
                                                <span class="text-xs text-gray-500 mt-0.5">{{ $venda->cliente_documento }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                        {{ $venda->cliente_telefone ?: '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="text-gray-600">
                                            {{ ucfirst(str_replace('_', ' ', $venda->forma_pagamento ?? 'Não informado')) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-600 text-xs">
                                        {{ $venda->created_at->format('d/m/Y') }}
                                        <span class="block text-gray-400 mt-0.5">{{ $venda->created_at->format('H:i') }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <span class="font-semibold text-gray-900">
                                            R$ {{ number_format((float) $venda->total, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2 opacity-60 group-hover:opacity-100 transition">
                                            <a href="#" title="Ver detalhes" class="p-1.5 text-gray-400 hover:text-[#743e53] hover:bg-[#743e53]/10 rounded-md transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <form action="#" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja excluir esta venda?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Excluir venda" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#743e53]/10 mb-4">
                                            <svg class="h-6 w-6 text-[#743e53]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-sm font-semibold text-gray-900">Nenhuma venda registrada</h3>
                                        <p class="mt-1 text-sm text-gray-500">Comece registrando sua primeira venda no botão acima.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($vendas->hasPages())
                    <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4">
                        {{ $vendas->links() }}
                    </div>
                @endif
            </div>
        </section>

        <!-- 3. Visão Geral (Agora ela desceu para baixo da tabela) -->
        <div class="dashboard-section-heading mt-12">
            <div>
                <span class="eyebrow">TUDO EM UM SÓ LUGAR</span>
                <h2>Visão geral</h2>
            </div>
        </div>

        <section class="dashboard-cards" aria-label="Resumo da conta">
            <article class="dashboard-card">
                <span class="card-icon card-icon-rose" aria-hidden="true">✦</span>
                <div>
                    <h3>Conta ativa</h3>
                    <p>Seu acesso está funcionando normalmente.</p>
                </div>
                <span class="status-pill"><span></span> Ativa</span>
            </article>

            <article class="dashboard-card">
                <span class="card-icon card-icon-sand" aria-hidden="true">◎</span>
                <div>
                    <h3>Seus dados</h3>
                    <p>{{ Auth::user()->email }}</p>
                </div>
                <a class="card-action" href="{{ route('profile.edit') }}" aria-label="Editar meus dados">→</a>
            </article>
        </section>

    </div>
</x-app-layout>
