<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Courses - EduSetu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: '#2563eb', 'brand-dark': '#1d4ed8' } } }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .filter-chip.active { background: #2563eb; color: white; border-color: #2563eb; }
        .course-card { animation: fadeUp 0.3s ease-out forwards; opacity: 0; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
        .skeleton { background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        input[type=range]::-webkit-slider-thumb { -webkit-appearance:none; height:18px; width:18px; border-radius:50%; background:#2563eb; cursor:pointer; margin-top:-6px; }
        input[type=range]::-webkit-slider-runnable-track { height:6px; background:#e5e7eb; border-radius:4px; }
    </style>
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
                <a href="/courses" class="text-blue-600 font-semibold transition">Courses</a>
                <a href="/#colleges" class="text-gray-700 hover:text-blue-600 font-medium transition">Colleges</a>
                <a href="/register" class="ml-4 px-5 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition">Register as a Student</a>
                <a href="/login" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Log In</a>
            </nav>
            <button id="menuBtn" class="lg:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>
        <nav id="mobileMenu" class="hidden lg:hidden bg-white border-t px-6 pb-4 pt-2 space-y-3">
            <a href="/" class="block text-gray-700 font-medium py-2">Home</a>
            <a href="/courses" class="block text-blue-600 font-semibold py-2">Courses</a>
            <a href="/#colleges" class="block text-gray-700 font-medium py-2">Colleges</a>
            <a href="/register" class="block text-center px-5 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold">Register as a Student</a>
            <a href="/login" class="block text-center px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold">Log In</a>
        </nav>
    </header>

    <!-- ========== HERO SEARCH BAR ========== -->
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/4"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 text-center">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-4">Find Your Perfect Course</h1>
            <p class="text-blue-200 text-lg mb-8 max-w-2xl mx-auto">Search from hundreds of programs across top colleges in Nepal. Filter by level, location, fee, and more.</p>

            <!-- Main Search Input -->
            <div class="max-w-3xl mx-auto relative">
                <div class="flex items-center bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="pl-5 text-gray-400">
                        <i class="bi bi-search text-xl"></i>
                    </div>
                    <input type="text" id="searchInput" placeholder="Search by course name, college, or keyword..." class="flex-1 px-4 py-4 text-lg text-gray-800 focus:outline-none bg-transparent" autocomplete="off">
                    <button id="searchBtn" class="px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold transition hidden sm:block">
                        Search
                    </button>
                </div>
            </div>

            <!-- Quick Level Pills -->
            <div class="flex flex-wrap justify-center gap-2 mt-6">
                <button data-level="all" class="filter-chip active px-4 py-2 rounded-full text-sm font-medium border border-white/30 text-white hover:bg-white/20 transition cursor-pointer">All Levels</button>
                <button data-level="certificate" class="filter-chip px-4 py-2 rounded-full text-sm font-medium border border-white/30 text-white/80 hover:bg-white/20 transition cursor-pointer">Certificate</button>
                <button data-level="diploma" class="filter-chip px-4 py-2 rounded-full text-sm font-medium border border-white/30 text-white/80 hover:bg-white/20 transition cursor-pointer">Diploma</button>
                <button data-level="bachelor" class="filter-chip px-4 py-2 rounded-full text-sm font-medium border border-white/30 text-white/80 hover:bg-white/20 transition cursor-pointer">Bachelor</button>
                <button data-level="master" class="filter-chip px-4 py-2 rounded-full text-sm font-medium border border-white/30 text-white/80 hover:bg-white/20 transition cursor-pointer">Master</button>
                <button data-level="phd" class="filter-chip px-4 py-2 rounded-full text-sm font-medium border border-white/30 text-white/80 hover:bg-white/20 transition cursor-pointer">PhD</button>
            </div>
        </div>
    </section>

    <!-- ========== FILTERS + RESULTS ========== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- SIDEBAR FILTERS -->
            <aside class="lg:w-72 shrink-0">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <i class="bi bi-funnel text-blue-600"></i> Filters
                        </h3>
                        <button id="clearFilters" class="text-xs text-blue-600 font-semibold hover:underline cursor-pointer">Clear All</button>
                    </div>

                    <!-- College Filter -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">College</label>
                        <select id="filterCollege" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                            <option value="">All Colleges</option>
                            @foreach($colleges as $college)
                            <option value="{{ $college->id }}">{{ $college->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- City Filter -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                        <select id="filterCity" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Duration Filter -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Duration</label>
                        <select id="filterDuration" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                            <option value="">Any Duration</option>
                            <option value="1 year">1 Year</option>
                            <option value="2 years">2 Years</option>
                            <option value="3 years">3 Years</option>
                            <option value="4 years">4 Years</option>
                            <option value="5 years">5+ Years</option>
                        </select>
                    </div>

                    <!-- Fee Range -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tuition Fee Range</label>
                        <div class="flex items-center gap-2 mb-2">
                            <input type="number" id="feeMin" placeholder="Min" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <span class="text-gray-400 text-sm">-</span>
                            <input type="number" id="feeMax" placeholder="Max" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <p class="text-xs text-gray-400">Amount in NPR</p>
                    </div>

                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Sort By</label>
                        <select id="filterSort" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                            <option value="newest">Newest First</option>
                            <option value="name_asc">Name (A-Z)</option>
                            <option value="name_desc">Name (Z-A)</option>
                            <option value="fee_low">Fee: Low to High</option>
                            <option value="fee_high">Fee: High to Low</option>
                        </select>
                    </div>

                    <button id="applyFilters" class="w-full mt-2 px-4 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <i class="bi bi-search"></i> Apply Filters
                    </button>
                </div>

                <!-- Mobile Filter Toggle -->
                <button id="mobileFilterBtn" class="lg:hidden fixed bottom-6 right-6 z-40 w-14 h-14 bg-blue-600 text-white rounded-full shadow-2xl flex items-center justify-center text-2xl hover:bg-blue-700 transition">
                    <i class="bi bi-funnel"></i>
                </button>
            </aside>

            <!-- RESULTS AREA -->
            <div class="flex-1 min-w-0">
                <!-- Results Header -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            <span id="resultsCount">0</span> Courses Found
                        </h2>
                        <p class="text-sm text-gray-500 mt-0.5" id="activeFiltersText">Showing all courses</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button id="viewGrid" class="p-2 rounded-lg bg-blue-100 text-blue-600" title="Grid View">
                            <i class="bi bi-grid-3x3-gap text-lg"></i>
                        </button>
                        <button id="viewList" class="p-2 rounded-lg bg-gray-100 text-gray-500 hover:bg-gray-200 transition" title="List View">
                            <i class="bi bi-list-ul text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Course Cards Grid -->
                <div id="coursesGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    <!-- Populated by JS -->
                </div>

                <!-- Loading Skeleton -->
                <div id="loadingSkeleton" class="hidden grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @for($i = 0; $i < 6; $i++)
                    <div class="bg-white rounded-xl border border-gray-100 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="skeleton w-10 h-10 rounded-lg"></div>
                            <div class="skeleton h-5 w-20 rounded"></div>
                        </div>
                        <div class="skeleton h-6 w-3/4 rounded mb-2"></div>
                        <div class="skeleton h-4 w-1/2 rounded mb-4"></div>
                        <div class="skeleton h-4 w-full rounded mb-2"></div>
                        <div class="skeleton h-4 w-2/3 rounded mb-4"></div>
                        <div class="flex justify-between">
                            <div class="skeleton h-4 w-16 rounded"></div>
                            <div class="skeleton h-5 w-24 rounded"></div>
                        </div>
                    </div>
                    @endfor
                </div>

                <!-- Empty State -->
                <div id="emptyState" class="hidden text-center py-16">
                    <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-search text-4xl text-blue-300"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No Courses Found</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-6">Try adjusting your search or filters to find what you're looking for.</p>
                    <button onclick="clearAllFilters()" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition">
                        Clear All Filters
                    </button>
                </div>

                <!-- Pagination -->
                <div id="pagination" class="flex items-center justify-center gap-2 mt-8">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="bg-gray-900 text-gray-400 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <img src="/logo.png" alt="EduSetu" class="h-10 w-auto brightness-200">
                </div>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="/" class="hover:text-white transition">Home</a>
                    <a href="/courses" class="hover:text-white transition">Courses</a>
                    <a href="/#colleges" class="hover:text-white transition">Colleges</a>
                    <a href="#" class="hover:text-white transition">Contact</a>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-6 text-center text-sm">
                &copy; 2026 EduSetu. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- ========== JAVASCRIPT ========== -->
    <script>
        // State
        let currentPage = 1;
        let currentLevel = 'all';
        let viewMode = 'grid';
        let debounceTimer = null;

        // Elements
        const searchInput = document.getElementById('searchInput');
        const coursesGrid = document.getElementById('coursesGrid');
        const loadingSkeleton = document.getElementById('loadingSkeleton');
        const emptyState = document.getElementById('emptyState');
        const resultsCount = document.getElementById('resultsCount');
        const activeFiltersText = document.getElementById('activeFiltersText');
        const pagination = document.getElementById('pagination');

        // Mobile menu toggle
        document.getElementById('menuBtn').addEventListener('click', () => {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });

        // Level filter chips
        document.querySelectorAll('.filter-chip').forEach(chip => {
            chip.addEventListener('click', () => {
                document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                currentLevel = chip.dataset.level;
                currentPage = 1;
                fetchCourses();
            });
        });

        // Search input debounce
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                currentPage = 1;
                fetchCourses();
            }, 400);
        });

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                clearTimeout(debounceTimer);
                currentPage = 1;
                fetchCourses();
            }
        });

        document.getElementById('searchBtn')?.addEventListener('click', () => {
            currentPage = 1;
            fetchCourses();
        });

        // Sidebar filters
        document.getElementById('applyFilters').addEventListener('click', () => {
            currentPage = 1;
            fetchCourses();
        });

        document.getElementById('clearFilters').addEventListener('click', clearAllFilters);

        // Sort change
        document.getElementById('filterSort').addEventListener('change', () => {
            currentPage = 1;
            fetchCourses();
        });

        // View toggle
        document.getElementById('viewGrid').addEventListener('click', () => {
            viewMode = 'grid';
            document.getElementById('viewGrid').className = 'p-2 rounded-lg bg-blue-100 text-blue-600';
            document.getElementById('viewList').className = 'p-2 rounded-lg bg-gray-100 text-gray-500 hover:bg-gray-200 transition';
            coursesGrid.className = 'grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5';
            fetchCourses();
        });

        document.getElementById('viewList').addEventListener('click', () => {
            viewMode = 'list';
            document.getElementById('viewList').className = 'p-2 rounded-lg bg-blue-100 text-blue-600';
            document.getElementById('viewGrid').className = 'p-2 rounded-lg bg-gray-100 text-gray-500 hover:bg-gray-200 transition';
            coursesGrid.className = 'grid grid-cols-1 gap-4';
            fetchCourses();
        });

        // Mobile filter sidebar
        const mobileFilterBtn = document.getElementById('mobileFilterBtn');
        if (mobileFilterBtn) {
            mobileFilterBtn.addEventListener('click', () => {
                const sidebar = document.querySelector('aside');
                sidebar.classList.toggle('fixed');
                sidebar.classList.toggle('inset-0');
                sidebar.classList.toggle('z-50');
                sidebar.classList.toggle('bg-white');
                sidebar.classList.toggle('overflow-y-auto');
                sidebar.classList.toggle('p-6');
            });
        }

        function clearAllFilters() {
            searchInput.value = '';
            document.getElementById('filterCollege').value = '';
            document.getElementById('filterCity').value = '';
            document.getElementById('filterDuration').value = '';
            document.getElementById('feeMin').value = '';
            document.getElementById('feeMax').value = '';
            document.getElementById('filterSort').value = 'newest';
            currentLevel = 'all';
            currentPage = 1;
            document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
            document.querySelector('[data-level="all"]').classList.add('active');
            fetchCourses();
        }

        function buildQueryParams() {
            const params = new URLSearchParams();
            params.set('page', currentPage);

            const q = searchInput.value.trim();
            if (q) params.set('q', q);
            if (currentLevel !== 'all') params.set('level', currentLevel);

            const college = document.getElementById('filterCollege').value;
            if (college) params.set('college_id', college);

            const city = document.getElementById('filterCity').value;
            if (city) params.set('city', city);

            const duration = document.getElementById('filterDuration').value;
            if (duration) params.set('duration', duration);

            const feeMin = document.getElementById('feeMin').value;
            if (feeMin) params.set('fee_min', feeMin);

            const feeMax = document.getElementById('feeMax').value;
            if (feeMax) params.set('fee_max', feeMax);

            const sort = document.getElementById('filterSort').value;
            if (sort) params.set('sort', sort);

            return params;
        }

        function updateActiveFiltersText() {
            const parts = [];
            if (searchInput.value.trim()) parts.push(`"${searchInput.value.trim()}"`);
            if (currentLevel !== 'all') parts.push(currentLevel.charAt(0).toUpperCase() + currentLevel.slice(1));

            const collegeSel = document.getElementById('filterCollege');
            if (collegeSel.value) parts.push(collegeSel.options[collegeSel.selectedIndex].text);

            const citySel = document.getElementById('filterCity');
            if (citySel.value) parts.push(citySel.value);

            const durSel = document.getElementById('filterDuration');
            if (durSel.value) parts.push(durSel.options[durSel.selectedIndex].text);

            if (document.getElementById('feeMin').value || document.getElementById('feeMax').value) {
                const min = document.getElementById('feeMin').value || '0';
                const max = document.getElementById('feeMax').value || '∞';
                parts.push(`NPR ${Number(min).toLocaleString()} - ${max === '∞' ? '∞' : 'NPR ' + Number(max).toLocaleString()}`);
            }

            activeFiltersText.textContent = parts.length > 0
                ? 'Filters: ' + parts.join(' · ')
                : 'Showing all courses';
        }

        async function fetchCourses() {
            const params = buildQueryParams();
            updateActiveFiltersText();

            // Show loading
            coursesGrid.classList.add('hidden');
            emptyState.classList.add('hidden');
            pagination.innerHTML = '';
            loadingSkeleton.classList.remove('hidden');
            loadingSkeleton.style.display = '';

            try {
                const response = await fetch(`/api/courses/search?${params}`);
                const json = await response.json();

                loadingSkeleton.classList.add('hidden');

                resultsCount.textContent = json.total;

                if (json.data.length === 0) {
                    coursesGrid.classList.add('hidden');
                    emptyState.classList.remove('hidden');
                    return;
                }

                coursesGrid.classList.remove('hidden');
                emptyState.classList.add('hidden');

                if (viewMode === 'grid') {
                    coursesGrid.className = 'grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5';
                } else {
                    coursesGrid.className = 'grid grid-cols-1 gap-4';
                }

                coursesGrid.innerHTML = json.data.map((course, i) => renderCourseCard(course, i)).join('');

                renderPagination(json.current_page, json.last_page);
            } catch (err) {
                console.error('Fetch error:', err);
                loadingSkeleton.classList.add('hidden');
                coursesGrid.classList.add('hidden');
                emptyState.classList.remove('hidden');
            }
        }

        function renderCourseCard(course, index) {
            const levelColors = {
                certificate: 'bg-yellow-50 text-yellow-700',
                diploma: 'bg-orange-50 text-orange-700',
                bachelor: 'bg-blue-50 text-blue-700',
                master: 'bg-purple-50 text-purple-700',
                phd: 'bg-red-50 text-red-700',
            };
            const colorClass = levelColors[course.level] || 'bg-gray-50 text-gray-700';
            const fee = course.tuition_fee ? `${course.currency} ${Number(course.tuition_fee).toLocaleString()}` : '';
            const collegeLink = course.college_slug ? `/college/${course.college_slug}` : '#';
            const delay = Math.min(index * 50, 300);

            if (viewMode === 'list') {
                return `
                <div class="course-card bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition p-5" style="animation-delay:${delay}ms">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-book text-blue-600 text-lg"></i>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wide px-2.5 py-1 rounded ${colorClass}">${course.level || 'Program'}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-bold text-gray-900 truncate">${course.name}</h3>
                            <p class="text-sm text-gray-400"><i class="bi bi-building"></i> <a href="${collegeLink}" class="hover:text-blue-600 hover:underline">${course.college_name}</a>${course.college_city ? ' · ' + course.college_city : ''}</p>
                        </div>
                        <div class="flex items-center gap-6 shrink-0">
                            ${course.duration ? `<span class="text-sm text-gray-500"><i class="bi bi-clock"></i> ${course.duration}</span>` : ''}
                            ${course.available_seats ? `<span class="text-sm text-gray-500"><i class="bi bi-people"></i> ${course.available_seats} seats</span>` : ''}
                            ${fee ? `<span class="text-lg font-bold text-blue-600">${fee}</span>` : ''}
                        </div>
                    </div>
                    ${course.description ? `<p class="text-gray-500 text-sm mt-3 line-clamp-1">${course.description}</p>` : ''}
                </div>`;
            }

            return `
            <div class="course-card bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition p-6" style="animation-delay:${delay}ms">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-book text-blue-600 text-lg"></i>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wide px-2.5 py-1 rounded ${colorClass}">${course.level || 'Program'}</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1 leading-snug">${course.name}</h3>
                <p class="text-sm text-gray-400 mb-3">
                    <i class="bi bi-building"></i>
                    <a href="${collegeLink}" class="hover:text-blue-600 hover:underline">${course.college_name}</a>
                    ${course.college_city ? ' · ' + course.college_city : ''}
                </p>
                ${course.description ? `<p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-2">${course.description}</p>` : '<div class="mb-4"></div>'}
                <div class="flex items-center justify-between text-sm pt-3 border-t border-gray-50">
                    <div class="flex items-center gap-3">
                        ${course.duration ? `<span class="text-gray-500"><i class="bi bi-clock"></i> ${course.duration}</span>` : ''}
                        ${course.available_seats ? `<span class="text-gray-500"><i class="bi bi-people"></i> ${course.available_seats}</span>` : ''}
                    </div>
                    ${fee ? `<span class="font-bold text-blue-600">${fee}</span>` : ''}
                </div>
            </div>`;
        }

        function renderPagination(current, last) {
            if (last <= 1) { pagination.innerHTML = ''; return; }

            let html = '';
            const prevDisabled = current <= 1 ? 'opacity-40 cursor-not-allowed pointer-events-none' : 'hover:bg-blue-50 cursor-pointer';
            const nextDisabled = current >= last ? 'opacity-40 cursor-not-allowed pointer-events-none' : 'hover:bg-blue-50 cursor-pointer';

            html += `<button onclick="goToPage(${current - 1})" class="w-10 h-10 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 ${prevDisabled}"><i class="bi bi-chevron-left"></i></button>`;

            const pages = getPageRange(current, last);
            pages.forEach(p => {
                if (p === '...') {
                    html += `<span class="w-10 h-10 flex items-center justify-center text-gray-400">…</span>`;
                } else {
                    const active = p === current ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-200 text-gray-600 hover:bg-blue-50 cursor-pointer';
                    html += `<button onclick="goToPage(${p})" class="w-10 h-10 rounded-lg border flex items-center justify-center font-medium ${active}">${p}</button>`;
                }
            });

            html += `<button onclick="goToPage(${current + 1})" class="w-10 h-10 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 ${nextDisabled}"><i class="bi bi-chevron-right"></i></button>`;

            pagination.innerHTML = html;
        }

        function getPageRange(current, last) {
            if (last <= 7) return Array.from({length: last}, (_, i) => i + 1);
            const pages = [];
            if (current <= 3) { pages.push(1,2,3,4,'...',last); }
            else if (current >= last - 2) { pages.push(1,'...',last-3,last-2,last-1,last); }
            else { pages.push(1,'...',current-1,current,current+1,'...',last); }
            return pages;
        }

        function goToPage(page) {
            currentPage = page;
            fetchCourses();
            window.scrollTo({ top: document.getElementById('coursesGrid').offsetTop - 100, behavior: 'smooth' });
        }

        // Initial load
        fetchCourses();
    </script>
</body>
</html>
