<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\ContentMember;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===== USERS SEEDER =====
        $user1 = User::create([
            'nama' => 'John Doe',
            'jenis_kelamin' => 'Laki-laki',
            'nim' => '123456',
            'prodi' => 'Teknik Informatika',
            'password' => Hash::make('12345678'),
            'profile_picture' => 'storage/users/user1.png',
            'bidang' => ['Teknologi', 'Sains'], // 👈 bisa lebih dari satu
            'deskripsi_diri' => 'Saya mahasiswa dengan minat di bidang teknologi, aktif berorganisasi dan sering ikut kompetisi.',
            'riwayat_prestasi' => [
                ['rank' => 'Juara 1', 'year' => '2025', 'event' => 'Olimpiade Matematika'],
                ['rank' => 'Juara 2', 'year' => '2024', 'event' => 'Lomba Karya Ilmiah'],
                ['rank' => 'Juara 3', 'year' => '2023', 'event' => 'Debat Nasional'],
            ],
            'kontak' => 'johndoe@gmail.com',
        ]);

        $user2 = User::create([
            'nama' => 'Jane Smith',
            'jenis_kelamin' => 'Perempuan',
            'nim' => '654321',
            'prodi' => 'Pendidikan Matematika',
            'password' => Hash::make('87654321'),
            'profile_picture' => 'storage/users/user2.png',
            'bidang' => ['Ekonomi', 'Pendidikan'],
            'deskripsi_diri' => 'Mahasiswi pendidikan matematika yang tertarik pada riset dan lomba akademik.',
            'riwayat_prestasi' => [
                ['rank' => 'Juara 1', 'year' => '2025', 'event' => 'Olimpiade Matematika'],
                ['rank' => 'Juara 2', 'year' => '2024', 'event' => 'Lomba Karya Ilmiah'],
                ['rank' => 'Juara 3', 'year' => '2023', 'event' => 'Debat Nasional'],
            ],
            'kontak' => 'janesmith@gmail.com',
        ]);

        $user3 = User::create([
            'nama' => 'Alice Johnson',
            'jenis_kelamin' => 'Perempuan',
            'nim' => '888888',
            'prodi' => 'Ilmu Komputer',
            'password' => Hash::make('654321'),
            'profile_picture' => 'storage/users/user1.png',
            'bidang' => ['Pendidikan', 'Teknologi', 'Sosial'], // 👈 multi-bidang juga
            'deskripsi_diri' => 'Mahasiswi pendidikan Ilmu Komputer yang tertarik pada riset dan lomba akademik.',
            'riwayat_prestasi' => [
                ['rank' => 'Juara 1', 'year' => '2025', 'event' => 'Olimpiade Matematika'],
                ['rank' => 'Juara 2', 'year' => '2024', 'event' => 'Lomba Karya Ilmiah'],
                ['rank' => 'Juara 3', 'year' => '2023', 'event' => 'Debat Nasional'],
            ],
            'kontak' => 'alicejohnson@gmail.com',
        ]);
    }
}
