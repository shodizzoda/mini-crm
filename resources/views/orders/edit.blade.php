
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Редактировать заказ
        </h2>
    </x-slot>

    <section class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Название заказа --}}
                    <div class="mb-4">
                        <label for="title" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Название заказа
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $order->title) }}"
                            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('title')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Компания --}}
                    <div class="mb-4">
                        <label for="client_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Компания
                        </label>

                        <select
                            name="client_id"
                            id="client_id"
                            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >
                            <option value="">Выберите компанию</option>

                            @foreach ($clients as $client)
                                <option
                                    value="{{ $client->id }}"
                                    @selected(old('client_id', $order->client_id) == $client->id)
                                >
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('client_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ответственный сотрудник --}}
                    <div class="mb-6">
                        <label for="assigned_user_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Ответственный сотрудник
                        </label>

                        <select
                            name="assigned_user_id"
                            id="assigned_user_id"
                            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="" @selected(old('assigned_user_id', $order->assigned_user_id) == '')>
                                Не назначен
                            </option>

                            @foreach ($employees as $employee)
                                <option
                                    value="{{ $employee->id }}"
                                    @selected(old('assigned_user_id', $order->assigned_user_id) == $employee->id)
                                >
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('assigned_user_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Кнопки --}}
                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('orders.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-500"
                        >
                            Отмена
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700"
                        >
                            Сохранить изменения
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </section>
</x-app-layout>
