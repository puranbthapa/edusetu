<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $consultancy->company_name }} - EduSetu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#059669',
                        'brand-dark': '#047857',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- ========== NAVBAR ========== -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3">
            <a href="/" class="flex items-center gap-2 shrink-0">
                <img src="/logo.png" alt="EduSetu Logo" class="h-12 sm:h-16 w-auto object-contain">
            </a>
            <nav class="hidden lg:flex items-center gap-8">
                <a href="/" class="text-gray-700 hover:text-emerald-600 font-medium transition">Home</a>
                <a href="/#colleges" class="text-gray-700 hover:text-emerald-600 font-medium transition">Colleges</a>
                <a href="/#courses" class="text-gray-700 hover:text-emerald-600 font-medium transition">Courses</a>
                <a href="/register" class="ml-4 px-5 py-2 border-2 border-emerald-600 text-emerald-600 rounded-lg font-semibold hover:bg-emerald-600 hover:text-white transition">Register as a Student</a>
                <a href="/login" class="px-5 py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition">Log In</a>
            </nav>
            <button id="menuBtn" class="lg:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none" aria-label="Open Menu">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>
        <nav id="mobileMenu" class="hidden lg:hidden bg-white border-t px-6 pb-4 pt-2 space-y-3">
            <a href="/" class="block text-gray-700 hover:text-emerald-600 font-medium py-2">Home</a>
            <a href="/#colleges" class="block text-gray-700 hover:text-emerald-600 font-medium py-2">Colleges</a>
            <a href="/#courses" class="block text-gray-700 hover:text-emerald-600 font-medium py-2">Courses</a>
            <a href="/register" class="block text-center px-5 py-2 border-2 border-emerald-600 text-emerald-600 rounded-lg font-semibold hover:bg-emerald-600 hover:text-white transition">Register as a Student</a>
            <a href="/login" class="block text-center px-5 py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition">Log In</a>
        </nav>
    </header>

    <!-- ========== BREADCRUMB ========== -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="/" class="hover:text-emerald-600 transition"><i class="bi bi-house"></i> Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gray-400">Consultancies</span>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gray-900 font-medium">{{ $consultancy->company_name }}</span>
            </nav>
        </div>
    </div>

    <!-- ========== CONSULTANCY HERO ========== -->
    <section class="bg-gradient-to-br from-emerald-600 to-emerald-800 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/4"></div>

        @if($consultancy->thumbnail)
        <div class="absolute inset-0">
            <img src="{{ asset('storage/' . $consultancy->thumbnail) }}" alt="" class="w-full h-full object-cover opacity-20">
        </div>
        @endif

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="flex flex-col md:flex-row items-start gap-8">
                <!-- Logo -->
                <div class="w-28 h-28 md:w-36 md:h-36 bg-white rounded-2xl shadow-xl flex items-center justify-center shrink-0 overflow-hidden">
                    @if($consultancy->logo)
                        <img src="{{ asset('storage/' . $consultancy->logo) }}" alt="{{ $consultancy->company_name }}" class="w-full h-full object-contain p-2">
                    @else
                        <span class="text-5xl font-extrabold text-emerald-300">{{ strtoupper(substr($consultancy->company_name, 0, 2)) }}</span>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="inline-flex items-center gap-1.5 bg-green-500/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-green-200">
                            <span class="w-2 h-2 bg-green-400 rounded-full"></span> Verified Consultancy
                        </span>
                        @if($consultancy->established_year)
                        <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-medium text-emerald-100">
                            <i class="bi bi-calendar3"></i> Est. {{ $consultancy->established_year }}
                        </span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-3 leading-tight">{{ $consultancy->company_name }}</h1>

                    <div class="flex flex-wrap items-center gap-4 text-emerald-100 mb-6">
                        @if($consultancy->city)
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-geo-alt-fill"></i> {{ $consultancy->city }}
                        </span>
                        @endif
                        @if($consultancy->email)
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-envelope-fill"></i> {{ $consultancy->email }}
                        </span>
                        @endif
                        @if($consultancy->phone)
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-telephone-fill"></i> {{ $consultancy->phone }}
                        </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3">
                        @if($consultancy->website)
                        <a href="{{ $consultancy->website }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-emerald-700 rounded-xl font-semibold hover:bg-emerald-50 transition shadow-lg">
                            <i class="bi bi-globe2"></i> Visit Website
                        </a>
                        @endif
                        <a href="/register" class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-500 text-white rounded-xl font-semibold hover:bg-orange-600 transition shadow-lg">
                            <i class="bi bi-person-plus-fill"></i> Register as Student
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== QUICK STATS ========== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
        <div class="bg-white rounded-2xl shadow-lg py-6 px-6 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-2xl font-bold text-emerald-600">{{ $consultancy->city ?? 'Nepal' }}</div>
                <div class="text-gray-500 text-sm mt-1">Location</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-green-600"><i class="bi bi-patch-check-fill"></i></div>
                <div class="text-gray-500 text-sm mt-1">Verified</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-emerald-600">{{ $consultancy->established_year ?? '-' }}</div>
                <div class="text-gray-500 text-sm mt-1">Established</div>
            </div>
            <div>
                @php
                    $countries = $consultancy->destination_countries;
                    $countryCount = is_array($countries) ? count($countries) : 0;
                @endphp
                <div class="text-2xl font-bold text-emerald-600">{{ $countryCount ?: '-' }}</div>
                <div class="text-gray-500 text-sm mt-1">Destinations</div>
            </div>
        </div>
    </div>

    <!-- ========== ABOUT & DETAILS ========== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- About -->
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-info-circle text-emerald-600"></i> About {{ $consultancy->company_name }}
                    </h2>
                    @if($consultancy->description)
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $consultancy->description }}</p>
                    @else
                        <p class="text-gray-400 italic">No description available yet.</p>
                    @endif
                </div>

                <!-- Services Offered -->
                @if($consultancy->services_offered)
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-gear text-emerald-600"></i> Services Offered
                    </h2>
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $consultancy->services_offered }}</p>
                </div>
                @endif

                <!-- Destination Countries -->
                @if(is_array($consultancy->destination_countries) && count($consultancy->destination_countries) > 0)
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-globe-americas text-emerald-600"></i> Destination Countries
                    </h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach($consultancy->destination_countries as $country)
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl font-medium">
                            <i class="bi bi-geo-alt"></i> {{ trim($country) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- YouTube Videos -->
                @if(!empty($consultancy->youtube_videos) && count($consultancy->youtube_videos) > 0)
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="bi bi-youtube text-red-500"></i> Videos
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($consultancy->youtube_videos as $video)
                            @php
                                $videoId = '';
                                if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $video['url'], $m)) {
                                    $videoId = $m[1];
                                }
                            @endphp
                            @if($videoId)
                            <div class="rounded-xl overflow-hidden shadow-sm">
                                <div class="relative" style="padding-bottom:56.25%;">
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" class="absolute inset-0 w-full h-full" frameborder="0" allowfullscreen loading="lazy"></iframe>
                                </div>
                                @if(!empty($video['title']))
                                <div class="p-3 bg-gray-50">
                                    <p class="text-sm font-medium text-gray-700">{{ $video['title'] }}</p>
                                </div>
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Documents -->
                @if(!empty($consultancy->documents) && count($consultancy->documents) > 0)
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-folder text-emerald-600"></i> Documents
                    </h2>
                    <div class="space-y-3">
                        @foreach($consultancy->documents as $doc)
                        <a href="{{ asset('storage/' . $doc['path']) }}" target="_blank"
                           class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition group">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0
                                {{ Str::endsWith($doc['original_name'] ?? '', '.pdf') ? 'bg-red-100 text-red-500' : 'bg-blue-100 text-blue-500' }}">
                                <i class="bi {{ Str::endsWith($doc['original_name'] ?? '', '.pdf') ? 'bi-file-earmark-pdf' : 'bi-file-earmark' }} text-xl"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 group-hover:text-emerald-700 transition truncate">{{ $doc['title'] }}</p>
                                <p class="text-xs text-gray-400">{{ $doc['type'] ?? 'General' }} &bull; {{ number_format(($doc['size'] ?? 0) / 1024, 0) }} KB</p>
                            </div>
                            <i class="bi bi-download text-gray-400 group-hover:text-emerald-600 transition"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Contact Card -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-person-lines-fill text-emerald-600"></i> Contact Details
                    </h3>
                    <div class="space-y-4">
                        @if($consultancy->address)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-geo-alt text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Address</p>
                                <p class="text-gray-700 text-sm">{{ $consultancy->address }}</p>
                            </div>
                        </div>
                        @endif

                        @if($consultancy->city)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-pin-map text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">City</p>
                                <p class="text-gray-700 text-sm">{{ $consultancy->city }}</p>
                            </div>
                        </div>
                        @endif

                        @if($consultancy->registration_number)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-card-text text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Registration No.</p>
                                <p class="text-gray-700 text-sm">{{ $consultancy->registration_number }}</p>
                            </div>
                        </div>
                        @endif

                        @if($consultancy->email)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-envelope text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Email</p>
                                <a href="mailto:{{ $consultancy->email }}" class="text-emerald-600 text-sm hover:underline">{{ $consultancy->email }}</a>
                            </div>
                        </div>
                        @endif

                        @if($consultancy->phone)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-telephone text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Phone</p>
                                <a href="tel:{{ $consultancy->phone }}" class="text-emerald-600 text-sm hover:underline">{{ $consultancy->phone }}</a>
                            </div>
                        </div>
                        @endif

                        @if($consultancy->website)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-globe2 text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Website</p>
                                <a href="{{ $consultancy->website }}" target="_blank" class="text-emerald-600 text-sm hover:underline">{{ $consultancy->website }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- CTA Card -->
                <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="relative z-10">
                        <h3 class="text-lg font-bold mb-2">Want to study abroad?</h3>
                        <p class="text-emerald-200 text-sm mb-5">Register on EduSetu and connect with {{ $consultancy->company_name }} to start your journey.</p>
                        <a href="/register" class="block text-center px-6 py-3 bg-white text-emerald-700 rounded-xl font-bold hover:bg-emerald-50 transition shadow-lg">
                            <i class="bi bi-person-plus-fill"></i> Register Now
                        </a>
                    </div>
                </div>

                <!-- How It Works -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-lightbulb text-emerald-600"></i> How It Works
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center shrink-0 text-emerald-600 text-sm font-bold">1</div>
                            <p class="text-sm text-gray-600">Register as a student on EduSetu</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center shrink-0 text-emerald-600 text-sm font-bold">2</div>
                            <p class="text-sm text-gray-600">Connect with this consultancy</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center shrink-0 text-emerald-600 text-sm font-bold">3</div>
                            <p class="text-sm text-gray-600">Get guided through the application process</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-green-100 rounded-full flex items-center justify-center shrink-0 text-green-600 text-sm font-bold">4</div>
                            <p class="text-sm text-gray-600">Start your study abroad journey!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="bg-gray-900 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <img src="/logo.png" alt="EduSetu" class="h-10 w-auto brightness-200">
                </div>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="/" class="hover:text-white transition">Home</a>
                    <a href="/#colleges" class="hover:text-white transition">Colleges</a>
                    <a href="/#courses" class="hover:text-white transition">Courses</a>
                    <a href="#" class="hover:text-white transition">Contact</a>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-6 text-center text-sm">
                &copy; 2026 EduSetu. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('menuBtn').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
