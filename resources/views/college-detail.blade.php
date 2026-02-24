<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $college->name }} - EduSetu</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="bg-gray-50 font-sans antialiased">

    <!-- ========== NAVBAR ========== -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3">
            <a href="/" class="flex items-center gap-2 shrink-0">
                <img src="/logo.png" alt="EduSetu Logo" class="h-12 sm:h-16 w-auto object-contain">
            </a>
            <nav class="hidden lg:flex items-center gap-8">
                <a href="/" class="text-gray-700 hover:text-blue-600 font-medium transition">Home</a>
                <a href="/#colleges" class="text-gray-700 hover:text-blue-600 font-medium transition">Colleges</a>
                <a href="/#courses" class="text-gray-700 hover:text-blue-600 font-medium transition">Courses</a>
                <a href="/register" class="ml-4 px-5 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition">Register as a Student</a>
                <a href="/login" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Log In</a>
            </nav>
            <button id="menuBtn" class="lg:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none" aria-label="Open Menu">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>
        <nav id="mobileMenu" class="hidden lg:hidden bg-white border-t px-6 pb-4 pt-2 space-y-3">
            <a href="/" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Home</a>
            <a href="/#colleges" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Colleges</a>
            <a href="/#courses" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Courses</a>
            <a href="/register" class="block text-center px-5 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition">Register as a Student</a>
            <a href="/login" class="block text-center px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Log In</a>
        </nav>
    </header>

    <!-- ========== BREADCRUMB ========== -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="/" class="hover:text-blue-600 transition"><i class="bi bi-house"></i> Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gray-400">Colleges</span>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gray-900 font-medium">{{ $college->name }}</span>
            </nav>
        </div>
    </div>

    <!-- ========== COLLEGE HERO ========== -->
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/4"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="flex flex-col md:flex-row items-start gap-8">
                <!-- College Logo -->
                <div class="w-28 h-28 md:w-36 md:h-36 bg-white rounded-2xl shadow-xl flex items-center justify-center shrink-0 overflow-hidden">
                    @if($college->logo)
                        <img src="{{ asset('storage/' . $college->logo) }}" alt="{{ $college->name }}" class="w-full h-full object-contain p-2">
                    @else
                        <i class="bi bi-building text-5xl text-blue-300"></i>
                    @endif
                </div>

                <!-- College Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="inline-flex items-center gap-1.5 bg-green-500/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-green-200">
                            <span class="w-2 h-2 bg-green-400 rounded-full"></span> Verified
                        </span>
                        @if($college->courses_count)
                        <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-medium text-blue-100">
                            <i class="bi bi-book"></i> {{ $college->courses_count }} Courses
                        </span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-3 leading-tight">{{ $college->name }}</h1>

                    <div class="flex flex-wrap items-center gap-4 text-blue-100 mb-6">
                        @if($college->city || $college->country)
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-geo-alt-fill"></i>
                            {{ $college->city }}{{ $college->country ? ', ' . $college->country : '' }}
                        </span>
                        @endif
                        @if($college->email)
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-envelope-fill"></i> {{ $college->email }}
                        </span>
                        @endif
                        @if($college->phone)
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-telephone-fill"></i> {{ $college->phone }}
                        </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3">
                        @if($college->website)
                        <a href="{{ $college->website }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-blue-700 rounded-xl font-semibold hover:bg-blue-50 transition shadow-lg">
                            <i class="bi bi-globe2"></i> Visit Website
                        </a>
                        @endif
                        <a href="/register" class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-500 text-white rounded-xl font-semibold hover:bg-orange-600 transition shadow-lg">
                            <i class="bi bi-send-fill"></i> Apply Through Consultancy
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
                <div class="text-2xl font-bold text-blue-600">{{ $college->courses_count ?? 0 }}</div>
                <div class="text-gray-500 text-sm mt-1">Active Courses</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-blue-600">{{ $college->city ?? 'Nepal' }}</div>
                <div class="text-gray-500 text-sm mt-1">Location</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-green-600"><i class="bi bi-patch-check-fill"></i></div>
                <div class="text-gray-500 text-sm mt-1">Verified College</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-blue-600">{{ $college->created_at ? $college->created_at->format('Y') : '-' }}</div>
                <div class="text-gray-500 text-sm mt-1">Joined EduSetu</div>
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
                        <i class="bi bi-info-circle text-blue-600"></i> About {{ $college->name }}
                    </h2>
                    @if($college->description)
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $college->description }}</p>
                    @else
                        <p class="text-gray-400 italic">No description available yet.</p>
                    @endif
                </div>

                <!-- Facilities -->
                @if($college->facilities && count($college->facilities) > 0)
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-stars text-blue-600"></i> Facilities
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($college->facilities as $facility)
                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                                <i class="bi bi-check-lg text-blue-600"></i>
                            </div>
                            <span class="text-gray-700 font-medium">{{ $facility }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Courses List -->
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="bi bi-book text-blue-600"></i> Available Courses
                        <span class="ml-auto text-sm font-normal text-gray-400">{{ $courses->count() }} programs</span>
                    </h2>

                    @if($courses->count() > 0)
                    <div class="space-y-4">
                        @foreach($courses as $course)
                        <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md hover:border-blue-200 transition group">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded">{{ $course->level ?? 'Program' }}</span>
                                        @if($course->is_active)
                                        <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-0.5 rounded">Open</span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition">{{ $course->name }}</h3>
                                    @if($course->code)
                                    <p class="text-xs text-gray-400 mt-0.5">Code: {{ $course->code }}</p>
                                    @endif
                                    @if($course->description)
                                    <p class="text-gray-500 text-sm leading-relaxed mt-2 line-clamp-2">{{ $course->description }}</p>
                                    @endif
                                </div>
                                <div class="flex flex-wrap sm:flex-col items-start sm:items-end gap-2 shrink-0">
                                    @if($course->duration)
                                    <span class="text-sm text-gray-500 flex items-center gap-1">
                                        <i class="bi bi-clock"></i> {{ $course->duration }}
                                    </span>
                                    @endif
                                    @if($course->tuition_fee)
                                    <span class="text-lg font-bold text-blue-600">
                                        {{ $course->currency ?? 'NPR' }} {{ number_format($course->tuition_fee) }}
                                    </span>
                                    @endif
                                    @if($course->available_seats)
                                    <span class="text-xs text-gray-400">{{ $course->available_seats }} seats available</span>
                                    @endif
                                </div>
                            </div>

                            @if($course->eligibility_criteria)
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <p class="text-xs text-gray-500"><span class="font-semibold text-gray-600">Eligibility:</span> {{ $course->eligibility_criteria }}</p>
                            </div>
                            @endif

                            @if($course->intake_start || $course->intake_end)
                            <div class="mt-2 flex items-center gap-4 text-xs text-gray-400">
                                @if($course->intake_start)
                                <span><i class="bi bi-calendar-event"></i> Intake: {{ \Carbon\Carbon::parse($course->intake_start)->format('M Y') }}</span>
                                @endif
                                @if($course->intake_end)
                                <span>- {{ \Carbon\Carbon::parse($course->intake_end)->format('M Y') }}</span>
                                @endif
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-10">
                        <i class="bi bi-journal-x text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-400">No active courses listed yet.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Contact Card -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-person-lines-fill text-blue-600"></i> Contact Details
                    </h3>
                    <div class="space-y-4">
                        @if($college->address)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-geo-alt text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Address</p>
                                <p class="text-gray-700 text-sm">{{ $college->address }}</p>
                            </div>
                        </div>
                        @endif

                        @if($college->city)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-pin-map text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">City</p>
                                <p class="text-gray-700 text-sm">{{ $college->city }}{{ $college->country ? ', ' . $college->country : '' }}</p>
                            </div>
                        </div>
                        @endif

                        @if($college->email)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-envelope text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Email</p>
                                <a href="mailto:{{ $college->email }}" class="text-blue-600 text-sm hover:underline">{{ $college->email }}</a>
                            </div>
                        </div>
                        @endif

                        @if($college->phone)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-telephone text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Phone</p>
                                <a href="tel:{{ $college->phone }}" class="text-blue-600 text-sm hover:underline">{{ $college->phone }}</a>
                            </div>
                        </div>
                        @endif

                        @if($college->website)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <i class="bi bi-globe2 text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Website</p>
                                <a href="{{ $college->website }}" target="_blank" class="text-blue-600 text-sm hover:underline">{{ $college->website }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Apply CTA Card -->
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="relative z-10">
                        <h3 class="text-lg font-bold mb-2">Interested in {{ $college->name }}?</h3>
                        <p class="text-blue-200 text-sm mb-5">Register on EduSetu and connect with a verified consultancy to apply for your preferred program.</p>
                        <a href="/register" class="block text-center px-6 py-3 bg-white text-blue-700 rounded-xl font-bold hover:bg-blue-50 transition shadow-lg">
                            <i class="bi bi-person-plus-fill"></i> Register Now
                        </a>
                    </div>
                </div>

                <!-- Quick Info Card -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-lightbulb text-blue-600"></i> How to Apply
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-orange-100 rounded-full flex items-center justify-center shrink-0 text-orange-600 text-sm font-bold">1</div>
                            <p class="text-sm text-gray-600">Register as a student on EduSetu</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-orange-100 rounded-full flex items-center justify-center shrink-0 text-orange-600 text-sm font-bold">2</div>
                            <p class="text-sm text-gray-600">Connect with a verified consultancy partner</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-orange-100 rounded-full flex items-center justify-center shrink-0 text-orange-600 text-sm font-bold">3</div>
                            <p class="text-sm text-gray-600">Your consultancy submits your application</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 bg-green-100 rounded-full flex items-center justify-center shrink-0 text-green-600 text-sm font-bold">4</div>
                            <p class="text-sm text-gray-600">Get accepted and start your journey!</p>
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
