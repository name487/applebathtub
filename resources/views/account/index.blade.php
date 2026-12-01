@include('includes.header', ['pageTitle' => 'My account | Apple Bath Tub', 'pageDescription' => 'Your orders and account details.', 'pageStyles' => ['shop', 'account']])
<div class="banner">
    <div class="wrap">
        <h1>My Account</h1>
        <div class="crumbs"><a href="index.php">Home</a> / My Account</div>
    </div>
</div>
<section class="block">
    <div class="wrap">
        @include('includes.flash')
        <div class="account-grid">
            <div class="panel-box">
                <h2>My orders</h2>
                @if ($orders->isEmpty())
                    <p>You have not placed any orders yet. <a href="products.php">Browse products</a></p>
                @else
                    <table class="orders-table">
                        <thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Payment</th><th>Total</th></tr></thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td><a href="{{ route('account.orders.show', $order) }}"><b>{{ $order->number }}</b></a><br><small>{{ $order->items_count }} item(s)</small></td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td><span class="badge {{ $order->status->value }}">{{ $order->status->label() }}</span></td>
                                    <td><span class="badge {{ $order->payment_status->value }}">{{ $order->payment_status->label() }}</span></td>
                                    <td>₹{{ number_format($order->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $orders->links() }}
                @endif
            </div>
            <div>
                <div class="panel-box">
                    <h2>My details</h2>
                    <form method="POST" action="{{ route('account.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="80"></div>
                        <div class="field"><label>Email</label><input value="{{ $user->email }}" disabled></div>
                        <div class="field"><label for="phone">Mobile number</label><input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}"></div>
                        <details class="request">
                            <summary>Change password</summary>
                            <div class="field"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password"></div>
                            <div class="field"><label for="password">New password</label><input id="password" name="password" type="password" autocomplete="new-password"></div>
                            <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"></div>
                        </details>
                        <button class="gold wide" type="submit">Save</button>
                    </form>
                </div>
                <div class="panel-box">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn ghost" type="submit">Log out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@include('includes.footer')
</body>
</html>
