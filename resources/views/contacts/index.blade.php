<x-app-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-500">
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">
                        Главная
                    </a>
                    <span class="mx-2">/</span>
                    Контакты
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                    Контакты
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Контактные лица ваших клиентов
                </p>
            </div>

            <a href="{{ route('contacts.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Добавить контакт
            </a>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Contacts table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">
                        Все контакты
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Всего контактов: {{ $contacts->total() }}
                    </p>
                </div>
            </div>

            @if ($contacts->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Контакт
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Клиент
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Должность
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Телефон
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Email
                                </th>
                                <th scope="col"
                                    class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Действия
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach ($contacts as $contact)
                                <tr class="transition hover:bg-slate-50">

                                    {{-- Contact name --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="font-medium text-slate-900">
                                            {{ $contact->name }}
                                        </div>
                                    </td>

                                    {{-- Client --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="text-sm font-medium text-indigo-600">
                                            {{ $contact->client?->name ?? '—' }}
                                        </span>
                                    </td>

                                    {{-- Position --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $contact->position ?: '—' }}
                                    </td>

                                    {{-- Phone --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        @if ($contact->phone)
                                            <a href="tel:{{ $contact->phone }}" class="hover:text-indigo-600">
                                                {{ $contact->phone }}
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- Email --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        @if ($contact->email)
                                            <a href="mailto:{{ $contact->email }}" class="hover:text-indigo-600">
                                                {{ $contact->email }}
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            {{-- Редактировать --}}
                                            <a href="{{ route('contacts.edit', $contact) }}" title="Редактировать"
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
                                            <form method="POST" action="{{ route('contacts.destroy', $contact) }}"
                                                onsubmit="return confirm('Удалить контакта «{{ $contact->name }}»?');"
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

                </div>
                </td>
                </tr>
            @endforeach
            </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="border-t border-slate-200 px-5 py-4">
            {{ $contacts->links() }}
        </div>
    @else
        {{-- Empty state --}}
        <div class="px-5 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87m10-9a4 4 0 11-8 0 4 4 0 018 0zm6 4a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>

            <h3 class="mt-4 text-sm font-semibold text-slate-900">
                Контактов пока нет
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Добавьте первый контакт, чтобы начать работу.
            </p>

            <a href="{{ route('contacts.create') }}"
                class="mt-5 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Добавить контакт
            </a>
        </div>
        @endif

    </div>
    </div>
</x-app-layout>
