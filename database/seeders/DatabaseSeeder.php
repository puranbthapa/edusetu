<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;
use App\Models\Consultancy;
use App\Models\ConsultancyStudentLink;
use App\Models\College;
use App\Models\Course;
use App\Models\Application;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Permissions & Roles ─────────────────────────────────
        $permissions = [
            'view-applications', 'create-application', 'update-application',
            'delete-application', 'verify-consultancy', 'verify-college',
            'manage-students', 'review-applications',
        ];
        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $adminRole        = Role::firstOrCreate(['name' => 'admin']);
        $studentRole      = Role::firstOrCreate(['name' => 'student']);
        $consultancyRole  = Role::firstOrCreate(['name' => 'consultancy']);
        $collegeRole      = Role::firstOrCreate(['name' => 'college']);

        $adminRole->givePermissionTo(Permission::all());
        $consultancyRole->givePermissionTo(['view-applications', 'create-application', 'manage-students']);
        $collegeRole->givePermissionTo(['view-applications', 'review-applications']);
        $studentRole->givePermissionTo(['view-applications']);

        // ── ADMIN USERS (3) ────────────────────────────────────
        $admins = [
            ['name' => 'System Administrator', 'email' => 'admin@edusetu.com', 'password' => 'admin123'],
            ['name' => 'Priya Adhikari',       'email' => 'priya.admin@edusetu.com', 'password' => 'password'],
            ['name' => 'Bikash Thapa',         'email' => 'bikash.admin@edusetu.com', 'password' => 'password'],
        ];
        $adminUsers = [];
        foreach ($admins as $a) {
            $u = User::firstOrCreate(['email' => $a['email']], [
                'name' => $a['name'], 'password' => Hash::make($a['password']),
                'role' => 'admin', 'email_verified_at' => now(),
            ]);
            $u->assignRole('admin');
            $adminUsers[] = $u;
        }

        // ── CONSULTANCY USERS (10) ─────────────────────────────
        $consultanciesData = [
            ['name' => 'Nepal Education Consultancy',   'email' => 'consultancy@example.com',       'company' => 'Nepal Education Consultancy',   'reg' => 'NEC-2024-001', 'phone' => '+977-1-4123456', 'cEmail' => 'info@nepalconsultancy.com',       'address' => 'Putalisadak',       'city' => 'Kathmandu',  'countries' => ['USA','UK','Australia','Canada'],         'status' => 'verified'],
            ['name' => 'Global Study Hub',              'email' => 'globalstudyhub@example.com',    'company' => 'Global Study Hub Pvt. Ltd.',    'reg' => 'GSH-2024-002', 'phone' => '+977-1-4234567', 'cEmail' => 'info@globalstudyhub.com',         'address' => 'New Baneshwor',     'city' => 'Kathmandu',  'countries' => ['USA','Germany','Japan'],                 'status' => 'verified'],
            ['name' => 'Himalayan Academic Services',   'email' => 'himalayan@example.com',         'company' => 'Himalayan Academic Services',   'reg' => 'HAS-2024-003', 'phone' => '+977-1-4345678', 'cEmail' => 'contact@himalayanacademic.com',   'address' => 'Durbarmarg',        'city' => 'Kathmandu',  'countries' => ['Australia','New Zealand','UK'],          'status' => 'verified'],
            ['name' => 'Everest Edu Consultants',       'email' => 'everest@example.com',           'company' => 'Everest Edu Consultants',       'reg' => 'EEC-2024-004', 'phone' => '+977-1-4456789', 'cEmail' => 'info@everestedu.com',             'address' => 'Lazimpat',          'city' => 'Kathmandu',  'countries' => ['Canada','USA'],                          'status' => 'verified'],
            ['name' => 'Sagarmatha Study Abroad',       'email' => 'sagarmatha@example.com',        'company' => 'Sagarmatha Study Abroad',       'reg' => 'SSA-2024-005', 'phone' => '+977-1-4567890', 'cEmail' => 'hello@sagarmathastudy.com',       'address' => 'Thamel',            'city' => 'Kathmandu',  'countries' => ['UK','Ireland','Germany'],                'status' => 'verified'],
            ['name' => 'Lumbini Education Network',     'email' => 'lumbini@example.com',           'company' => 'Lumbini Education Network',     'reg' => 'LEN-2024-006', 'phone' => '+977-71-541234', 'cEmail' => 'info@lumbinieduc.com',            'address' => 'Siddharthanagar',   'city' => 'Bhairahawa', 'countries' => ['India','Bangladesh','Japan'],            'status' => 'verified'],
            ['name' => 'Pokhara Study Center',          'email' => 'pokhara@example.com',           'company' => 'Pokhara Study Center',          'reg' => 'PSC-2024-007', 'phone' => '+977-61-523456', 'cEmail' => 'contact@pokharastudy.com',        'address' => 'Lakeside',          'city' => 'Pokhara',    'countries' => ['Australia','South Korea'],               'status' => 'pending'],
            ['name' => 'Chitwan Academic Advisors',     'email' => 'chitwan@example.com',           'company' => 'Chitwan Academic Advisors',     'reg' => 'CAA-2024-008', 'phone' => '+977-56-521234', 'cEmail' => 'info@chitwanadvisors.com',        'address' => 'Bharatpur',         'city' => 'Chitwan',    'countries' => ['USA','Canada','UK'],                     'status' => 'pending'],
            ['name' => 'Biratnagar Edu Services',       'email' => 'biratnagar@example.com',        'company' => 'Biratnagar Edu Services',       'reg' => 'BES-2024-009', 'phone' => '+977-21-461234', 'cEmail' => 'info@biratnagareedu.com',         'address' => 'Main Road',         'city' => 'Biratnagar', 'countries' => ['India','Japan','Germany'],               'status' => 'rejected'],
            ['name' => 'Janakpur Knowledge Hub',        'email' => 'janakpur@example.com',          'company' => 'Janakpur Knowledge Hub',        'reg' => 'JKH-2024-010', 'phone' => '+977-41-521234', 'cEmail' => 'info@janakpurhub.com',            'address' => 'Station Road',      'city' => 'Janakpur',   'countries' => ['India','Bangladesh'],                    'status' => 'pending'],
        ];

        $consultancies = [];
        foreach ($consultanciesData as $c) {
            $u = User::firstOrCreate(['email' => $c['email']], [
                'name' => $c['name'], 'password' => Hash::make('password'),
                'role' => 'consultancy', 'email_verified_at' => now(),
            ]);
            $u->assignRole('consultancy');

            $cons = Consultancy::firstOrCreate(['user_id' => $u->id], [
                'company_name' => $c['company'], 'registration_number' => $c['reg'],
                'phone' => $c['phone'], 'email' => $c['cEmail'],
                'address' => $c['address'], 'city' => $c['city'],
                'destination_countries' => $c['countries'],
                'verification_status' => $c['status'],
                'verified_at' => $c['status'] === 'verified' ? now() : null,
                'verified_by' => $c['status'] === 'verified' ? $adminUsers[0]->id : null,
            ]);
            $consultancies[] = $cons;
        }

        // ── COLLEGE USERS (10) ──────────────────────────────────
        $collegesData = [
            ['name' => 'Tribhuvan University',              'email' => 'college@example.com',          'city' => 'Kathmandu',  'desc' => 'Premier university in Nepal, established in 1959.',                  'status' => 'verified'],
            ['name' => 'Kathmandu University',              'email' => 'ku@example.com',               'city' => 'Dhulikhel',  'desc' => 'Autonomous and public university known for engineering and medicine.','status' => 'verified'],
            ['name' => 'Pokhara University',                'email' => 'poku@example.com',             'city' => 'Pokhara',    'desc' => 'Multi-disciplinary university in western Nepal.',                    'status' => 'verified'],
            ['name' => 'Purbanchal University',             'email' => 'purba@example.com',            'city' => 'Biratnagar', 'desc' => 'Major university serving eastern Nepal.',                            'status' => 'verified'],
            ['name' => 'Nepal Academy of Science',          'email' => 'nast@example.com',             'city' => 'Kathmandu',  'desc' => 'Research-oriented institution focusing on STEM.',                    'status' => 'verified'],
            ['name' => 'Lumbini Buddhist University',       'email' => 'lbu@example.com',              'city' => 'Lumbini',    'desc' => 'University focused on Buddhist studies and philosophy.',             'status' => 'verified'],
            ['name' => 'Mid-Western University',            'email' => 'mwu@example.com',              'city' => 'Surkhet',    'desc' => 'Regional university in mid-western Nepal.',                         'status' => 'pending'],
            ['name' => 'Far-Western University',            'email' => 'fwu@example.com',              'city' => 'Mahendranagar','desc' => 'University serving the far-western region.',                        'status' => 'pending'],
            ['name' => 'Nepal Open University',             'email' => 'nou@example.com',              'city' => 'Lalitpur',   'desc' => 'Distance and open learning university.',                            'status' => 'verified'],
            ['name' => 'Agriculture & Forestry University', 'email' => 'afu@example.com',              'city' => 'Chitwan',    'desc' => 'Specialized university for agriculture and forestry studies.',       'status' => 'verified'],
        ];

        $colleges = [];
        foreach ($collegesData as $i => $c) {
            $u = User::firstOrCreate(['email' => $c['email']], [
                'name' => $c['name'], 'password' => Hash::make('password'),
                'role' => 'college', 'email_verified_at' => now(),
            ]);
            $u->assignRole('college');

            $col = College::firstOrCreate(['user_id' => $u->id], [
                'name' => $c['name'], 'description' => $c['desc'],
                'email' => 'info@' . strtolower(str_replace([' ', '&'], ['', ''], $c['name'])) . '.edu.np',
                'phone' => '+977-1-' . (4000000 + ($i * 111111)),
                'address' => $c['city'] . ' Campus', 'city' => $c['city'], 'country' => 'Nepal',
                'verification_status' => $c['status'],
                'verified_at' => $c['status'] === 'verified' ? now() : null,
                'verified_by' => $c['status'] === 'verified' ? $adminUsers[0]->id : null,
            ]);
            $colleges[] = $col;
        }

        // ── COURSES (30+ across colleges) ───────────────────────
        $coursesTemplate = [
            ['name' => 'Bachelor of Computer Science',    'code' => 'BCS',    'level' => 'bachelor', 'duration' => '4 years',  'fee' => 350000],
            ['name' => 'Bachelor of Business Admin',      'code' => 'BBA',    'level' => 'bachelor', 'duration' => '4 years',  'fee' => 300000],
            ['name' => 'Bachelor of Engineering (Civil)',  'code' => 'BE-CIV', 'level' => 'bachelor', 'duration' => '4 years',  'fee' => 500000],
            ['name' => 'Master of Business Admin',        'code' => 'MBA',    'level' => 'master',   'duration' => '2 years',  'fee' => 450000],
            ['name' => 'Master of Computer Science',      'code' => 'MCS',    'level' => 'master',   'duration' => '2 years',  'fee' => 400000],
            ['name' => 'Bachelor of Nursing',             'code' => 'BN',     'level' => 'bachelor', 'duration' => '4 years',  'fee' => 380000],
            ['name' => 'Diploma in IT',                   'code' => 'DIT',    'level' => 'diploma',  'duration' => '2 years',  'fee' => 150000],
            ['name' => 'PhD in Computer Science',         'code' => 'PHD-CS', 'level' => 'phd',      'duration' => '3 years',  'fee' => 600000],
            ['name' => 'Bachelor of Arts (English)',       'code' => 'BA-ENG', 'level' => 'bachelor', 'duration' => '3 years',  'fee' => 200000],
            ['name' => 'Master of Public Health',         'code' => 'MPH',    'level' => 'master',   'duration' => '2 years',  'fee' => 420000],
        ];

        $allCourses = [];
        foreach ($colleges as $col) {
            // Each college gets 3-5 courses
            $pick = array_rand($coursesTemplate, rand(3, 5));
            if (!is_array($pick)) $pick = [$pick];
            foreach ($pick as $idx) {
                $ct = $coursesTemplate[$idx];
                $course = Course::firstOrCreate(
                    ['college_id' => $col->id, 'code' => $ct['code']],
                    [
                        'name' => $ct['name'], 'level' => $ct['level'],
                        'duration' => $ct['duration'], 'tuition_fee' => $ct['fee'],
                        'currency' => 'NPR', 'available_seats' => rand(20, 120),
                        'is_active' => true,
                        'intake_start' => now()->addMonths(2)->toDateString(),
                        'intake_end' => now()->addMonths(6)->toDateString(),
                        'description' => "A comprehensive {$ct['level']}-level program in {$ct['name']}.",
                    ]
                );
                $allCourses[] = $course;
            }
        }

        // ── STUDENT USERS (12) ──────────────────────────────────
        $studentsData = [
            ['name' => 'Ram Sharma',        'email' => 'student@example.com',      'phone' => '+977-9841234567', 'dob' => '2000-01-15', 'gender' => 'male',   'city' => 'Kathmandu',  'status' => 'complete'],
            ['name' => 'Sita Rai',          'email' => 'sita@example.com',         'phone' => '+977-9841234568', 'dob' => '2001-03-22', 'gender' => 'female', 'city' => 'Pokhara',    'status' => 'complete'],
            ['name' => 'Hari Bahadur',      'email' => 'hari@example.com',         'phone' => '+977-9841234569', 'dob' => '1999-07-10', 'gender' => 'male',   'city' => 'Lalitpur',   'status' => 'complete'],
            ['name' => 'Laxmi Gurung',      'email' => 'laxmi@example.com',        'phone' => '+977-9841234570', 'dob' => '2002-05-05', 'gender' => 'female', 'city' => 'Bhaktapur',  'status' => 'complete'],
            ['name' => 'Binod Tamang',      'email' => 'binod@example.com',        'phone' => '+977-9841234571', 'dob' => '2000-11-18', 'gender' => 'male',   'city' => 'Chitwan',    'status' => 'complete'],
            ['name' => 'Sarita Magar',      'email' => 'sarita@example.com',       'phone' => '+977-9841234572', 'dob' => '2001-09-30', 'gender' => 'female', 'city' => 'Butwal',     'status' => 'complete'],
            ['name' => 'Deepak KC',         'email' => 'deepak@example.com',       'phone' => '+977-9841234573', 'dob' => '2000-04-12', 'gender' => 'male',   'city' => 'Biratnagar', 'status' => 'incomplete'],
            ['name' => 'Anita Shrestha',    'email' => 'anita@example.com',        'phone' => '+977-9841234574', 'dob' => '2001-12-25', 'gender' => 'female', 'city' => 'Kathmandu',  'status' => 'incomplete'],
            ['name' => 'Suresh Basnet',     'email' => 'suresh@example.com',       'phone' => '+977-9841234575', 'dob' => '1999-02-28', 'gender' => 'male',   'city' => 'Dharan',     'status' => 'complete'],
            ['name' => 'Puja Limbu',        'email' => 'puja@example.com',         'phone' => '+977-9841234576', 'dob' => '2002-08-08', 'gender' => 'female', 'city' => 'Damak',      'status' => 'complete'],
            ['name' => 'Rajesh Khadka',     'email' => 'rajesh@example.com',       'phone' => '+977-9841234577', 'dob' => '2000-06-14', 'gender' => 'male',   'city' => 'Nepalgunj',  'status' => 'incomplete'],
            ['name' => 'Manisha Bhandari',  'email' => 'manisha@example.com',      'phone' => '+977-9841234578', 'dob' => '2001-10-20', 'gender' => 'female', 'city' => 'Hetauda',    'status' => 'complete'],
        ];

        $students = [];
        foreach ($studentsData as $s) {
            $u = User::firstOrCreate(['email' => $s['email']], [
                'name' => $s['name'], 'password' => Hash::make('password'),
                'role' => 'student', 'email_verified_at' => now(),
            ]);
            $u->assignRole('student');

            $stu = Student::firstOrCreate(['user_id' => $u->id], [
                'phone' => $s['phone'], 'date_of_birth' => $s['dob'],
                'gender' => $s['gender'], 'address' => $s['city'] . ' Ward 5',
                'city' => $s['city'], 'country' => 'Nepal',
                'profile_status' => $s['status'],
            ]);
            $students[] = $stu;
        }

        // ── CONSULTANCY–STUDENT LINKS ───────────────────────────
        // Link first 8 students to verified consultancies
        $verifiedConsultancies = array_filter($consultancies, fn($c) => $c->verification_status === 'verified');
        $verifiedConsultancies = array_values($verifiedConsultancies);

        $linkStatuses = ['accepted', 'accepted', 'accepted', 'accepted', 'accepted', 'pending', 'pending', 'rejected'];
        foreach (array_slice($students, 0, 8) as $i => $stu) {
            $cons = $verifiedConsultancies[$i % count($verifiedConsultancies)];
            ConsultancyStudentLink::firstOrCreate(
                ['student_id' => $stu->id, 'consultancy_id' => $cons->id, 'status' => $linkStatuses[$i]],
                [
                    'requested_at' => now()->subDays(rand(5, 30)),
                    'responded_at' => $linkStatuses[$i] !== 'pending' ? now()->subDays(rand(1, 4)) : null,
                    'student_message' => 'I am interested in studying abroad. Please help me with the application process.',
                ]
            );
        }

        // Some students linked to multiple consultancies
        ConsultancyStudentLink::firstOrCreate(
            ['student_id' => $students[0]->id, 'consultancy_id' => $verifiedConsultancies[1]->id, 'status' => 'accepted'],
            ['requested_at' => now()->subDays(20), 'responded_at' => now()->subDays(18)]
        );
        ConsultancyStudentLink::firstOrCreate(
            ['student_id' => $students[1]->id, 'consultancy_id' => $verifiedConsultancies[2]->id, 'status' => 'pending'],
            ['requested_at' => now()->subDays(3)]
        );

        // ── APPLICATIONS (15) ───────────────────────────────────
        // Only create for students with accepted consultancy links
        $acceptedLinks = ConsultancyStudentLink::where('status', 'accepted')->get();
        $statuses = ['submitted', 'under_review', 'offer_issued', 'rejected', 'accepted_by_student',
                     'submitted', 'under_review', 'documents_requested', 'interview_scheduled',
                     'waitlisted', 'fees_paid', 'registered', 'submitted', 'offer_issued', 'under_review'];

        $appCount = 0;
        foreach ($acceptedLinks as $link) {
            // Each accepted link gets 1-3 applications
            $numApps = rand(1, 3);
            for ($j = 0; $j < $numApps && $appCount < 15; $j++) {
                $course = $allCourses[array_rand($allCourses)];
                $status = $statuses[$appCount % count($statuses)];
                $cons = Consultancy::find($link->consultancy_id);

                Application::firstOrCreate(
                    ['student_id' => $link->student_id, 'course_id' => $course->id],
                    [
                        'consultancy_id' => $link->consultancy_id,
                        'college_id' => $course->college_id,
                        'application_number' => 'APP-' . str_pad($appCount + 1, 5, '0', STR_PAD_LEFT),
                        'status' => $status,
                        'submitted_by' => $cons->user_id,
                        'submitted_at' => now()->subDays(rand(1, 20)),
                        'cover_letter' => 'I am a motivated student seeking admission to ' . $course->name . '.',
                        'consultancy_remarks' => 'Recommended student with strong academic background.',
                        'college_remarks' => in_array($status, ['offer_issued', 'accepted_by_student', 'fees_paid', 'registered'])
                            ? 'Application reviewed and approved.' : null,
                        'decision_made_at' => in_array($status, ['offer_issued', 'rejected', 'accepted_by_student', 'fees_paid', 'registered'])
                            ? now()->subDays(rand(1, 5)) : null,
                    ]
                );
                $appCount++;
            }
        }

        // ── Summary ─────────────────────────────────────────────
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════');
        $this->command->info('  EduSetu Demo Data Seeded Successfully!');
        $this->command->info('═══════════════════════════════════════════════');
        $this->command->info('');
        $this->command->info('  ADMIN ACCOUNTS:');
        $this->command->info('  ─────────────────────────────────────────');
        $this->command->info('  admin@edusetu.com         / admin123');
        $this->command->info('  priya.admin@edusetu.com   / password');
        $this->command->info('  bikash.admin@edusetu.com  / password');
        $this->command->info('');
        $this->command->info('  CONSULTANCY ACCOUNTS (10):');
        $this->command->info('  ─────────────────────────────────────────');
        $this->command->info('  consultancy@example.com   / password  (verified)');
        $this->command->info('  globalstudyhub@example.com / password  (verified)');
        $this->command->info('  himalayan@example.com      / password  (verified)');
        $this->command->info('  ... and 7 more (all use password: password)');
        $this->command->info('');
        $this->command->info('  COLLEGE ACCOUNTS (10):');
        $this->command->info('  ─────────────────────────────────────────');
        $this->command->info('  college@example.com        / password  (verified)');
        $this->command->info('  ku@example.com             / password  (verified)');
        $this->command->info('  poku@example.com           / password  (verified)');
        $this->command->info('  ... and 7 more (all use password: password)');
        $this->command->info('');
        $this->command->info('  STUDENT ACCOUNTS (12):');
        $this->command->info('  ─────────────────────────────────────────');
        $this->command->info('  student@example.com        / password');
        $this->command->info('  sita@example.com           / password');
        $this->command->info('  hari@example.com           / password');
        $this->command->info('  ... and 9 more (all use password: password)');
        $this->command->info('');
        $this->command->info('  DEMO DATA: ' . count($allCourses) . ' courses, ' . $appCount . ' applications');
        $this->command->info('═══════════════════════════════════════════════');
    }
}
