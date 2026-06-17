<x-guest-layout>

<style>
body{
    background: linear-gradient(135deg,#f5f5f5,#e9f7f7);
}

/* Card */
.login-card{
    max-width:420px;
    margin:40px auto;
    background:#fff;
    border-radius:16px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid #eee;
}

/* Hide default Laravel logo (IMPORTANT) */
svg.w-20.h-20.fill-current{
    display:none !important;
}

/* Logo */
.logo{
    text-align:center;
    font-size:26px;
    font-weight:800;
    margin-bottom:8px;
    color:#1c1c1c;
}

.logo span{
    color:#19a0a0;
}

.subtitle{
    text-align:center;
    font-size:13px;
    color:#777;
    margin-bottom:20px;
}

/* Inputs */
input[type="email"],
input[type="password"]{
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
    transition:0.2s;
    margin-top:5px;
}

input:focus{
    border-color:#19a0a0;
    box-shadow:0 0 0 3px rgba(25,160,160,0.1);
}

/* Labels */
label{
    font-size:13px;
    font-weight:600;
    color:#333;
}

/* Checkbox FIX */
.remember{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:12px;
    color:#666;
}

/* small checkbox */
.remember input[type="checkbox"]{
    width:14px;
    height:14px;
    accent-color:#19a0a0;
}

/* Button */
.btn-login{
    width:100%;
    background:#19a0a0;
    color:#fff;
    padding:10px;
    border:none;
    border-radius:8px;
    font-weight:700;
    cursor:pointer;
    margin-top:15px;
    transition:0.2s;
}

.btn-login:hover{
    background:#148c8c;
}

/* Links */
.forgot{
    font-size:12px;
    color:#19a0a0;
    text-decoration:none;
}
</style>

{{-- <div class="login-card"> --}}

    <!-- Custom Logo -->
    <div class="logo">Jio<span>Mart</span></div>
    <div class="subtitle">Login to start shopping</div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" required>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember (SMALL CHECKBOX FIXED) -->
        <div class="mb-3 remember">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">Remember me</label>
        </div>

        <!-- Button -->
        <button type="submit" class="btn-login">
            Login
        </button>

        {{-- <div style="text-align:center;margin-top:12px;">
            @if (Route::has('password.request'))
                <a class="forgot" href="{{ route('password.request') }}">
                    Forgot Password?
                </a>
            @endif
        </div> --}}

    </form>

{{-- </div> --}}

</x-guest-layout>