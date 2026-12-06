<div class="flex h-full flex-col">
    <!-- Brand -->
    <div class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3" @click="sidebarOpen = false">
            <span
                class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-lg font-bold text-white shadow-lg shadow-indigo-950/30">
                M
            </span>
            <span>
                <span class="block text-base font-bold tracking-wide text-white">Mini CRM</span>
                <span class="block text-[11px] font-medium uppercase tracking-[0.18em] text-slate-500">Workspace</span>
            </span>
        </a>

        <button type="button" @click="sidebarOpen = false"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden"
            aria-label="Закрыть меню">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                aria-hidden="true">
                <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-8 overflow-y-auto px-4 py-7">
        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
                Рабочее пространство
            </p>

            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" @click="sidebarOpen = false"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
                        <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
                        <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
                        <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
                    </svg>
                    <span>Обзор</span>
                </a>

                @php($clientsRouteExists = \Illuminate\Support\Facades\Route::has('clients.index'))
                <a href="{{ $clientsRouteExists ? route('clients.index') : '#' }}" @click="sidebarOpen = false"
                    class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('clients.*') ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }} {{ $clientsRouteExists ? '' : 'opacity-75' }}">
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('clients.*') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 4.5a3.5 3.5 0 0 1 0 6.8M17 15h.5a3.5 3.5 0 0 1 3.5 3.5V20" />
                        </svg>
                        <span>Клиенты</span>
                    </span>
                    @unless ($clientsRouteExists)
                        <span
                            class="rounded-md bg-white/10 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Скоро</span>
                    @endunless
                </a>

                @php($contactsRouteExists = \Illuminate\Support\Facades\Route::has('contacts.index'))
                <a href="{{ $contactsRouteExists ? route('contacts.index') : '#' }}" @click="sidebarOpen = false"
                    class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-white" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <circle cx="9" cy="8" r="3.25" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.5 20v-1.25A4.75 4.75 0 0 1 8.25 14h1.5a4.75 4.75 0 0 1 4.75 4.75V20M16 5.25a3.25 3.25 0 0 1 0 6.5M17 14.5a4.75 4.75 0 0 1 3.5 4.58V20" />
                        </svg>
                        <span>Контакты</span>
                    </span>
                    @unless ($contactsRouteExists)
                        <span
                            class="rounded-md bg-white/10 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Скоро</span>
                    @endunless
                </a>

                @php($ordersRouteExists = \Illuminate\Support\Facades\Route::has('orders.index'))
                <a href="{{ $ordersRouteExists ? route('orders.index') : '#' }}" @click="sidebarOpen = false"
                    class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-white" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 3.75h7l4 4V20a.75.75 0 0 1-.75.75h-10.5A.75.75 0 0 1 6 20V4.5a.75.75 0 0 1 .75-.75Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4M9 12h6M9 16h6" />
                        </svg>
                        <span>Заказы</span>
                    </span>
                    @unless ($ordersRouteExists)
                        <span
                            class="rounded-md bg-white/10 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Скоро</span>
                    @endunless
                </a>
                @if (Auth::user()->role == 'admin')
                    @php($usersRouteExists = \Illuminate\Support\Facades\Route::has('users.index'))
                    <a href="{{ $usersRouteExists ? route('users.index') : '#' }}" @click="sidebarOpen = false"
                        class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                        <span class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-white" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <circle cx="9" cy="8" r="3.25" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.5 20v-1.25A4.75 4.75 0 0 1 8.25 14h1.5a4.75 4.75 0 0 1 4.75 4.75V20M16 5.25a3.25 3.25 0 0 1 0 6.5M17 14.5a4.75 4.75 0 0 1 3.5 4.58V20" />
                            </svg>
                            <span>Пользователи</span>
                        </span>
                        @unless ($usersRouteExists)
                            <span
                                class="rounded-md bg-white/10 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Скоро</span>
                        @endunless
                    </a>
                @endif
            </div>
        </div>

        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
                Аккаунт
            </p>

            <a href="{{ route('profile.edit') }}" @click="sidebarOpen = false"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-white" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.25" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0 1 14 0" />
                </svg>
                <span>Профиль</span>
            </a>
        </div>
    </nav>

    <!-- User panel -->
    <div class="border-t border-white/10 p-4">
        <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-500/20 text-sm font-bold text-indigo-300">
                {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-300">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M10 4H5.75A1.75 1.75 0 0 0 4 5.75v12.5A1.75 1.75 0 0 0 5.75 20H10M15 16l4-4-4-4M19 12H9" />
                </svg>
                <span>Выйти из аккаунта</span>
            </button>
        </form>
    </div>
</div>
