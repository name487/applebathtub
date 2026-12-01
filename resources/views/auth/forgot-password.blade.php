@include('includes.header', ['pageTitle' => 'Reset your password | Apple Bath Tub', 'pageDescription' => 'Reset your Apple Bath Tub account password.', 'pageStyles' => ['shop', 'account']])
<section class="block">
    <div class="wrap">
        <div class="auth-box">
            <h1>Forgot your password?</h1>
            <p class="sub">Enter your email and we will send you a link to choose a new password.</p>
            @include('includes.flash')
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
                <button class="gold" type="submit">Email reset link</button>
            </form>
            <div class="auth-links"><a href="{{ route('login') }}">Back to log in</a></div>
        </div>
    </div>
</section>
@include('includes.footer')
</body>
</html>
