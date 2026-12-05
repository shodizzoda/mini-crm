<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-slate-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-indigo-600">Обзор</a>
                <span>/</span>
                <a href="{{ route('clients.index') }}" class="transition hover:text-indigo-600">Клиенты</a>
                <span>/</span>
                <span class="text-slate-600">Редактирование</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Редактировать клиента</h1>
            <p class="mt-1 text-sm text-slate-500">Заполните основные данные компании.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('clients.update', $client) }}" class="space-y-6">
            @method('PUT')
            @csrf

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 20.25h16.5M5.25 20.25V7.5l6.75-3.75 6.75 3.75v12.75M8.25 9.75h.01M12 9.75h.01M15.75 9.75h.01M8.25 13.5h.01M12 13.5h.01M15.75 13.5h.01M10.5 20.25v-3.75h3v3.75" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-900">Информация о компании</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Основные контактные данные клиента</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 px-5 py-6 sm:px-6">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Название компании <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $client->name) }}"
                            required
                            autofocus
                            autocomplete="organization"
                            placeholder="Например, ООО «Сомон»"
                            class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                            aria-describedby="{{ $errors->has('name') ? 'name-error' : 'name-hint' }}"
                        >
                        @error('name')
                            <p id="name-error" class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @else
                            <p id="name-hint" class="mt-2 text-xs text-slate-400">Укажите официальное или рабочее название компании.</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                            Телефон <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone', $client->phone) }}"
                            required
                            autocomplete="tel"
                            placeholder="+992 900 00 00 00"
                            class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition focus:border-indigo-500 focus:ring-indigo-500 @error('phone') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                        >
                        @error('phone')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $client->email) }}"
                            autocomplete="email"
                            placeholder="company@example.com"
                            class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a
                    href="{{ route('clients.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    Отмена
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Сохранить клиента
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
