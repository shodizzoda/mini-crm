
<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">

        {{-- Header --}}
        <div>
            <p class="text-sm text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">
                    Главная
                </a>
                <span class="mx-2">/</span>
                <a href="{{ route('contacts.index') }}" class="hover:text-indigo-600">
                    Контакты
                </a>
                <span class="mx-2">/</span>
                Создание
            </p>

            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                Добавить контакт
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Добавьте контактное лицо и привяжите его к клиенту.
            </p>
        </div>

        {{-- Form --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-900">
                    Информация о контакте
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Заполните информацию о контактном лице.
                </p>
            </div>

            <form action="{{ route('contacts.store') }}" method="POST"
                  class="space-y-6 p-6">
                @csrf

                {{-- Client --}}
                <div>
                    <label for="client_id"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Клиент <span class="text-red-500">*</span>
                    </label>

                    <select name="client_id" id="client_id"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">Выберите клиента</option>

                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}"
                                @selected(old('client_id') == $client->id)>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('client_id')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($clients->isEmpty())
                        <p class="mt-2 text-sm text-amber-600">
                            Сначала необходимо создать клиента.
                            <a href="{{ route('clients.create') }}"
                               class="font-semibold underline hover:text-amber-700">
                                Создать клиента
                            </a>
                        </p>
                    @endif
                </div>

                {{-- Name --}}
                <div>
                    <label for="name"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Имя контакта <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="name" id="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Например, Иван Иванов"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('name')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Position --}}
                <div>
                    <label for="position"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Должность
                    </label>

                    <input type="text" name="position" id="position"
                           value="{{ old('position') }}"
                           placeholder="Например, Менеджер по продажам"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('position')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Телефон <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="phone" id="phone"
                           value="{{ old('phone') }}"
                           required
                           placeholder="+992 900 00 00 00"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('phone')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Email
                    </label>

                    <input type="email" name="email" id="email"
                           value="{{ old('email') }}"
                           placeholder="example@company.com"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('contacts.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Отмена
                    </a>

                    <button type="submit"
                            @disabled($clients->isEmpty())
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Создать контакт
                    </button>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>
