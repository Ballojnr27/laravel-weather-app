<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gradient-to-b from-blue-500 to-indigo-700 min-h-screen flex items-center justify-center p-4 text-white font-sans">
    <div class="text-center bg-white/20 backdrop-blur-md px-12 py-8 rounded-2xl shadow-lg">
        <h1 class="text-4xl font-semibold mb-8">Weather App</h1>
        <a href="{{ route('login') }}"
            class="inline-block bg-blue-700 hover:bg-blue-800 font-medium px-8 py-3 rounded-lg m-2 transition">
            Login
        </a>
        <a href="{{ route('register') }}"
            class="inline-block bg-white/20 hover:bg-white/30 font-medium px-8 py-3 rounded-lg m-2 transition">
            Register
        </a>
    </div>
</body>

</html>
