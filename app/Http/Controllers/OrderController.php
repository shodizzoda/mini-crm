<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\OrderUpdateRequest;
use App\Http\Requests\OrderUpdateStatusRequest;
use App\Http\Requests\SearchFilterRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    public function index(SearchFilterRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        // Получаем только проверенные данные из запроса
        $data = $request->validated();

        $search = $data['search'] ?? null;
        $status = $data['status'] ?? null;
        $assignedUserId = $data['assigned_user_id'] ?? null;

        // Создаём базовый запрос
        $query = Order::query();

        // Employee видит только свои заказы
        if ($user->role === 'employee') {
            $query->where('assigned_user_id', $user->id);
        }

        // Поиск и фильтрация
        $query
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery
                        ->where('title', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($clientQuery) use ($search) {
                            $clientQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when(
                $user->role !== 'employee' && $assignedUserId !== null && $assignedUserId !== '',
                function ($query) use ($assignedUserId) {
                    $query->where('assigned_user_id', $assignedUserId);
                }
            );

        // Получаем заказы
        $orders = $query
            ->with(['client', 'user'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Список сотрудников для фильтра
        $employees = $user->role === 'employee'
            ? collect()
            : User::query()
            ->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('orders.index', compact('orders', 'employees'));
    }

    public function create()
    {

        $clients = Client::all();
        $employees = User::where('role', 'employee')->get();
        return view('orders.create', compact('clients', 'employees'));
    }

    public function store(OrderStoreRequest $request)
    {
        $data = $request->validated();

        Order::create([
            'client_id' => $data['client_id'],
            'assigned_user_id' => $data['assigned_user_id'],
            'title' => $data['title'],
        ]);

        return redirect()->route('orders.index')->with('success', 'Заказ успешно создан!');
    }

    public function edit(Order $order)
    {
        $employees = User::where('role', 'employee')->get();
        $clients = Client::all();
        return view('orders.edit', compact('order', 'clients', 'employees'));
    }

    public function update(OrderUpdateRequest $request, Order $order)
    {
        $order->update($request->validated());
        return redirect()->route('orders.index')->with('success', 'Заказ успешно редактирован!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Заказ удалён');
    }

    public function updateOrderStatus(OrderUpdateStatusRequest $request, Order $order)
    {

        $user = Auth::user();
        abort_if(
            $user->role === 'employee' && $order->assigned_user_id !== $user->id,
            403,
            'Вы можете менять статус только своих заказов.'
        );

        $data = $request->validated();
        $order->update([
            'status' => $data['status']
        ]);
        return redirect()->route('orders.index')->with('success', 'Статус заказа изменен!');
    }
}




// protected function checkAccess(Order $order)
    // {
    //     /** @var User|null $user */
    //     $user = Auth::user();

    //     if ($user->role === 'employee' && $order->assigned_user_id !== $user->id) {
    //         abort(403, 'Доступ запрещен');
    //     }
    // }
