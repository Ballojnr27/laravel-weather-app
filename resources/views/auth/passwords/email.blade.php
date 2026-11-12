<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Weather App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-blue-400 to-indigo-600 min-h-screen flex items-center justify-center p-4 text-gray-900">

    <div class="w-full max-w-md bg-white/80 backdrop-blur-md p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Forgot Your Password?</h2>
        <p class="text-center text-sm text-gray-600 mb-6">
            Enter your registered email address and we will send you a password recovery link.
        </p>

        @if (session('status'))
            <div class="mb-4 px-4 py-3 rounded-md bg-green-100 border border-green-300 text-green-800 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-6">
                <label for="email" class="block mb-1 font-medium">Email Address</label>
                <input id="email" type="email"
                    class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                    name="email" value="{{ old('email') }}" required autofocus>

                @error('email')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition">
                {{ __('Send Password Recovery Link') }}
            </button>

            <div class="text-center mt-4 text-sm">
                Remembered it?
                <a href="{{ route('login') }}" class="text-blue-700 hover:underline">Back to Login</a>
            </div>
        </form>
    </div>

</body>
</html>
