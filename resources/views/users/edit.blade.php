<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактирование пользователя
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-4">
                        <label for="name" class="block font-medium text-sm text-gray-700 mb-1">
                            Имя
                        </label>

                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            required
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">
                            Email
                        </label>

                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            required
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-4">
                        <label for="role" class="block font-medium text-sm text-gray-700 mb-1">
                            Роль
                        </label>

                        @if ((int) auth()->id() === (int) $user->id)
                            <div class="w-full border border-gray-300 rounded-md bg-gray-100 px-3 py-2 text-gray-600">
                                Администратор (собственная роль не может быть изменена)
                            </div>
                        @else
                            <select name="role" id="role" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="employee"
                                    {{ old('role', $user->role) === 'employee' ? 'selected' : '' }}>
                                    Сотрудник
                                </option>

                                <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>
                                    Менеджер
                                </option>

                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    Администратор
                                </option>
                            </select>
                        @endif

                        @error('role')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">
                            Новый пароль
                        </label>

                        <input type="password" name="password" id="password" autocomplete="new-password"
                            placeholder="Оставьте пустым, если не хотите менять пароль"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-6">
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-1">
                            Подтвердите новый пароль
                        </label>

                        <input type="password" name="password_confirmation" id="password_confirmation"
                            autocomplete="new-password"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md transition">
                            Сохранить изменения
                        </button>

                        <a href="{{ route('users.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-md transition">
                            Отмена
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
