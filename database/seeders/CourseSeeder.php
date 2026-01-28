<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.101',
                'name' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'lecturer' => 'Prof. Dr. Budi Santoso',
                'description' => 'Mata kuliah yang mempelajari konsep dasar algoritma, pemrograman terstruktur, dan pengenalan bahasa pemrograman Python.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.102',
                'name' => 'Struktur Data',
                'sks' => 3,
                'lecturer' => 'Dr. Siti Nurhaliza',
                'description' => 'Mempelajari struktur data seperti array, linked list, stack, queue, tree, dan graph serta implementasinya.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.103',
                'name' => 'Basis Data',
                'sks' => 3,
                'lecturer' => 'Dr. Ahmad Wijaya',
                'description' => 'Pengenalan sistem manajemen basis data, model relasional, SQL, dan perancangan basis data.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.104',
                'name' => 'Jaringan Komputer',
                'sks' => 3,
                'lecturer' => 'Prof. Dr. Rini Suryani',
                'description' => 'Mempelajari konsep dasar jaringan komputer, protokol TCP/IP, dan model OSI.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.105',
                'name' => 'Web Development',
                'sks' => 3,
                'lecturer' => 'Dr. Eka Prasetya',
                'description' => 'Pengembangan aplikasi web modern menggunakan HTML, CSS, JavaScript, dan framework web populer.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.201',
                'name' => 'Artificial Intelligence',
                'sks' => 3,
                'lecturer' => 'Dr. Hendro Suryo',
                'description' => 'Pengenalan kecerdasan buatan, machine learning, neural networks, dan aplikasinya.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.202',
                'name' => 'Mobile Development',
                'sks' => 3,
                'lecturer' => 'Dr. Maya Sari',
                'description' => 'Pengembangan aplikasi mobile native dan cross-platform untuk iOS dan Android.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.203',
                'name' => 'Cloud Computing',
                'sks' => 3,
                'lecturer' => 'Prof. Dr. Bambang Setiawan',
                'description' => 'Mempelajari infrastruktur cloud, containerization, dan deployment aplikasi di cloud.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.204',
                'name' => 'Cybersecurity',
                'sks' => 3,
                'lecturer' => 'Dr. Aji Hartono',
                'description' => 'Keamanan siber, enkripsi, penetration testing, dan mitigasi serangan cyber.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.205',
                'name' => 'Data Science',
                'sks' => 3,
                'lecturer' => 'Dr. Tania Lukitasari',
                'description' => 'Analisis data, data mining, dan business intelligence menggunakan Python dan R.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'CS.206',
                'name' => 'Software Engineering',
                'sks' => 3,
                'lecturer' => 'Dr. Dwi Riana',
                'description' => 'Metodologi pengembangan software, design patterns, dan software testing.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'GEN.101',
                'name' => 'Pancasila dan Kewarganegaraan',
                'sks' => 2,
                'lecturer' => 'Dr. Priyanto',
                'description' => 'Mempelajari nilai-nilai Pancasila, konstitusi, dan hak kewarganegaraan negara Indonesia.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'GEN.102',
                'name' => 'Bahasa Indonesia',
                'sks' => 2,
                'lecturer' => 'Dr. Retno Wulandari',
                'description' => 'Pengembangan kemampuan berbahasa Indonesia untuk komunikasi akademik dan profesional.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'GEN.103',
                'name' => 'Bahasa Inggris',
                'sks' => 2,
                'lecturer' => 'Dr. Robert Wilson',
                'description' => 'Peningkatan kemampuan berbahasa Inggris untuk komunikasi internasional.',
                'category' => 'Wajib',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'GEN.104',
                'name' => 'Entrepreneurship',
                'sks' => 2,
                'lecturer' => 'Prof. Dr. Heriyanto',
                'description' => 'Pengenalan kewirausahaan, inovasi bisnis, dan pengembangan startup.',
                'category' => 'Peminatan',
            ],
            [
                'id' => Str::uuid(),
                'course_code' => 'GEN.105',
                'name' => 'Environmental Science',
                'sks' => 2,
                'lecturer' => 'Dr. Suwardi',
                'description' => 'Mempelajari isu lingkungan, keberlanjutan, dan tanggung jawab sosial perusahaan.',
                'category' => 'Peminatan',
            ],
        ];

        DB::table('courses')->insert($courses);
    }
}
