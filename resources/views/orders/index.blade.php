<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Заказы
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Список заказов и информация об их выполнении.
                </p>
            </div>

            @if (in_array(auth()->user()->role, ['admin', 'manager'], true))
                <a href="{{ route('orders.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>

                    Создать заказ
                </a>
            @endif
        </div>
    </x-slot>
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
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3.5h.01" />
                <circle cx="12" cy="12" r="9" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    <section class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Поиск и фильтрация --}}
            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <form action="{{ route('orders.index') }}" method="GET">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

                        {{-- Поиск --}}
                        <div class="lg:col-span-2">
                            <label for="search" class="mb-1.5 block text-sm font-medium text-gray-700">
                                Поиск заказа
                            </label>

                            <input type="search" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Название заказа или имя клиента..."
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        {{-- Статус --}}
                        <div>
                            <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                                Статус
                            </label>

                            <select name="status" id="status"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Все статусы</option>

                                @foreach (\App\Enums\OrderStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Ответственный сотрудник --}}
                        @if (auth()->user()->role !== 'employee')
                            <div>
                                <label for="assigned_user_id" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Ответственный
                                </label>

                                <select name="assigned_user_id" id="assigned_user_id"
                                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Все сотрудники</option>

                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" @selected((string) request('assigned_user_id') === (string) $employee->id)>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                    </div>

                    {{-- Кнопки --}}
                    <div class="mt-5 flex flex-wrap justify-end gap-3">
                        <a href="{{ route('orders.index') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Сбросить
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700">
                            Найти
                        </button>
                    </div>

                </form>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    #
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Название заказа
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Клиент
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Ответственный
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Статус
                                </th>
                                @if (Auth::user()->role !== 'employee')
                                    <th scope="col"
                                        class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Действия
                                    </th>
                                @endif
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Дата создания
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">

                            @forelse ($orders as $order)
                                <tr class="transition hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                        {{ $orders->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-medium text-gray-900">
                                            {{ $order->title }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                        {{ $order->client?->name ?? '—' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                        {{ $order->user?->name ?? 'Не назначен' }}
                                    </td>


                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form action="{{ route('orders.status.update', $order) }}" method="POST"
                                            class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                                                @foreach (\App\Enums\OrderStatus::cases() as $status)
                                                    <option value="{{ $status->value }}" @selected($order->status === $status)>
                                                        {{ $status->label() }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit"
                                                class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md">
                                                Изменить
                                            </button>
                                        </form>
                                    </td>

                                    @if (Auth::user()->role !== 'employee')
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="flex items-center justify-end gap-2">

                                                {{-- Редактировать --}}
                                                <a href="{{ route('orders.edit', $order) }}" title="Редактировать"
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
                                                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                                    onsubmit="return confirm('Удалить заказ «{{ $order->title }}»?');"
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
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                        {{ $order->created_at?->format('d.m.Y H:i') ?? '—' }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">

                                            <svg class="mb-3 h-10 w-10 text-gray-300" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>

                                            <p class="text-sm font-medium text-gray-700">
                                                Заказов пока нет
                                            </p>

                                            <p class="mt-1 text-sm text-gray-500">
                                                Здесь будут отображаться заказы.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $orders->links() }}
                    </div>
                @endif

            </div>
        </div>
    </section>

</x-app-layout>
