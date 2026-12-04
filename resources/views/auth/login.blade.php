<x-layouts.app title="Login">
    <div class="page-heading"><div><h1>Login</h1><p class="muted">Sign in to manage training institute records.</p></div></div>
    <div class="card">
        <x-alert type="error" />
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <x-form-input id="email" label="Email" name="email" type="email" :value="old('email')" required autocomplete="email" />
            <x-form-input id="password" label="Password" name="password" type="password" required autocomplete="current-password" />
            <div class="field check-row"><input id="remember" name="remember" type="checkbox" value="1"><label for="remember">Remember me</label></div>
            <button type="submit">Login</button>
        </form>
    </div>
</x-layouts.app>
