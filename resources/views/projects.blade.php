<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - Harshita Rajput</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Fade-in animation */
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .fade-up {
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }

        /* Floating hover animation */
        .float-card:hover {
            transform: translateY(-8px) scale(1.02);
            transition: 0.3s ease;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        /* Glow animation */
        .glow-btn:hover {
            box-shadow: 0 0 12px rgba(236,72,153,0.8);
            transition: 0.3s ease;
        }

        /* Image swap on hover */
        .image-box:hover .image-1 {
            opacity: 0;
        }
        .image-box:hover .image-2 {
            opacity: 1;
        }

        .image-box img {
            transition: 0.4s ease;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto px-6 py-10">

    <h1 class="text-4xl font-bold mb-8 text-center fade-up">My Projects</h1>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        <!-- Travellopedia -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">
            
            <!-- Two Image Hover Swap -->
            <div class="relative w-full h-40 mb-3 rounded-lg overflow-hidden image-box">
                <img src="{{url('public/Screenshot 2025-11-16 185730.png')}}" class="absolute inset-0 w-full h-full object-cover image-1">
                <img src="{{url('public/Screenshot 2025-11-16 190052.png')}}" class="absolute inset-0 w-full h-full object-cover opacity-0 image-2">
            </div>

            <h2 class="text-xl font-semibold">Travellopedia</h2>
            <p class="mt-2 text-gray-600 text-sm">
                A complete travel booking website with packages, user dashboard, and admin system.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · PHP · MySQL · Booking</p>
            <a href="https://www.travelocopeia.in/" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
                View Project
            </a>
        </div>


        <!-- Utopia Food Ordering App -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

            <div class="relative w-full h-40 mb-3 rounded-lg overflow-hidden image-box">
                <img src="{{url('public/Screenshot 2025-11-16 192825.png')}}" class="absolute inset-0 w-full h-full object-cover image-1">
                <img src="{{url('public/Screenshot 2025-11-16 193008.png')}}" class="absolute inset-0 w-full h-full object-cover opacity-0 image-2">
            </div>

            <h2 class="text-xl font-semibold">Utopia – Food Ordering App</h2>
            <p class="mt-2 text-gray-600 text-sm">
                Food ordering app with admin panel, SMS alerts, and payment gateway integration.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · SMS API · Payment Gateway</p>
            <a href="https://theutopiaresort.com/order-food/" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
                View Project
            </a>
        </div>


        <!-- E-Suvidha Realty -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

            <div class="relative w-full h-40 mb-3 rounded-lg overflow-hidden image-box">
                <img src="{{url('public/Screenshot 2025-11-16 193056.png')}}" class="absolute inset-0 w-full h-full object-cover image-1">
                <img src="{{url('public/Screenshot 2025-11-16 193140.png')}}" class="absolute inset-0 w-full h-full object-cover opacity-0 image-2">
            </div>

            <h2 class="text-xl font-semibold">E-Suvidha Realty</h2>
            <p class="mt-2 text-gray-600 text-sm">
                Real estate website with CRM features and property management system.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · Real Estate · CRM</p>
            <a href="https://esuvidharealty.com/" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
                View Project
            </a>
        </div>


        <!-- Suvidha CRM -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

            <div class="relative w-full h-40 mb-3 rounded-lg overflow-hidden image-box">
                <img src="{{url('public/Screenshot 2025-11-16 193414.png')}}" class="absolute inset-0 w-full h-full object-cover image-1">
            </div>

            <h2 class="text-xl font-semibold">Suvidha CRM</h2>
            <p class="mt-2 text-gray-600 text-sm">
                CRM for communication, workflow automation, and lead tracking.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · CRM · APIs</p>
            <a href="http://esuvidhatech.in/trackcrm/" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
                View Project
            </a>
        </div>


        <!-- E-Suvidha Billing System -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

            <div class="relative w-full h-40 mb-3 rounded-lg overflow-hidden image-box">
                <img src="{{url('public/Screenshot 2025-11-16 194605.png')}}" class="absolute inset-0 w-full h-full object-cover image-1">
                <img src="{{url('public/Screenshot 2025-11-16 194544.png')}}" class="absolute inset-0 w-full h-full object-cover opacity-0 image-2">
            </div>

            <h2 class="text-xl font-semibold">E-Suvidha Billing System</h2>
            <p class="mt-2 text-gray-600 text-sm">
                Billing system for product tracking, invoice generation and analytics.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · Billing · Analytics</p>
            <a href="http://esuvidhatech.in/esuvidha-billing/login" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
                View Project
            </a>
        </div>


        <!-- Tender Management Portal -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

            <h2 class="text-xl font-semibold">Tender Management Portal</h2>
            <p class="mt-2 text-gray-600 text-sm">
                Manage tender records, documents, tracking and approval workflow.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · Document System</p>
            <a href="#" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
               Not Live Yet
            </a>
        </div>


        <!-- Job Platform -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

          
            <h2 class="text-xl font-semibold">Job Platform</h2>
            <p class="mt-2 text-gray-600 text-sm">
                Job portal for posting jobs and candidate applications.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · Job Portal</p>
            <a href="#" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
               Not Live Yet
            </a>
        </div>


        <!-- Fastzeal – Zoho Integration -->
        <div class="bg-white p-5 shadow rounded-xl fade-up float-card">

           

            <h2 class="text-xl font-semibold">Fastzeal – Zoho Integration</h2>
            <p class="mt-2 text-gray-600 text-sm">
                Zoho CRM sync for Leads, Contacts, and Billing with API automation.
            </p>
            <p class="text-xs text-indigo-600 mt-3">Laravel · Zoho API</p>
            <a href="#" target="_blank"
               class="inline-block mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm glow-btn">
               Not Live Yet
            </a>
        </div>

    </div>

</div>

</body>
</html>
