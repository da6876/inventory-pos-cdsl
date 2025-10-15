<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Forgot Password - Product Demo</title>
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
    <h1 class="text-sm font-semibold mb-4 text-gray-800 text-center">Reset Your Password</h1>

    <form method="POST" action="#">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" required
                   class="w-full text-xs border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500" />
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2 rounded transition">
            Send Password Reset Link
        </button>
    </form>

    <div class="mt-4 text-center text-xs text-gray-600">
        <a href="{{ url('login') }}" class="text-blue-600 hover:underline">Back to Login</a>
    </div>
</div>

</body>
</html>
