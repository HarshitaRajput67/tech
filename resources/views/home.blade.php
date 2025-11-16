<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Harshita Rajput — Software Developer</title>
    <meta name="description" content="Colorful redesigned portfolio for Harshita Rajput, Software Developer">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-purple-50 to-blue-50 text-gray-800 antialiased">

<header class="backdrop-blur bg-white/70 shadow-lg sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
    <a href="#" class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-full bg-gradient-to-r from-pink-500 to-purple-600 flex items-center justify-center text-white text-lg font-bold shadow-md">HR</div>
      <div>
        <h1 class="text-xl font-bold">Harshita Rajput</h1>
        <p class="text-xs text-gray-600">Software Developer</p>
      </div>
    </a>

    <nav class="hidden md:flex gap-6 items-center text-sm font-medium">
<a href="{{ url('pricing') }}" class="hover:text-purple-600 transition">For You</a>

    <a href="{{url('experience')}}" class="hover:text-purple-600 transition">experience</a>
      <a href="#contact" class="hover:text-purple-600 transition">Contact</a>
<a href="{{ url('/projects') }}" 
   class="px-4 py-1.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg shadow hover:opacity-90 text-sm">
   Projects
</a>
    </nav>

    <div class="md:hidden">
      <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </div>

  
</header>

<main class="max-w-6xl mx-auto px-6 py-12">
  <section class="grid md:grid-cols-2 gap-10 items-center">
    <div>
      <p class="text-sm text-purple-600 font-semibold tracking-wide">✨ Hello, I'm</p>
      <h2 class="text-5xl font-extrabold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Harshita Rajput</h2>
      <p class="mt-4 text-gray-700 leading-relaxed">A passionate software developer crafting scalable backend systems, elegant frontends, and seamless integrations. I love building meaningful digital products with clean code.</p>

      <div class="mt-6 flex gap-4">
        <a href="#projects" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-500 text-white rounded-xl shadow hover:opacity-90">View Projects</a>
        <a href="#contact" class="inline-flex items-center px-6 py-3 border border-purple-300 rounded-xl hover:bg-purple-50">Contact Me</a>
      </div>
    </div>

    <div class="order-first md:order-last">
      <div class="w-full bg-gradient-to-br from-purple-100 to-pink-100 rounded-3xl p-8 shadow-xl">
        <img src="{{url('public/unnamed.jpg')}}" class="w-full rounded-2xl shadow-lg object-cover h-72">
      </div>
    </div>
  </section>

  <section id="about" class="mt-20 bg-white/80 backdrop-blur p-8 rounded-3xl shadow-lg">
    <h3 class="text-3xl font-bold text-purple-700">About Me</h3>
    <p class="mt-4 text-gray-700 leading-relaxed">I’m Harshita, a developer with a strong focus on Laravel, PHP, and modern frontend technologies. I love integrating APIs, building dashboards, and ensuring pixel-perfect UI experiences. Outside coding, I explore new tech trends and enjoy creative thinking.</p>
  </section>

  <section id="skills" class="mt-16 grid md:grid-cols-3 gap-8">
    <div class="p-8 bg-white/80 backdrop-blur rounded-3xl shadow-lg border border-purple-100">
      <h4 class="text-xl font-semibold text-purple-700">Core Skills</h4>
      <ul class="mt-4 space-y-2 text-gray-700">
        <li>Laravel · PHP</li>
        <li>HTML · CSS · JavaScript</li>
        <li>Bootstrap</li>
        <li>MySQL</li>
      </ul>
    </div>
    <div class="p-8 bg-white/80 backdrop-blur rounded-3xl shadow-lg border border-pink-100">
      <h4 class="text-xl font-semibold text-pink-700">Integrations</h4>
      <ul class="mt-4 space-y-2 text-gray-700">
        <li>Zoho API Integration</li>
        <li>Payment Gateway Integration</li>
        <li>MS Integration</li>
      </ul>
    </div>
    <div class="p-8 bg-white/80 backdrop-blur rounded-3xl shadow-lg border border-blue-100">
      <h4 class="text-xl font-semibold text-blue-700">Tools & Practices</h4>
      <ul class="mt-4 space-y-2 text-gray-700">
        <li>Git · Version Control</li>
        <li>Responsive UI Development</li>
        <li>Debugging · Deployment Basics</li>
      </ul>
    </div>
  </section>

  <section id="projects" class="mt-12">
    <h3 class="text-2xl font-bold">Projects</h3>
    <p class="text-gray-600 mt-2">Here are some of the major projects I have built:</p>

    <div class="grid md:grid-cols-2 gap-6 mt-6">

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Travellopceia</h4>
        <p class="text-gray-600 text-sm mt-2">A complete travel booking website with tour packages, booking flow, and responsive UI.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Utopia Food Order App</h4>
        <p class="text-gray-600 text-sm mt-2">Food ordering app connected with admin panel, SMS alerts, and payment gateway integration.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">E-Suvidh Realty</h4>
        <p class="text-gray-600 text-sm mt-2">A complete real estate website with properties listing, inquiry system, and admin management.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Suvidha CRM</h4>
        <p class="text-gray-600 text-sm mt-2">Customized CRM for customer and lead management workflow.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Fastzeal (Zoho Integration)</h4>
        <p class="text-gray-600 text-sm mt-2">Integrated Zoho CRM modules for automated workflows and business operations.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">E-Suvidha Billing System</h4>
        <p class="text-gray-600 text-sm mt-2">Billing app to track orders, products, generate invoices, edit bills, and view analytics.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Computer IT Web App</h4>
        <p class="text-gray-600 text-sm mt-2">A responsive e‑commerce web app for products with mobile friendly UI.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Tender Management Website</h4>
        <p class="text-gray-600 text-sm mt-2">Handles tender documents, records, submissions, and admin operations.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h4 class="font-semibold text-lg">Job Platform</h4>
        <p class="text-gray-600 text-sm mt-2">Job portal where companies upload vacancies and candidates apply online.</p>
      </div>

    </div>
  </section>
@if(session('success'))
    <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-xl border border-green-300">
        ✅ {{ session('success') }}
    </div>
@endif

  <section id="contact" class="mt-20 bg-white/80 backdrop-blur p-8 rounded-3xl shadow-lg">
    <h3 class="text-3xl font-bold text-purple-700">Contact</h3>
    <p class="mt-2 text-gray-700">Let's work together! Send me a message below.</p>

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
  </section>
</main>

<footer class="mt-20 py-6 bg-white/70 backdrop-blur border-t">
  <div class="max-w-6xl mx-auto px-6 text-sm text-gray-600 flex items-center justify-between">
    <div>© {{ date('Y') }} Harshita Rajput. All rights reserved.</div>
  </div>
</footer>

<script>
// Smooth scroll for all anchor links
 document.querySelectorAll('a[href^="#"]').forEach(anchor => {
   anchor.addEventListener('click', function (e) {
     const targetId = this.getAttribute('href');
     if (targetId.length > 1) {
       e.preventDefault();
       const target = document.querySelector(targetId);
       if (target) {
         target.scrollIntoView({ behavior: 'smooth' });
       }
     }
   });
 });
</script>

</body>
</html>
