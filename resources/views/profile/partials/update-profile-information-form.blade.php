<section class="profile-wrapper">

    <style>
        .profile-wrapper {
            max-width: 750px;
            margin: 30px auto;
            font-family: 'Inter', sans-serif;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }

        .profile-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .profile-header p {
            font-size: 13px;
            color: #777;
            margin-top: 4px;
        }

        .form-group {
            margin-top: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #378ADD;
            box-shadow: 0 0 0 3px rgba(55,138,221,0.12);
        }

        .btn-save {
            margin-top: 18px;
            background: linear-gradient(135deg, #378ADD, #1c4fa0);
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(55,138,221,0.3);
        }

        .success-msg {
            margin-top: 10px;
            font-size: 13px;
            color: #16a34a;
        }

        .verify-box {
            margin-top: 12px;
            font-size: 13px;
            color: #555;
        }

        .verify-box button {
            background: none;
            border: none;
            color: #378ADD;
            text-decoration: underline;
            cursor: pointer;
        }
    </style>

    <div class="profile-card">

        {{-- HEADER --}}
        <div class="profile-header">
            <h2>Profile Information</h2>
            <p>Update your account's profile information and email address.</p>
        </div>

        {{-- EMAIL VERIFICATION FORM --}}
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        {{-- PROFILE UPDATE FORM --}}
        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            {{-- NAME --}}
            <div class="form-group">
                <label>Name</label>
                <input type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required>
                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required>
                @error('email')
                    <small style="color:red;">{{ $message }}</small>
                @enderror

                {{-- EMAIL NOT VERIFIED --}}
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="verify-box">
                        Your email is unverified.

                        <button form="send-verification">
                            Resend verification email
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <div class="success-msg">
                                ✔ Verification link sent successfully!
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- SAVE BUTTON --}}
            <button type="submit" class="btn-save">
                Save Changes
            </button>

            {{-- SUCCESS MESSAGE --}}
            @if (session('status') === 'profile-updated')
                <div class="success-msg">
                    ✔ Profile updated successfully
                </div>
            @endif

        </form>

    </div>

</section>