@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-1">Create your account</h1>
        <p class="text-gray-500">Join EduSetu and start your education journey</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
        @csrf

        <!-- Full Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="bi bi-person text-gray-400"></i>
                </div>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="Enter your full name"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>
            @error('name')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="bi bi-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    placeholder="you@example.com"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <!-- Role -->
        <div>
            <label for="role" class="block text-sm font-semibold text-gray-700 mb-1.5">Register As</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="bi bi-people text-gray-400"></i>
                </div>
                <select id="role" name="role" required
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition appearance-none bg-white">
                    <option value="">-- Select your role --</option>
                    <option value="student" {{ old('role', request('role')) == 'student' ? 'selected' : '' }}>🎓 Student</option>
                    <option value="consultancy" {{ old('role', request('role')) == 'consultancy' ? 'selected' : '' }}>🤝 Consultancy</option>
                    <option value="college" {{ old('role', request('role')) == 'college' ? 'selected' : '' }}>🏛️ College / Institution</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                    <i class="bi bi-chevron-down text-gray-400 text-sm"></i>
                </div>
            </div>
            @error('role')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
            @enderror

            <!-- Role Description Cards -->
            <div id="roleDescriptions" class="mt-3 hidden">
                <div id="desc-student" class="hidden bg-blue-50 border border-blue-100 rounded-xl p-3 text-sm text-blue-700">
                    <i class="bi bi-info-circle"></i> As a student, you can explore colleges, find courses, and apply through consultancies.
                </div>
                <div id="desc-consultancy" class="hidden bg-orange-50 border border-orange-100 rounded-xl p-3 text-sm text-orange-700">
                    <i class="bi bi-info-circle"></i> As a consultancy, you can manage students, submit applications, and earn commissions.
                </div>
                <div id="desc-college" class="hidden bg-green-50 border border-green-100 rounded-xl p-3 text-sm text-green-700">
                    <i class="bi bi-info-circle"></i> As a college, you can list courses, manage applications, and grow enrollment.
                </div>
            </div>
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="bi bi-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password" required
                    placeholder="Minimum 8 characters"
                    class="w-full pl-10 pr-12 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                <button type="button" onclick="togglePw('password','toggleIcon1')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                    <i class="bi bi-eye" id="toggleIcon1"></i>
                </button>
            </div>
            <!-- Password strength indicator -->
            <div class="flex gap-1 mt-2" id="pwStrength">
                <div class="h-1 flex-1 rounded-full bg-gray-200" id="str1"></div>
                <div class="h-1 flex-1 rounded-full bg-gray-200" id="str2"></div>
                <div class="h-1 flex-1 rounded-full bg-gray-200" id="str3"></div>
                <div class="h-1 flex-1 rounded-full bg-gray-200" id="str4"></div>
            </div>
            <p class="text-xs text-gray-400 mt-1" id="pwText">Use 8+ characters with a mix of letters & numbers</p>
            @error('password')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="bi bi-lock-fill text-gray-400"></i>
                </div>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    placeholder="Re-enter your password"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-lg shadow-blue-600/20 hover:shadow-blue-600/30 flex items-center justify-center gap-2 text-base">
            <i class="bi bi-person-plus-fill"></i> Create Account
        </button>
    </form>

    <!-- Divider -->
    <div class="flex items-center gap-4 my-6">
        <div class="flex-1 h-px bg-gray-200"></div>
        <span class="text-xs text-gray-400 uppercase tracking-wider font-medium">or</span>
        <div class="flex-1 h-px bg-gray-200"></div>
    </div>

    <!-- Login link -->
    <div class="text-center">
        <p class="text-gray-500 text-sm">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Sign in here</a>
        </p>
    </div>

    <script>
        // Toggle password visibility
        function togglePw(inputId, iconId) {
            const pw = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (pw.type === 'password') { pw.type = 'text'; icon.className = 'bi bi-eye-slash'; }
            else { pw.type = 'password'; icon.className = 'bi bi-eye'; }
        }

        // Role description
        document.getElementById('role').addEventListener('change', function() {
            const descs = document.getElementById('roleDescriptions');
            descs.classList.remove('hidden');
            document.querySelectorAll('#roleDescriptions > div').forEach(d => d.classList.add('hidden'));
            if (this.value) {
                const el = document.getElementById('desc-' + this.value);
                if (el) el.classList.remove('hidden');
            } else {
                descs.classList.add('hidden');
            }
        });

        // Auto-trigger role description on load if role pre-selected
        if (document.getElementById('role').value) {
            document.getElementById('role').dispatchEvent(new Event('change'));
        }

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const pw = this.value;
            let score = 0;
            if (pw.length >= 8) score++;
            if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) score++;
            if (/\d/.test(pw)) score++;
            if (/[^a-zA-Z0-9]/.test(pw)) score++;

            const colors = ['bg-red-400','bg-orange-400','bg-yellow-400','bg-green-500'];
            const texts = ['Weak','Fair','Good','Strong'];

            for (let i = 1; i <= 4; i++) {
                const el = document.getElementById('str' + i);
                el.className = 'h-1 flex-1 rounded-full transition-all duration-300 ' + (i <= score ? colors[score - 1] : 'bg-gray-200');
            }

            const textEl = document.getElementById('pwText');
            if (pw.length === 0) { textEl.textContent = 'Use 8+ characters with a mix of letters & numbers'; textEl.className = 'text-xs text-gray-400 mt-1'; }
            else { textEl.textContent = texts[Math.max(0, score - 1)] + ' password'; textEl.className = 'text-xs mt-1 ' + (score >= 3 ? 'text-green-600' : score >= 2 ? 'text-yellow-600' : 'text-red-500'); }
        });
    </script>
@endsection