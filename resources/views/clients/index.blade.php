<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-slate-400">
                    <a href="{{ route('dashboard') }}" class="transition hover:text-indigo-600">Обзор</a>
                    <span>/</span>
                    <span class="text-slate-600">Клиенты</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Клиенты</h1>
                <p class="mt-1 text-sm text-slate-500">Компании и организации, с которыми работает ваша команда.</p>
            </div>

            <a href="{{ route('clients.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                Добавить клиента
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7" />
                    <circle cx="12" cy="12" r="9" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @elseif (session('error'))
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
                role="alert">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3.5h.01" />
                    <circle cx="12" cy="12" r="9" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-bold text-slate-900">Все клиенты</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        @if ($clients->total() === 1)
                            Найден 1 клиент
                        @else
                            Всего клиентов: {{ $clients->total() }}
                        @endif
                    </p>
                </div>
                <span
                    class="inline-flex w-fit items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                    {{ $clients->total() }} записей
                </span>
            </div>

            @if ($clients->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th scope="col"
                                    class="whitespace-nowrap px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500 sm:px-6">
                                    Клиент
                                </th>
                                <th scope="col"
                                    class="whitespace-nowrap px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Телефон
                                </th>
                                <th scope="col"
                                    class="whitespace-nowrap px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Email
                                </th>
                                <th scope="col"
                                    class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Действия
                                </th>
                                <th scope="col"
                                    class="whitespace-nowrap px-5 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500 sm:px-6">
                                    ID
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($clients as $client)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-sm font-bold text-indigo-700">
                                                {{ mb_strtoupper(mb_substr($client->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="max-w-xs truncate text-sm font-semibold text-slate-900">
                                                    {{ $client->name }}
                                                </p>
                                                <p class="mt-0.5 text-xs text-slate-400">Клиентская компания</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $client->phone ?: '—' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        @if ($client->email)
                                            <a href="mailto:{{ $client->email }}"
                                                class="transition hover:text-indigo-600">
                                                {{ $client->email }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">

                                            {{-- Редактировать --}}
                                            <a href="{{ route('clients.edit', $client) }}" title="Редактировать"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">

                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.687a2.25 2.25 0 1 1 3.182 3.182l-9.53 9.53a4.5 4.5 0 0 1-1.897 1.13l-2.685.805.805-2.685a4.5 4.5 0 0 1 1.13-1.897l7.308-7.308Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m19.5 7.5-3-3" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19.5 12.75V19.5A2.25 2.25 0 0 1 17.25 21.75H4.5A2.25 2.25 0 0 1 2.25 19.5V6.75A2.25 2.25 0 0 1 4.5 4.5h6.75" />
                                                </svg>
                                            </a>

                                            {{-- Удалить --}}
                                            <form method="POST" action="{{ route('clients.destroy', $client) }}"
                                                onsubmit="return confirm('Удалить клиента «{{ $client->name }}»?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" title="Удалить"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/40">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6 7h12m-10 0 .5 13h7L16 7M9 7V4h6v3m-5 4v5m4-5v5" />
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-5 py-4 text-right text-xs font-medium tabular-nums text-slate-400 sm:px-6">
                                        #{{ $client->id }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $clients->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 4.5a3.5 3.5 0 0 1 0 6.8M17 15h.5a3.5 3.5 0 0 1 3.5 3.5V20" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Пока нет клиентов</h3>
                    <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">
                        Добавьте первую компанию, чтобы начать вести клиентскую базу в Mini CRM.
                    </p>
                    <a href="{{ route('clients.create') }}"
                        class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Добавить первого клиента
                    </a>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
