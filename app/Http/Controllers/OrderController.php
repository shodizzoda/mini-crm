<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderStoreRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    public function index()
    {
       /** @var User|null $user */

        $user = Auth::user();
        $query = Order::query();

        if ($user->role === 'employee') {
            $query->where('assigned_user_id', $user->id);
        }

        $orders = $query->with(['client', 'user'])->latest()->paginate(10);

        return view('orders.index', compact('orders'));

    }

    public function create()
    {

        $clients = Client::all();
        $employees = User::where('role', 'employee')->get();
        return view('orders.create', compact('clients', 'employees'));
    }

    public function store(OrderStoreRequest $request, Order $order)
    {
        $data = $request->validated();

        Order::create([
            'client_id' => $data['client_id'],
            'assigned_user_id' => $data['assigned_user_id'],
            'title' => $data['title'],
        ]);

        return redirect()->route('orders.index')->with('success', 'Заказ успешно создан!');
    }

    protected function checkAccess(Order $order)
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user->role === 'employee' && $order->assigned_user_id !== $user->id) {
            abort(403, 'Доступ запрещен');
        }
    }
}
