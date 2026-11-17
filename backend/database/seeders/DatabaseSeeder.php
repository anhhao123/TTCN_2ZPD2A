<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\ActivityPoint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'username' => 'admin01',
            'email' => 'admin@stu.edu.vn',
            'password' => Hash::make('12345678'),
            'full_name' => 'Quản trị viên Hệ thống',
            'role' => 'Admin',
        ]);

        $manager = User::create([
            'username' => 'ctsv01',
            'email' => 'ctsv@stu.edu.vn',
            'password' => Hash::make('12345678'),
            'full_name' => 'Cán bộ CTSV',
            'role' => 'Manager',
        ]);

        $president = User::create([
            'username' => 'DH52300476',
            'email' => 'dh52300476@student.stu.edu.vn',
            'password' => Hash::make('12345678'),
            'full_name' => 'Nguyễn Anh Hào',
            'role' => 'ClubBoard',
        ]);

        $student = User::create([
            'username' => 'DH52300100',
            'email' => 'dh52300100@student.stu.edu.vn',
            'password' => Hash::make('12345678'),
            'full_name' => 'Trần Văn A ',
            'role' => 'Student',
        ]);

        $club = Club::create([
            'club_name' => 'Câu lạc bộ Lập trình STU',
            'description' => 'Nơi giao lưu, học tập và phát triển kỹ năng lập trình phần mềm cho sinh viên.',
            'established_date' => '2024-10-15',
            'status' => 'Active',
        ]);

        ClubMember::create([
            'club_id' => $club->id,
            'user_id' => $president->id,
            'role_in_club' => 'president',
            'join_status' => 'đã duyệt',
            'join_date' => now(),
        ]);

        ClubMember::create([
            'club_id' => $club->id,
            'user_id' => $student->id,
            'role_in_club' => 'member',
            'join_status' => 'đã duyệt',
            'join_date' => now(),
        ]);

        $event = Event::create([
            'club_id' => $club->id,
            'event_name' => 'Workshop Laravel & Vue 3 Cơ bản',
            'description' => 'Hướng dẫn xây dựng hệ thống quản lý và ứng dụng thực tế.',
            'location' => 'Phòng thực hành A201',
            'start_time' => now()->addDays(3),
            'end_time' => now()->addDays(3)->addHours(3),
            'estimated_budget' => 500000,
            'criteria_category' => 'Tiêu chí 3',
            'points' => 5,
            'approval_status' => 'đã duyệt',
            'approved_by' => $manager->id,
        ]);

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $student->id,
            'attendance_status' => 'đã điểm danh hợp lệ',
            'checked_in_at' => now(),
        ]);

        ActivityPoint::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'points_earned' => 5,
            'semester' => 'HK1-2025-2026',
        ]);
    }
}