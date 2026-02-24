<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduSetu') - Nepal Education Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: '#2563eb', 'brand-dark': '#1d4ed8' } } }
        }
    </script>
    <style>
        .auth-bg { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #0ea5e9 100%); }
        .float-animation { animation: float 6s ease-in-out infinite; }
        .float-delay { animation: float 6s ease-in-out 2s infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
        input:focus, select:focus { box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
    </style>
</head>
<body class="min-h-screen bg-gray-50 flex">

    <!-- LEFT: Branding Panel (hidden on mobile) -->
    <div class="hidden lg:flex lg:w-1/2 auth-bg relative overflow-hidden flex-col justify-between p-12">
        <div class="absolute top-0 right-0 w-80 h-80 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full translate-y-1/4 -translate-x-1/4"></div>
        <div class="absolute top-1/2 right-1/4 w-40 h-40 bg-white/5 rounded-full"></div>

        <div class="relative z-10">
            <a href="/" class="flex items-center gap-3 mb-2">
                <img src="/logo.png" alt="EduSetu" class="h-16 w-auto brightness-200">
            </a>
            <p class="text-blue-200 text-sm tracking-wide">Bridging Education Across Nepal</p>
        </div>

        <div class="relative z-10 max-w-md">
            <h1 class="text-4xl font-extrabold text-white leading-tight mb-6">
                Your Gateway to<br>
                <span class="text-blue-200">Quality Education</span><br>
                in Nepal
            </h1>
            <p class="text-blue-100 text-lg leading-relaxed mb-8">
                Connect with 500+ verified colleges, explore thousands of programs, and build your future with EduSetu.
            </p>

            <div class="grid grid-cols-3 gap-6">
                <div class="float-animation">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center border border-white/10">
                        <div class="text-2xl font-black text-white">500+</div>
                        <div class="text-xs text-blue-200 mt-1">Colleges</div>
                    </div>
                </div>
                <div class="float-delay">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center border border-white/10">
                        <div class="text-2xl font-black text-white">5,000+</div>
                        <div class="text-xs text-blue-200 mt-1">Programs</div>
                    </div>
                </div>
                <div class="float-animation">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center border border-white/10">
                        <div class="text-2xl font-black text-white">75+</div>
                        <div class="text-xs text-blue-200 mt-1">Districts</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-blue-300 text-sm">
            &copy; 2026 EduSetu. All rights reserved.
        </div>
    </div>

    <!-- RIGHT: Form Panel -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-md">
            <div class="lg:hidden text-center mb-8">
                <a href="/" class="inline-flex items-center gap-2">
                    <img src="/logo.png" alt="EduSetu" class="h-14 w-auto">
                </a>
            </div>

            <a href="/" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-blue-600 transition mb-6 group">
                <i class="bi bi-arrow-left group-hover:-translate-x-1 transition-transform"></i> Back to Home
            </a>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-6">
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 bg-red-100 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                            <i class="bi bi-exclamation-triangle-fill text-red-500 text-xs"></i>
                        </div>
                        <ul class="text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 mb-6">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-check-circle-fill text-green-500"></i>
                        <span class="text-sm text-green-700">{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

</body>
</html>