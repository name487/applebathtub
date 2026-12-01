@include('includes.header', ['pageTitle' => 'Choose a new password | Apple Bath Tub', 'pageDescription' => 'Choose a new password.', 'pageStyles' => ['shop', 'account']])
<section class="block">
    <div class="wrap">
        <div class="auth-box">
            <h1>Choose a new password</h1>
            @include('includes.flash')
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"></div>
                <div class="field"><label for="password">New password</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
                <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
                <button class="gold" type="submit">Save new password</button>
            </form>
        </div>
    </div>
</section>
@include('includes.footer')
</body>
</html>
