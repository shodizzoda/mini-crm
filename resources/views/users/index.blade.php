<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Пользователи
                </h2>
            </div>
            @if (in_array(auth()->user()->role, ['admin'], true))
                <a href="{{ route('users.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>

                    Создать пользователя
                </a>
            @endif
        </div>
    </x-slot>


    <section class="py-15">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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


            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">

                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5">
                        Список пользователей
                    </h3>

                    @php
                        $roleLabels = [
                            'admin' => 'Администратор',
                            'manager' => 'Менеджер',
                            'employee' => 'Сотрудник',
                        ];
                    @endphp

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        ID
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Имя
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Email
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Роль
                                    </th>
                                    @if (Auth::user()->role === 'admin')
                                        <th scope="col"
                                            class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Действия
                                        </th>
                                    @endif
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Дата регистрации
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($users as $user)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">

                                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $user->id }}
                                        </td>

                                        <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $user->name }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $roleLabels[$user->role] ?? $user->role }}
                                        </td>
                                        @if (Auth::user()->role === 'admin')
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <div class="flex items-center justify-end gap-2">

                                                    {{-- Редактировать --}}
                                                    <a href="{{ route('users.edit', $user) }}" title="Редактировать"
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
                                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                        onsubmit="return confirm('Удалить пользователя «{{ $user->name }}»?');"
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
                                        @endif
                                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $user->created_at->format('d.m.Y H:i') }}
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                            Пользователей пока нет.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-5">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </section>
</x-app-layout>
