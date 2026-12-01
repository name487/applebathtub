@include('includes.header', ['pageTitle' => 'Log in | Apple Bath Tub', 'pageDescription' => 'Log in to your Apple Bath Tub account.', 'pageStyles' => ['shop', 'account']])
<section class="block">
    <div class="wrap">
        <div class="auth-box">
            <h1>Log in</h1>
            <p class="sub">Track orders, pay and request refunds from your account.</p>
            @include('includes.flash')
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
                <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
                <label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
                <button class="gold" type="submit">Log in</button>
            </form>
            <div class="auth-links"><a href="{{ route('password.request') }}">Forgot your password?</a><a href="{{ route('register') }}">Create an account</a></div>
        </div>
    </div>
</section>
@include('includes.footer')
</body>
</html>
