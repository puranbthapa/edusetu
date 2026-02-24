<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSetu - Bridging Education</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#2563eb',
                        'brand-dark': '#1d4ed8',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-blue-50 font-sans antialiased">

    <!-- ========== NAVBAR ========== -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 shrink-0">
                <img src="/logo.png" alt="EduSetu Logo" class="h-12 sm:h-16 w-auto object-contain">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-8">
                <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">Students</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">Colleges</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">Partners</a>
                <a href="/register" class="ml-4 px-5 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition">Register as a Student</a>
                <a href="/login" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Log In</a>
            </nav>

            <!-- Hamburger (Mobile) -->
            <button id="menuBtn" class="lg:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none" aria-label="Open Menu">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>

        <!-- Mobile Nav -->
        <nav id="mobileMenu" class="hidden lg:hidden bg-white border-t px-6 pb-4 pt-2 space-y-3">
            <a href="#" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Students</a>
            <a href="#" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Colleges</a>
            <a href="#" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Partners</a>
            <a href="/register" class="block text-center px-5 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition">Register as a Student</a>
            <a href="/login" class="block text-center px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Log In</a>
        </nav>
    </header>

    <!-- ========== HERO ========== -->
    <section class="bg-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight tracking-tight mb-5">
                    Your Gateway to <span class="text-blue-600">Quality Education in Nepal</span>
                </h1>
                <p class="text-lg text-gray-500 mb-8 max-w-xl mx-auto md:mx-0 leading-relaxed">
                    Explore top colleges and universities across Nepal. Find the best programs, submit your application seamlessly, and build your future with EduSetu!
                </p>
                <a href="/register" class="inline-block px-8 py-3.5 bg-blue-600 text-white rounded-xl text-lg font-bold shadow-lg hover:bg-blue-700 transition">
                    Register as a Student
                </a>
            </div>
            <div class="flex-1 flex flex-wrap justify-center gap-3">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Student" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shadow">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Student" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shadow">
                <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Student" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shadow">
                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="Student" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shadow">
                <img src="https://randomuser.me/api/portraits/men/85.jpg" alt="Student" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shadow">
            </div>
        </div>
    </section>

    <!-- ========== STATS ========== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
        <div class="bg-white rounded-2xl shadow-md py-8 px-6 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-2xl sm:text-3xl font-bold text-blue-600">50,000+</div>
                <div class="text-gray-500 text-sm mt-1">Students Helped</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-bold text-blue-600">5,000+</div>
                <div class="text-gray-500 text-sm mt-1">Programs</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-bold text-blue-600">500+</div>
                <div class="text-gray-500 text-sm mt-1">Colleges</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-bold text-blue-600">75+</div>
                <div class="text-gray-500 text-sm mt-1">Districts</div>
            </div>
        </div>
    </section>

    <!-- ========== FIND PROGRAM ========== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col md:flex-row items-center gap-10">
        <div class="flex-1 text-center md:text-left">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Find Your Perfect Program in Nepal</h2>
            <p class="text-gray-500 text-lg mb-6 leading-relaxed">Discover and compare programs from top colleges across Nepal. From Kathmandu to Pokhara, let EduSetu help you find the right fit for your future.</p>
            <a href="/courses" class="inline-block px-7 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition">Search Programs</a>
        </div>
        <div class="flex-1 flex justify-center">
            <img src="https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=facearea&w=400&h=300&q=80" alt="Study" class="w-full max-w-sm rounded-2xl object-cover shadow-lg">
        </div>
    </section>

    <!-- ========== SOLUTIONS ========== -->
    <section class="bg-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1 text-center md:text-left">
                <h3 class="text-xl sm:text-2xl font-bold text-blue-600 mb-4">Find Every Solution, From Applications to Admissions</h3>
                <p class="text-gray-500 leading-relaxed">EduSetu supports you at every step: course discovery, application, documentation, and admission. Our platform and consultancy partners make your journey smooth and successful.</p>
            </div>
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <div class="text-3xl mb-2"><i class="bi bi-file-earmark-text text-blue-600"></i></div>
                    <div class="font-semibold text-gray-700">Application Help</div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <div class="text-3xl mb-2"><i class="bi bi-mortarboard text-blue-600"></i></div>
                    <div class="font-semibold text-gray-700">Admission Guidance</div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <div class="text-3xl mb-2"><i class="bi bi-journal-check text-blue-600"></i></div>
                    <div class="font-semibold text-gray-700">Documentation</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TESTIMONIALS ========== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h3 class="text-xl sm:text-2xl font-bold text-blue-600 mb-8 text-center md:text-left">What Our Students Have to Say</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-lg mb-4 leading-relaxed">"EduSetu helped me find the perfect college in Kathmandu. The application process was smooth and the support was amazing!"</p>
                <div class="font-semibold text-blue-600">— Sita Sharma, BBA Student</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-lg mb-4 leading-relaxed">"I found my dream engineering program through EduSetu. Their consultancy network guided me every step of the way."</p>
                <div class="font-semibold text-blue-600">— Ram Thapa, BE Student</div>
            </div>
        </div>
    </section>

    <!-- ========== TRUSTED PARTNERS / EXPLORE COLLEGES ========== -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <!-- Header -->
            <div class="text-center mb-10">
                <p class="text-blue-600 font-semibold uppercase tracking-wide text-sm mb-2">Trusted Partners</p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 leading-tight">Trusted by 500+ Colleges<br class="hidden sm:block"> and Universities Across Nepal</h2>
            </div>

            <!-- Country Filter Pills -->
            @if(isset($countries) && $countries->count())
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                @foreach($countries as $country)
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:shadow-md hover:border-blue-300 transition cursor-pointer">
                    <i class="bi bi-globe2 text-blue-500"></i>
                    {{ $country }}
                </span>
                @endforeach
            </div>
            @else
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white border border-blue-600 rounded-full font-medium shadow-sm">
                    <i class="bi bi-geo-alt-fill"></i> Kathmandu
                </span>
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:border-blue-300 hover:shadow-md transition cursor-pointer">
                    <i class="bi bi-geo-alt text-blue-500"></i> Pokhara
                </span>
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:border-blue-300 hover:shadow-md transition cursor-pointer">
                    <i class="bi bi-geo-alt text-blue-500"></i> Lalitpur
                </span>
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:border-blue-300 hover:shadow-md transition cursor-pointer">
                    <i class="bi bi-geo-alt text-blue-500"></i> Bhaktapur
                </span>
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:border-blue-300 hover:shadow-md transition cursor-pointer">
                    <i class="bi bi-geo-alt text-blue-500"></i> Chitwan
                </span>
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:border-blue-300 hover:shadow-md transition cursor-pointer">
                    <i class="bi bi-geo-alt text-blue-500"></i> Biratnagar
                </span>
                <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-full text-gray-700 font-medium shadow-sm hover:border-blue-300 hover:shadow-md transition cursor-pointer">
                    <i class="bi bi-geo-alt text-blue-500"></i> Butwal
                </span>
            </div>
            @endif

            <!-- Featured College Cards -->
            @if(isset($colleges) && $colleges->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($colleges as $college)
                <a href="{{ route('college.show', $college->slug) }}" class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition group block">
                    <!-- College Image -->
                    <div class="relative h-48 bg-gradient-to-br from-blue-100 to-blue-200 overflow-hidden">
                        @if($college->logo)
                            <img src="{{ asset('storage/' . $college->logo) }}" alt="{{ $college->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="bi bi-building text-6xl text-blue-300"></i>
                            </div>
                        @endif
                        <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-green-600">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span> Featured
                        </span>
                    </div>
                    <!-- College Info -->
                    <div class="p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                                @if($college->logo)
                                    <img src="{{ asset('storage/' . $college->logo) }}" alt="" class="w-8 h-8 rounded object-contain">
                                @else
                                    <i class="bi bi-mortarboard text-blue-600 text-lg"></i>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 leading-snug">{{ $college->name }}</h4>
                                <p class="text-sm text-gray-400">{{ $college->city }}{{ $college->country ? ', ' . $college->country : '' }}</p>
                            </div>
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-4">{{ Str::limit($college->description, 120) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2.5 py-1 rounded-full">{{ $college->courses_count ?? 0 }} Courses</span>
                            <span class="text-sm text-blue-600 font-semibold group-hover:underline">Explore <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <!-- Placeholder colleges if database is empty -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $placeholderColleges = [
                        ['name' => 'Tribhuvan University', 'slug' => 'tribhuvan-university', 'city' => 'Kirtipur, Kathmandu', 'country' => 'Nepal', 'desc' => 'The oldest and largest university in Nepal, established in 1959. Offers a wide range of programs in science, humanities, management, and engineering.', 'img' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=600&h=400&q=80'],
                        ['name' => 'Kathmandu University', 'slug' => 'kathmandu-university', 'city' => 'Dhulikhel, Kavre', 'country' => 'Nepal', 'desc' => 'An autonomous, not-for-profit institution known for excellence in engineering, science, management, and medical programs.', 'img' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&h=400&q=80'],
                        ['name' => 'Pokhara University', 'slug' => 'pokhara-university', 'city' => 'Pokhara, Kaski', 'country' => 'Nepal', 'desc' => 'A premier university in western Nepal offering innovative programs in engineering, health sciences, and management.', 'img' => 'https://images.unsplash.com/photo-1607237138185-eedd9c632b0b?auto=format&fit=crop&w=600&h=400&q=80'],
                        ['name' => 'Purbanchal University', 'slug' => 'purbanchal-university', 'city' => 'Biratnagar, Morang', 'country' => 'Nepal', 'desc' => 'Serving eastern Nepal with quality education in science, technology, management, and health sciences since 1994.', 'img' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&h=400&q=80'],
                        ['name' => 'Nepal Engineering College', 'slug' => 'nepal-engineering-college', 'city' => 'Changunarayan, Bhaktapur', 'country' => 'Nepal', 'desc' => 'A leading engineering college affiliated with Pokhara University, known for producing top engineers and IT professionals.', 'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&h=400&q=80'],
                        ['name' => 'KIST Medical College', 'slug' => 'kist-medical-college', 'city' => 'Imadol, Lalitpur', 'country' => 'Nepal', 'desc' => 'One of Nepal\'s top medical colleges offering MBBS and nursing programs with modern facilities and experienced faculty.', 'img' => 'https://images.unsplash.com/photo-1580537659466-0a9bfa916a54?auto=format&fit=crop&w=600&h=400&q=80'],
                    ];
                @endphp
                @foreach($placeholderColleges as $pc)
                <a href="{{ route('college.show', $pc['slug']) }}" class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition group block">
                    <div class="relative h-48 bg-gradient-to-br from-blue-100 to-blue-200 overflow-hidden">
                        <img src="{{ $pc['img'] }}" alt="{{ $pc['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-green-600">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span> Featured
                        </span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                                <i class="bi bi-mortarboard text-blue-600 text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 leading-snug">{{ $pc['name'] }}</h4>
                                <p class="text-sm text-gray-400">{{ $pc['city'] }}, {{ $pc['country'] }}</p>
                            </div>
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-4">{{ $pc['desc'] }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2.5 py-1 rounded-full">Multiple Courses</span>
                            <span class="text-sm text-blue-600 font-semibold group-hover:underline">Explore <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- ========== EXPLORE COURSES ========== -->
    <section class="bg-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-10">
                <p class="text-blue-600 font-semibold uppercase tracking-wide text-sm mb-2">Popular Programs</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Explore Courses & Programs</h2>
            </div>

            @if(isset($courses) && $courses->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($courses as $course)
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-book text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wide text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ $course->level ?? 'Program' }}</span>
                        </div>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $course->name }}</h4>
                    <p class="text-sm text-gray-400 mb-3">
                        <i class="bi bi-building"></i> {{ $course->college->name ?? 'N/A' }}
                        @if($course->college && $course->college->city) &middot; {{ $course->college->city }} @endif
                    </p>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-2">{{ Str::limit($course->description, 100) }}</p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500"><i class="bi bi-clock"></i> {{ $course->duration ?? 'N/A' }}</span>
                        @if($course->tuition_fee)
                        <span class="font-bold text-blue-600">{{ $course->currency ?? 'NPR' }} {{ number_format($course->tuition_fee) }}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <!-- Placeholder courses -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $placeholderCourses = [
                        ['name' => 'BSc CSIT', 'level' => 'Bachelor', 'college' => 'Tribhuvan University', 'city' => 'Kathmandu', 'duration' => '4 Years', 'fee' => '4,50,000', 'desc' => 'Bachelor of Science in Computer Science & Information Technology covering programming, AI, and networking.'],
                        ['name' => 'BBA', 'level' => 'Bachelor', 'college' => 'Kathmandu University', 'city' => 'Dhulikhel', 'duration' => '4 Years', 'fee' => '6,00,000', 'desc' => 'Bachelor of Business Administration with specializations in finance, marketing, and entrepreneurship.'],
                        ['name' => 'MBBS', 'level' => 'Bachelor', 'college' => 'KIST Medical College', 'city' => 'Lalitpur', 'duration' => '5.5 Years', 'fee' => '25,00,000', 'desc' => 'Medical program recognized by NMC with clinical training at affiliated teaching hospitals.'],
                        ['name' => 'MBA', 'level' => 'Master', 'college' => 'Pokhara University', 'city' => 'Pokhara', 'duration' => '2 Years', 'fee' => '3,50,000', 'desc' => 'Master of Business Administration focusing on leadership, strategy, and Nepali market dynamics.'],
                        ['name' => 'BE Civil Engineering', 'level' => 'Bachelor', 'college' => 'Nepal Engineering College', 'city' => 'Bhaktapur', 'duration' => '4 Years', 'fee' => '8,00,000', 'desc' => 'Bachelor of Engineering in Civil with practical training in infrastructure and construction projects.'],
                        ['name' => 'BSc Nursing', 'level' => 'Bachelor', 'college' => 'Purbanchal University', 'city' => 'Biratnagar', 'duration' => '4 Years', 'fee' => '5,00,000', 'desc' => 'Nursing program with hands-on clinical training preparing students for healthcare careers in Nepal.'],
                    ];
                @endphp
                @foreach($placeholderCourses as $pc)
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-book text-blue-600 text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wide text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ $pc['level'] }}</span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $pc['name'] }}</h4>
                    <p class="text-sm text-gray-400 mb-3"><i class="bi bi-building"></i> {{ $pc['college'] }} &middot; {{ $pc['city'] }}</p>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-2">{{ $pc['desc'] }}</p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500"><i class="bi bi-clock"></i> {{ $pc['duration'] }}</span>
                        <span class="font-bold text-blue-600">NPR {{ $pc['fee'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <div class="text-center mt-10">
                <a href="/courses" class="inline-block px-8 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg">
                    View All Programs <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ========== CHANNEL PARTNERS ========== -->
    <section class="bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <!-- Section Header -->
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-12 text-center md:text-left">Channel Partners</h2>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- LEFT COLUMN: Stat Card + Photo -->
                <div class="lg:col-span-5 flex flex-col gap-6">
                    <!-- Stat Card -->
                    <a href="{{ route('register') }}?role=consultancy" class="group block bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1 cursor-pointer relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                    <i class="bi bi-geo-alt-fill text-3xl"></i>
                                </div>
                                <div>
                                    <div class="text-4xl font-black tracking-tight">75<span class="text-blue-200">+</span></div>
                                </div>
                            </div>
                            <p class="text-lg font-semibold text-blue-100">Districts Covered</p>
                            <p class="text-sm text-blue-200 mt-1">Connecting students across Nepal</p>
                            <div class="mt-4 flex items-center text-sm font-medium text-blue-200 group-hover:text-white transition">
                                Become a Partner <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </a>

                    <!-- Professional Photo -->
                    <a href="{{ route('register') }}?role=consultancy" class="group block relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all hover:-translate-y-1 flex-1 min-h-[220px]">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&h=400&q=80" alt="Business Professional" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <p class="text-white font-bold text-lg">Join Our Network</p>
                            <p class="text-gray-200 text-sm">Connect with 500+ colleges across Nepal</p>
                        </div>
                        <div class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <i class="bi bi-arrow-up-right text-white text-lg"></i>
                        </div>
                    </a>
                </div>

                <!-- CENTER COLUMN: Featured Image -->
                <div class="lg:col-span-3 flex">
                    <a href="{{ route('register') }}?role=consultancy" class="group block relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all hover:-translate-y-1 w-full min-h-[300px] lg:min-h-full">
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-500 to-emerald-600"></div>
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&h=700&q=80" alt="Education Consultant" class="relative z-10 w-full h-full object-cover mix-blend-luminosity opacity-80 group-hover:opacity-90 transition">
                        <div class="absolute inset-0 z-20 bg-gradient-to-t from-teal-900/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6 z-30">
                            <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-white text-xs font-semibold tracking-wide mb-2">CONSULTANCY</span>
                            <p class="text-white font-bold">Empower Students' Dreams</p>
                        </div>
                    </a>
                </div>

                <!-- RIGHT COLUMN: Info + CTA -->
                <div class="lg:col-span-4 flex flex-col justify-center">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-orange-500 mb-3">Partner Institutions</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-6 leading-tight">How We Help Partner Institutions</h3>

                    <div class="space-y-5 mb-8">
                        <a href="#" class="group flex items-start gap-4 p-3 rounded-xl hover:bg-blue-50 transition cursor-pointer">
                            <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 transition">
                                <i class="bi bi-people-fill text-blue-600 text-xl group-hover:text-white transition"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 group-hover:text-blue-600 transition">Student Recruitment</p>
                                <p class="text-sm text-gray-500">Access qualified students from across Nepal through our verified consultancy network.</p>
                            </div>
                        </a>

                        <a href="#" class="group flex items-start gap-4 p-3 rounded-xl hover:bg-blue-50 transition cursor-pointer">
                            <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-green-600 transition">
                                <i class="bi bi-graph-up-arrow text-green-600 text-xl group-hover:text-white transition"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 group-hover:text-green-600 transition">Enrollment Growth</p>
                                <p class="text-sm text-gray-500">Boost enrollment with data-driven outreach and streamlined application management across Nepal.</p>
                            </div>
                        </a>

                        <a href="#" class="group flex items-start gap-4 p-3 rounded-xl hover:bg-blue-50 transition cursor-pointer">
                            <div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-purple-600 transition">
                                <i class="bi bi-shield-check text-purple-600 text-xl group-hover:text-white transition"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 group-hover:text-purple-600 transition">Verified Applications</p>
                                <p class="text-sm text-gray-500">Receive pre-screened, document-verified applications ready for review.</p>
                            </div>
                        </a>
                    </div>

                    <a href="{{ route('register') }}?role=college" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl font-bold text-lg hover:from-orange-600 hover:to-orange-700 transition shadow-lg hover:shadow-xl hover:-translate-y-0.5 transform">
                        <i class="bi bi-handshake"></i> Partner with Us
                    </a>
                    <p class="text-xs text-gray-400 mt-3">Join 500+ colleges already on EduSetu</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FAQ ========== -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h3 class="text-xl sm:text-2xl font-bold text-blue-600 mb-8 text-center md:text-left">Got Questions? We Have Answers</h3>
            <div class="space-y-4 max-w-3xl">
                <details class="group bg-blue-50 rounded-xl">
                    <summary class="cursor-pointer px-6 py-4 font-semibold text-blue-600 flex items-center justify-between">
                        How do I apply for a program?
                        <i class="bi bi-chevron-down transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="px-6 pb-4 text-gray-500 leading-relaxed">You can search and apply for programs through EduSetu. Connect with a verified consultancy partner who will guide you through every step of the admission process.</div>
                </details>
                <details class="group bg-blue-50 rounded-xl">
                    <summary class="cursor-pointer px-6 py-4 font-semibold text-blue-600 flex items-center justify-between">
                        What support does EduSetu provide?
                        <i class="bi bi-chevron-down transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="px-6 pb-4 text-gray-500 leading-relaxed">We offer support for applications, documentation, and enrollment. Our consultancy partners and college network across Nepal are here to help you succeed.</div>
                </details>
                <details class="group bg-blue-50 rounded-xl">
                    <summary class="cursor-pointer px-6 py-4 font-semibold text-blue-600 flex items-center justify-between">
                        Is there a fee to use EduSetu?
                        <i class="bi bi-chevron-down transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="px-6 pb-4 text-gray-500 leading-relaxed">EduSetu is free for students. Some partner services may have their own fees.</div>
                </details>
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
                    <a href="#" class="hover:text-white transition">Students</a>
                    <a href="#" class="hover:text-white transition">Partners</a>
                    <a href="#" class="hover:text-white transition">Contact</a>
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-6 text-center text-sm">
                &copy; 2026 EduSetu. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.getElementById('menuBtn').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
