<!DOCTYPE html>
<html>
<head>
    <title>Register | FreshTrack</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-bg">
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Create Account</h2>
            <p>Start tracking your food smarter</p>

            @if(session('success'))
                <p style="color:green;">{{ session('success') }}</p>
            @endif

            @if($errors->any())
                <p style="color:red;">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <input type="hidden" name="action" id="action">

                <div class="form-group">
                    <input type="text"
                        name="name"
                        placeholder="Full name"
                        required
                        value="{{ old('name', session('register_data.name')) }}">
                </div>

                <div class="form-group">
                    <input type="email"
                        name="email"
                        placeholder="Email address"
                        required
                        value="{{ old('email', session('register_data.email')) }}">
                </div>

                <div class="form-group">
                    <input type="password"
                        name="password"
                        placeholder="Password">
                </div>

                <div class="form-group">
                    <input type="password"
                        name="password_confirmation"
                        placeholder="Confirm password">
                </div>

                <div class="form-group">
                    <input type="text"
                        name="otp"
                        placeholder="Enter OTP"
                        maxlength="6">
                </div>

                <button type="button"
                    class="auth-btn"
                    style="background:#90AB8B;"
                    onclick="sendOtp()">
                    Send OTP
                </button>

                <button type="submit"
                        class="auth-btn"
                        onclick="document.getElementById('action').value='verify'">
                    Create Account
                </button>
            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </div>
</div>


<script>
function sendOtp() {
    const form = document.querySelector('form');
    const formData = new FormData(form);

    fetch("{{ route('send.otp') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            alert(data.success);
        }
    })
    .catch(() => {
        alert('Failed to send OTP');
    });
}
</script>


</body>
</html>
