<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience - Harshita Rajput</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes fadeInUp {
            0% {opacity:0; transform: translateY(20px);}
            100% {opacity:1; transform: translateY(0);}
        }
        .fade-up { animation: fadeInUp 0.8s ease forwards; opacity: 0; }
    </style>
</head>

<body class="bg-gray-100">

<div class="max-w-4xl mx-auto px-6 py-10">

    <h1 class="text-4xl font-bold mb-8 text-center fade-up">My Experience</h1>

    <!-- Timeline -->
    <div class="space-y-10">

        <!-- Full-Time Internship -->
        <div class="bg-white p-6 rounded-xl shadow fade-up border-l-4 border-purple-500">
            <div class="flex items-center space-x-4">
                <img src="{{url('public/Your-paragraph-text-4.png')}}" class="w-16 h-16 object-contain" alt="Company Logo">

                <div>
                    <h2 class="text-xl font-semibold">Software Developer Intern (Full-time)</h2>
                    <p class="text-gray-600">15 April 2025 – 15 September 2025</p>

                    <a href="https://esuvidha.co.in/" target="_blank" class="text-purple-600 text-sm underline">
                        E-Suvidha Technologies
                    </a>
                </div>
            </div>

            <p class="mt-4 text-gray-700 text-sm leading-relaxed">
                Completed a full-time internship focusing on real-world development including CRM modules, 
                dashboards, API integrations, UI design, and backend development using Laravel, Tailwind CSS, 
                and MySQL.
            </p>
        </div>


        <!-- Full-Time Job -->
        <div class="bg-white p-6 rounded-xl shadow fade-up border-l-4 border-pink-500">
            <div class="flex items-center space-x-4">
                <img src="{{url('public/Your-paragraph-text-4.png')}}" class="w-16 bg-dark h-16 object-contain" alt="Company Logo">

                <div>
                    <h2 class="text-xl font-semibold">Software Developer (Full-time)</h2>
                    <p class="text-gray-600">15 September 2025 – Present</p>

                    <a href="https://esuvidha.co.in/" target="_blank" class="text-purple-600 text-sm underline">
                        E-Suvidha Technologies
                    </a>
                </div>
            </div>

            <p class="mt-4 text-gray-700 text-sm leading-relaxed">
                Currently working full-time as a software developer, building scalable web applications, 
                CRM systems, enterprise solutions, billing automation, admin dashboards, and API-driven 
                services using Laravel, PHP, Tailwind, and MySQL.
            </p>
        </div>

    </div>

</div>

</body>
</html>
