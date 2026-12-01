@include('includes.header', ['pageTitle' => 'Create an account | Apple Bath Tub', 'pageDescription' => 'Create your Apple Bath Tub account.', 'pageStyles' => ['shop', 'account']])
<section class="block">
    <div class="wrap">
        <div class="auth-box">
            <h1>Create an account</h1>
            <p class="sub">You need an account to place and track orders.</p>
            @include('includes.flash')
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="field"><label for="name">Full name</label><input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="80" autocomplete="name"></div>
                <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="100" autocomplete="email"></div>
                <div class="field"><label for="phone">Mobile number <span>(optional)</span></label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"></div>
                <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
                <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
                <button class="gold" type="submit">Create account</button>
            </form>
            <div class="auth-links"><span>Already registered?</span><a href="{{ route('login') }}">Log in</a></div>
        </div>
    </div>
</section>
@include('includes.footer')
</body>
</html>
