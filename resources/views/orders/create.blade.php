<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Создание заказа
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Заполните информацию о новом заказе.
            </p>
        </div>
    </x-slot>

    <section class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Информация о заказе
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Укажите название, клиента и ответственного сотрудника.
                    </p>
                </div>

                <form method="POST" action="{{ route('orders.store') }}" class="space-y-6 px-6 py-6">
                    @csrf

                    {{-- Название заказа --}}
                    <div>
                        <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                            Название заказа <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            placeholder="Например: Разработка сайта"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('title') border-red-500 @enderror">

                        @error('title')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Клиент --}}
                    <div>
                        <label for="client_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Клиент <span class="text-red-500">*</span>
                        </label>

                        <select name="client_id" id="client_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('client_id') border-red-500 @enderror">
                            <option value="">Выберите клиента</option>

                            @forelse ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                    {{ $client->name }}
                                </option>
                            @empty
                                <option value="" disabled>Клиенты пока не добавлены</option>
                            @endforelse
                        </select>

                        @error('client_id')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ответственный сотрудник --}}
                    <div>
                        <label for="assigned_user_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Ответственный сотрудник
                        </label>

                        <select name="assigned_user_id" id="assigned_user_id"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('assigned_user_id') border-red-500 @enderror">
                            <option value="">Не назначен</option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('assigned_user_id') == $employee->id)>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>

                        <p class="mt-1.5 text-xs text-gray-500">
                            Вы можете назначить сотрудника сейчас или оставить заказ неназначенным.
                        </p>

                        @error('assigned_user_id')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Кнопки --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

                        <a href="{{ route('orders.index') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Отмена
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/40">
                            Создать заказ
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </section>

</x-app-layout>
