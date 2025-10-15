<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Product Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontSize: {
                        'xs': '0.65rem',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-size: 0.75rem; /* base small font */
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-6 rounded-md shadow-md w-full max-w-sm">
    <h1 class="text-sm font-semibold mb-4 text-gray-800 text-center">Login to Your Account</h1>

    <form id="loginForm"  method="POST" action="#">
        @csrf

        <div class="mb-3">
            <label for="email" class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" required autofocus
                   class="w-full text-xs border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500" />
        </div>

        <div class="mb-4">
            <label for="password" class="block text-xs font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required
                   class="w-full text-xs border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500" />
        </div>

        <div class="flex items-center justify-between mb-4 text-xs">
            <label class="flex items-center space-x-2 text-gray-600">
                <input type="checkbox" name="remember" class="form-checkbox h-3 w-3" />
                <span>Remember me</span>
            </label>

            <a href="{{ route('forget.password') }}" class="text-blue-600 hover:underline">Forgot Password?</a>
        </div>
        <div id="errorMessage" class="text-red-700 mt-3" style="display: none;"></div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2 rounded transition">
            Log In
        </button>

    </form>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#loginForm').on('submit', function(event) {
            event.preventDefault();
            $('#errorMessage').html('').hide();
            var email = $('#email').val();
            var password = $('#password').val();
            var remember = $('#remember').prop('checked') ? 1 : 0;
            if (!email || !password) {
                $('#errorMessage').html('Email and password are required.').show();
                return;
            }
            $.ajax({
                url: "{{ route('login-request') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    password: password,
                    remember: remember
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect_url;
                    } else {
                        $('#errorMessage').html(response.message).show();
                    }
                },
                error: function(xhr, status, error) {
                    $('#errorMessage').html('An error occurred. Please try again.').show();
                }
            });
        });
    });
</script>
</body>
</html>
