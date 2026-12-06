<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Пользователи
        </h2>
    </x-slot>

    <section class="py-15">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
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
