<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('admin.customers.index', [
            'customers' => User::query()
                ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")))
                ->withCount('orders')
                ->latest()
                ->paginate(25)
                ->withQueryString(),
        ]);
    }

    public function show(User $customer): View
    {
        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $customer->orders()->withCount('items')->get(),
        ]);
    }

    /**
     * Give or remove admin panel access.
     */
    public function update(Request $request, User $customer): RedirectResponse
    {
        $validated = $request->validate(['is_admin' => ['required', 'boolean']]);

        if ($customer->is($request->user())) {
            return back()->with('error', 'You cannot change your own access.');
        }

        $customer->forceFill(['is_admin' => (bool) $validated['is_admin']])->save();

        return back()->with('status', $customer->is_admin ? 'Admin access granted.' : 'Admin access removed.');
    }
}
