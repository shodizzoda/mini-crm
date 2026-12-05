<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Рабочее пространство</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Обзор</h1>
                <p class="mt-1 text-sm text-slate-500">Добро пожаловать в Mini CRM. Здесь будет собрана ваша рабочая
                    информация.</p>
            </div>
            <div
                class="inline-flex items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm sm:self-auto">
                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" aria-hidden="true">
                    <rect x="3.5" y="5" width="17" height="15.5" rx="2" />
                    <path stroke-linecap="round" d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17" />
                </svg>
                {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>
    </x-slot>

    @php($clientsIndexExists = \Illuminate\Support\Facades\Route::has('clients.index'))
    @php($clientsCreateExists = \Illuminate\Support\Facades\Route::has('clients.create'))

    <div class="space-y-7">
        <!-- Welcome panel -->
        <section class="relative isolate overflow-hidden rounded-2xl bg-slate-900 px-6 py-8 shadow-sm sm:px-8 sm:py-9">
            <div class="absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 right-1/3 -z-10 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-indigo-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Ваша CRM-система
                    </span>

                    <h2 class="mt-4 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Здравствуйте, {{ Auth::user()->name }}!
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                        Организуйте работу с компаниями, контактами и заказами в одном месте. Начните с добавления
                        первого клиента.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @if ($clientsCreateExists)
                            <a href="{{ route('clients.create') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-950/30 transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-900">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                </svg>
                                Добавить клиента
                            </a>
                        @else
                            <span
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-slate-300">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l2.5 1.5M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />
                                </svg>
                                Раздел клиентов скоро появится
                            </span>
                        @endif

                        @if ($clientsIndexExists)
                            <a href="{{ route('clients.index') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-white/15 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">
                                Открыть клиентов
                            </a>
                        @endif
                    </div>
                </div>

                <div class="hidden shrink-0 items-center justify-center lg:flex">
                    <div
                        class="flex h-36 w-36 items-center justify-center rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-slate-950/30">
                        <svg class="h-20 w-20 text-indigo-300" viewBox="0 0 96 96" fill="none" aria-hidden="true">
                            <rect x="13" y="18" width="70" height="60" rx="12" stroke="currentColor"
                                stroke-width="3" />
                            <circle cx="36" cy="40" r="9" stroke="currentColor" stroke-width="3" />
                            <path d="M21 67c1.8-9 7.2-13.5 15-13.5S49.2 58 51 67" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" />
                            <path d="M59 35h14M59 46h14M59 57h9" stroke="#67E8F9" stroke-width="3"
                                stroke-linecap="round" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main sections -->
        <section>
            <div class="mb-4 flex items-end justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Разделы системы</h3>
                    <p class="mt-1 text-sm text-slate-500">Основные инструменты для работы команды.</p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <a href="{{ $clientsIndexExists ? route('clients.index') : '#' }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 4.5a3.5 3.5 0 0 1 0 6.8M17 15h.5a3.5 3.5 0 0 1 3.5 3.5V20" />
                            </svg>
                        </div>
                        @if ($clientsIndexExists)
                            <span
                                class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Доступно</span>
                        @else
                            <span
                                class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">В
                                разработке</span>
                        @endif
                    </div>
                    <h4 class="mt-4 font-bold text-slate-900 group-hover:text-indigo-700">Клиенты</h4>
                    <p class="mt-1 text-sm leading-5 text-slate-500">Компании, с которыми работает ваша команда.</p>
                    <div class="mt-5 flex items-center gap-2 text-sm font-semibold text-indigo-600">
                        Перейти к разделу
                        <svg class="h-4 w-4 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </div>
                </a>
                <a href="{{ $clientsIndexExists ? route('contacts.index') : '#' }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="green"
                                stroke-width="1.7" aria-hidden="true">
                                <circle cx="9" cy="8" r="3.25" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.5 20v-1.25A4.75 4.75 0 0 1 8.25 14h1.5a4.75 4.75 0 0 1 4.75 4.75V20M16 5.25a3.25 3.25 0 0 1 0 6.5M17 14.5a4.75 4.75 0 0 1 3.5 4.58V20" />
                            </svg>
                        </div>
                        @if ($clientsIndexExists)
                            <span
                                class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Доступно</span>
                        @else
                            <span
                                class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">В
                                разработке</span>
                        @endif
                    </div>
                    <h4 class="mt-4 font-bold text-slate-900 group-hover:text-indigo-700">Контакты</h4>
                    <p class="mt-1 text-sm leading-5 text-slate-500">Люди и представители внутри компаний-клиентов.</p>
                    <div class="mt-5 flex items-center gap-2 text-sm font-semibold text-indigo-600">
                        Перейти к разделу
                        <svg class="h-4 w-4 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </div>
                </a>

                {{-- <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <circle cx="9" cy="8" r="3.25" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 20v-1.25A4.75 4.75 0 0 1 8.25 14h1.5a4.75 4.75 0 0 1 4.75 4.75V20M16 5.25a3.25 3.25 0 0 1 0 6.5M17 14.5a4.75 4.75 0 0 1 3.5 4.58V20" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">Следующий этап</span>
                    </div>
                    <h4 class="mt-4 font-bold text-slate-900">Контакты</h4>
                    <p class="mt-1 text-sm leading-5 text-slate-500">Люди и представители внутри компаний-клиентов.</p>
                    <div class="mt-5 text-sm font-semibold text-slate-400">Скоро появится</div>
                </div> --}}

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M7 3.75h7l4 4V20a.75.75 0 0 1-.75.75h-10.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4M9 12h6M9 16h6" />
                            </svg>
                        </div>
                        <span
                            class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">Следующий
                            этап</span>
                    </div>
                    <h4 class="mt-4 font-bold text-slate-900">Заказы</h4>
                    <p class="mt-1 text-sm leading-5 text-slate-500">Задачи, статусы и ответственные сотрудники.</p>
                    <div class="mt-5 text-sm font-semibold text-slate-400">Скоро появится</div>
                </div>
            </div>
        </section>

        <!-- Getting started -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-bold text-slate-900">С чего начать?</h3>
                    <p class="mt-1 text-sm text-slate-500">Постепенно наполняйте систему рабочими данными.</p>
                </div>
                <span
                    class="inline-flex w-fit items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">Быстрый
                    старт</span>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-3">
                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-sm font-bold text-indigo-700">1</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Добавьте клиента</p>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Создайте карточку компании и сохраните
                            основные данные.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-sm font-bold text-cyan-700">2</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Добавьте контакты</p>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Укажите людей, с которыми ваша команда
                            общается.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-sm font-bold text-violet-700">3</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Создайте заказ</p>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Назначьте ответственного и отслеживайте
                            выполнение.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
