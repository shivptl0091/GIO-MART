
<style>
body{
    background: linear-gradient(135deg,#f5f5f5,#e9f7f7);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
}

/* Card */
.login-card{
    width: 100%;
    max-width: 520px;
    margin: 20px;
    background:#fff;
    border-radius:16px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid #eee;
}

/* Logo */
.logo{
    text-align:center;
    font-size:28px;
    font-weight:800;
    margin-bottom:8px;
    color:#1c1c1c;
}
.logo span{ color:#19a0a0; }

.subtitle{
    text-align:center;
    font-size:13px;
    color:#777;
    margin-bottom:25px;
}

/* Inputs */
input[type="text"],
input[type="email"],
input[type="password"]{
    width:100%;
    padding:12px 14px;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
    transition:0.2s;
    margin-top:6px;
    font-size:14px;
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

/* Button */
.btn-login{
    width:100%;
    background:#19a0a0;
    color:#fff;
    padding:12px;
    border:none;
    border-radius:8px;
    font-weight:700;
    cursor:pointer;
    margin-top:18px;
    font-size:15px;
    transition:0.2s;
}

.btn-login:hover{
    background:#148c8c;
}

/* Link */
.forgot{
    font-size:12px;
    color:#19a0a0;
    text-decoration:none;
}
</style>

<div class="login-card">

    <!-- Logo -->
    <div class="logo">Jio<span>Mart</span></div>
    <div class="subtitle">Create your account</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" required>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Button -->
        <button type="submit" class="btn-login">
            Register
        </button>

        <div style="text-align:center;margin-top:15px;">
            <a class="forgot" href="{{ route('login') }}">
                Already registered? Login
            </a>
        </div>

    </form>

</div>
