<x-layouts.app title="Register">
    <div class="page-heading"><div><h1>Register</h1><p class="muted">Create a staff account for the training institute.</p></div></div>
    <div class="card">
        <x-alert type="error" />
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <x-form-input id="name" label="Name" name="name" :value="old('name')" maxlength="255" required autocomplete="name" />
            <x-form-input id="email" label="Email" name="email" type="email" :value="old('email')" maxlength="255" required autocomplete="email" />
            <x-form-input id="password" label="Password" name="password" type="password" required autocomplete="new-password" />
            <x-form-input id="password_confirmation" label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />
            <button type="submit">Create account</button>
        </form>
    </div>
</x-layouts.app>
