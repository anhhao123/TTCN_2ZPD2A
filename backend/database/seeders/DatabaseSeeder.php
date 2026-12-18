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
        $password = Hash::make('12345678');

        $manager = User::create([
            'username' => 'ctsv01',
            'email' => 'ctsv@stu.edu.vn',
            'password' => $password,
            'full_name' => 'Cán bộ CTSV',
            'role' => 'Manager',
        ]);

        $bcn1 = User::create([
            'username' => 'bcn1',
            'email' => 'bcn1@student.stu.edu.vn',
            'password' => $password,
            'full_name' => 'Nguyễn Anh Hào',
            'role' => 'ClubBoard',
        ]);

        User::create([
            'username' => 'bcn2',
            'email' => 'bcn2@student.stu.edu.vn',
            'password' => $password,
            'full_name' => 'Ban Chủ Nhiệm 2',
            'role' => 'ClubBoard',
        ]);

        $students = [];
        $studentNames = [
            1 => 'Trần Văn A',
            2 => 'Nguyễn Thị B',
            3 => 'Lê Văn C',
            4 => 'Phạm Thị D',
            5 => 'Hoàng Văn E',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $students[$i] = User::create([
                'username' => "DH5230010{$i}",
                'email' => "dh5230010{$i}@student.stu.edu.vn",
                'password' => $password,
                'full_name' => $studentNames[$i],
                'role' => 'Student',
            ]);
        }

        $club = Club::create([
            'club_name' => 'Câu lạc bộ Lập trình STU',
            'description' => 'Nơi giao lưu, học tập và phát triển kỹ năng lập trình phần mềm cho sinh viên.',
            'established_date' => '2024-10-15',
            'status' => 'Active',
        ]);

        ClubMember::create([
            'club_id' => $club->id,
            'user_id' => $bcn1->id,
            'role_in_club' => 'president',
            'join_status' => 'đã duyệt',
            'join_date' => now(),
        ]);

        for ($i = 1; $i <= 4; $i++) {
            ClubMember::create([
                'club_id' => $club->id,
                'user_id' => $students[$i]->id,
                'role_in_club' => 'member',
                'join_status' => 'đã duyệt',
                'join_date' => now(),
            ]);
        }

        $sk1 = Event::create([
            'club_id' => $club->id,
            'event_name' => 'SK1 - Workshop Laravel & Vue 3 Cơ bản',
            'description' => 'Hướng dẫn xây dựng hệ thống quản lý và ứng dụng thực tế.',
            'location' => 'Phòng thực hành A201',
            'start_time' => now()->subDays(10)->setTime(8, 0),
            'end_time' => now()->subDays(10)->setTime(11, 0),
            'estimated_budget' => 500000,
            'criteria_category' => 'Tiêu chí 3',
            'points' => 5,
            'approval_status' => 'đã duyệt',
            'approved_by' => $manager->id,
            'checkin_code' => 'DONE01',
            'checkin_expires_at' => now()->subDays(10)->setTime(11, 0),
        ]);

        $sk2 = Event::create([
            'club_id' => $club->id,
            'event_name' => 'SK2 - Cuộc thi Lập trình Mini',
            'description' => 'Giải đấu thuật toán dành cho thành viên câu lạc bộ.',
            'location' => 'Phòng Lab C102',
            'start_time' => now()->addDays(5)->setTime(13, 30),
            'end_time' => now()->addDays(5)->setTime(17, 0),
            'estimated_budget' => 1200000,
            'criteria_category' => 'Tiêu chí 2',
            'points' => 8,
            'approval_status' => 'đã duyệt',
            'approved_by' => $manager->id,
            'checkin_code' => 'NEXT02',
            'checkin_expires_at' => now()->addDays(5)->setTime(17, 0),
        ]);

        $sk3 = Event::create([
            'club_id' => $club->id,
            'event_name' => 'SK3 - Ngày hội Giao lưu Tân sinh viên',
            'description' => 'Chương trình kết nối và định hướng hoạt động ngoại khóa.',
            'location' => 'Hội trường A',
            'start_time' => now()->addDays(12)->setTime(8, 0),
            'end_time' => now()->addDays(12)->setTime(11, 0),
            'estimated_budget' => 2000000,
            'criteria_category' => 'Tiêu chí 3',
            'points' => 5,
            'approval_status' => 'đã duyệt',
            'approved_by' => $manager->id,
            'checkin_code' => 'NEXT03',
            'checkin_expires_at' => now()->addDays(12)->setTime(11, 0),
        ]);

        foreach ([1, 2, 3] as $i) {
            EventRegistration::create([
                'event_id' => $sk1->id,
                'user_id' => $students[$i]->id,
                'status' => 'đã duyệt',
                'attendance_status' => 'đã điểm danh hợp lệ',
                'checked_in_at' => now()->subDays(10)->setTime(9, 0),
            ]);

            ActivityPoint::create([
                'event_id' => $sk1->id,
                'user_id' => $students[$i]->id,
                'semester' => 'HK1_2026',
                'points_earned' => $sk1->points,
            ]);
        }

        foreach ([1, 2] as $i) {
            EventRegistration::create([
                'event_id' => $sk2->id,
                'user_id' => $students[$i]->id,
                'status' => 'đã duyệt',
                'attendance_status' => 'đã đăng ký',
                'checked_in_at' => null,
            ]);
        }

        foreach ([3, 4] as $i) {
            EventRegistration::create([
                'event_id' => $sk3->id,
                'user_id' => $students[$i]->id,
                'status' => 'đã duyệt',
                'attendance_status' => 'đã đăng ký',
                'checked_in_at' => null,
            ]);
        }
    }
}