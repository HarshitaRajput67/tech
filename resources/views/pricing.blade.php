<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing - Harshita Rajput</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes fadeInUp {
            0% {opacity:0; transform: translateY(20px);}
            100% {opacity:1; transform: translateY(0);}
        }
        .fade-up { animation: fadeInUp 0.8s ease forwards; opacity: 0; }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-100 to-gray-200">

<div class="max-w-5xl mx-auto px-6 py-14">

    <!-- Title -->
    <h1 class="text-5xl font-extrabold text-center mb-14 bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent fade-up">
        Project Pricing
    </h1>

    <!-- Pricing Cards -->
    <div class="grid md:grid-cols-3 gap-10">

        <!-- Project Module Price -->
        <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition fade-up">
            <div class="text-purple-600 text-4xl mb-4">
                ⚡
            </div>
            <h2 class="text-2xl font-semibold mb-2">Small Modules</h2>
            <p class="text-gray-600 text-sm mb-4">Simple websites or small tasks.</p>
            <p class="text-4xl font-bold mb-6 text-purple-600">₹500+</p>

            <ul class="text-gray-600 text-sm space-y-2 mb-6">
                <li>✔ Small UI Fixes</li>
                <li>✔ Minor API Tasks</li>
                <li>✔ Frontend/Backend Tweaks</li>
            </ul>

            <a class="block text-center bg-purple-600 text-white py-2 rounded-xl hover:bg-purple-700 transition">
                Start Now
            </a>
        </div>

        <!-- Website Pricing -->
        <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition fade-up">
            <div class="text-pink-500 text-4xl mb-4">
                💻
            </div>
            <h2 class="text-2xl font-semibold mb-2">Website Development</h2>
            <p class="text-gray-600 text-sm mb-4">Portfolio, business or ecommerce websites.</p>
            <p class="text-4xl font-bold mb-6 text-pink-500">₹10,000+</p>

            <ul class="text-gray-600 text-sm space-y-2 mb-6">
                <li>✔ Responsive UI/UX</li>
                <li>✔ Admin Panel</li>
                <li>✔ Payment Gateway</li>
            </ul>

            <a class="block text-center bg-pink-500 text-white py-2 rounded-xl hover:bg-pink-600 transition">
                Start Now
            </a>
        </div>

        <!-- App Pricing -->
        <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition fade-up">
            <div class="text-indigo-500 text-4xl mb-4">
                📱
            </div>
            <h2 class="text-2xl font-semibold mb-2">Android / iOS Apps</h2>
            <p class="text-gray-600 text-sm mb-4">Fully custom mobile applications.</p>
            <p class="text-4xl font-bold mb-6 text-indigo-500">₹20,000+</p>

            <ul class="text-gray-600 text-sm space-y-2 mb-6">
                <li>✔ API Integration</li>
                <li>✔ Admin Dashboard</li>
                <li>✔ Play Store / App Store Upload</li>
            </ul>

            <a class="block text-center bg-indigo-500 text-white py-2 rounded-xl hover:bg-indigo-600 transition">
                Start Now
            </a>
        </div>

    </div>
@if(session('success'))
    <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-xl border border-green-300">
        ✅ {{ session('success') }}
    </div>
@endif

    <!-- Contact Form -->
    <div class="bg-white mt-16 p-10 rounded-2xl shadow-xl max-w-3xl mx-auto fade-up">
        <h2 class="text-3xl font-bold mb-6 text-center bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">
            Contact for Custom Quote
        </h2>

       <form action="{{ route('send.quote') }}" method="POST" class="space-y-5">
    @csrf

    <input type="text" name="name" placeholder="Your Name"
        class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500" required>

    <input type="email" name="email" placeholder="Your Email"
        class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500" required>

    <input type="text" name="type" placeholder="Project Type (Website / App / CRM...)"
        class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500" required>

    <textarea name="details" placeholder="Project Details" rows="4"
        class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500" required></textarea>

    <button class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-6 py-3 rounded-xl w-full text-lg font-semibold hover:opacity-90 transition">
        Submit Request
    </button>
</form>

    </div>

</div>

</body>
</html>
