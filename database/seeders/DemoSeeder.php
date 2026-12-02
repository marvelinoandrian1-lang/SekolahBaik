<?php

namespace Database\Seeders;

use App\Enums\ItemCondition;
use App\Enums\ReportStatus;
use App\Models\Building;
use App\Models\Category;
use App\Models\Item;
use App\Models\Rayon;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportStatusHistory;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $roleIds = Role::query()->pluck('id', 'name');

        $admin = User::query()->create([
            'role_id' => $roleIds['Admin'],
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolahbaik.test',
            'password' => 'password',
        ]);

        $petugas = [
            User::query()->create([
                'role_id' => $roleIds['Petugas Sarpras'],
                'name' => 'Petugas Satu',
                'email' => 'petugas1@sekolahbaik.test',
                'password' => 'password',
            ]),
            User::query()->create([
                'role_id' => $roleIds['Petugas Sarpras'],
                'name' => 'Petugas Dua',
                'email' => 'petugas2@sekolahbaik.test',
                'password' => 'password',
            ]),
        ];

        $guru = [
            User::query()->create([
                'role_id' => $roleIds['Guru'],
                'name' => 'Guru Pembimbing Satu',
                'email' => 'guru1@sekolahbaik.test',
                'password' => 'password',
            ]),
            User::query()->create([
                'role_id' => $roleIds['Guru'],
                'name' => 'Guru Pembimbing Dua',
                'email' => 'guru2@sekolahbaik.test',
                'password' => 'password',
            ]),
            User::query()->create([
                'role_id' => $roleIds['Guru'],
                'name' => 'Guru PJ Ruangan',
                'email' => 'guru3@sekolahbaik.test',
                'password' => 'password',
            ]),
        ];

        $siswa = [
            User::query()->create([
                'role_id' => $roleIds['Siswa'],
                'name' => 'Siswa Satu',
                'email' => 'siswa1@sekolahbaik.test',
                'password' => 'password',
            ]),
            User::query()->create([
                'role_id' => $roleIds['Siswa'],
                'name' => 'Siswa Dua',
                'email' => 'siswa2@sekolahbaik.test',
                'password' => 'password',
            ]),
            User::query()->create([
                'role_id' => $roleIds['Siswa'],
                'name' => 'Siswa Tiga',
                'email' => 'siswa3@sekolahbaik.test',
                'password' => 'password',
            ]),
            User::query()->create([
                'role_id' => $roleIds['Siswa'],
                'name' => 'Siswa Empat',
                'email' => 'siswa4@sekolahbaik.test',
                'password' => 'password',
            ]),
        ];

        $categories = [];
        foreach (['Elektronik', 'Furnitur', 'Kelistrikan', 'Sanitasi', 'Bangunan'] as $name) {
            $categories[$name] = Category::query()->create(['name' => $name]);
        }

        $buildings = [
            'Gedung Utama' => Building::query()->create(['name' => 'Gedung Utama']),
            'Gedung Praktik' => Building::query()->create(['name' => 'Gedung Praktik']),
        ];

        $rayons = [
            'Cia 1' => Rayon::query()->create([
                'pembimbing_user_id' => $guru[0]->id,
                'name' => 'Cia 1',
            ]),
            'Cia 2' => Rayon::query()->create([
                'pembimbing_user_id' => $guru[1]->id,
                'name' => 'Cia 2',
            ]),
        ];

        $rooms = [];
        foreach ([
            ['name' => '201', 'building' => 'Gedung Utama', 'rayon' => 'Cia 1'],
            ['name' => '202', 'building' => 'Gedung Utama', 'rayon' => 'Cia 1'],
            ['name' => '203', 'building' => 'Gedung Utama', 'rayon' => 'Cia 1'],
            ['name' => '204', 'building' => 'Gedung Praktik', 'rayon' => 'Cia 2'],
            ['name' => '205', 'building' => 'Gedung Praktik', 'rayon' => 'Cia 2'],
            ['name' => '301', 'building' => 'Gedung Praktik', 'pj' => $guru[2]],
        ] as $roomData) {
            $rooms[$roomData['name']] = Room::query()->create([
                'building_id' => $buildings[$roomData['building']]->id,
                'rayon_id' => isset($roomData['rayon']) ? $rayons[$roomData['rayon']]->id : null,
                'pj_user_id' => isset($roomData['pj']) ? $roomData['pj']->id : null,
                'name' => $roomData['name'],
                'description' => 'Ruang belajar '.$roomData['name'],
            ]);
        }

        $items = [];
        foreach ([
            ['INV-EL-001', '201', 'Elektronik', 'Komputer', ItemCondition::RusakRingan],
            ['INV-FU-001', '201', 'Furnitur', 'Meja Guru', ItemCondition::Baik],
            ['INV-LI-001', '201', 'Kelistrikan', 'Lampu LED', ItemCondition::RusakBerat],
            ['INV-EL-002', '202', 'Elektronik', 'Printer', ItemCondition::RusakRingan],
            ['INV-FU-002', '202', 'Furnitur', 'Kursi Siswa', ItemCondition::Baik],
            ['INV-EL-003', '203', 'Elektronik', 'Proyektor', ItemCondition::RusakBerat],
            ['INV-FU-003', '203', 'Furnitur', 'Papan Tulis', ItemCondition::Baik],
            ['INV-LI-002', '203', 'Kelistrikan', 'Stop Kontak', ItemCondition::RusakRingan],
            ['INV-SA-001', '204', 'Sanitasi', 'Wastafel', ItemCondition::RusakRingan],
            ['INV-FU-004', '204', 'Furnitur', 'Meja Praktik', ItemCondition::Baik],
            ['INV-SA-002', '205', 'Sanitasi', 'Kloset', ItemCondition::RusakBerat],
            ['INV-LI-003', '205', 'Kelistrikan', 'Kipas Angin', ItemCondition::RusakRingan],
            ['INV-EL-004', '301', 'Elektronik', 'Laptop', ItemCondition::RusakRingan],
            ['INV-FU-005', '301', 'Furnitur', 'Lemari Arsip', ItemCondition::Baik],
            ['INV-SA-003', '301', 'Sanitasi', 'Keran Air', ItemCondition::RusakBerat],
        ] as [$code, $roomName, $categoryName, $name, $condition]) {
            $items[$code] = Item::query()->create([
                'room_id' => $rooms[$roomName]->id,
                'category_id' => $categories[$categoryName]->id,
                'inventory_code' => $code,
                'name' => $name,
                'brand' => 'SekolahBaik',
                'received_date' => now()->subYears(2)->toDateString(),
                'purchase_price' => '2500000.00',
                'condition' => $condition,
            ]);
        }

        $reportDefinitions = [
            [
                'reporter' => $siswa[0],
                'room' => '203',
                'item' => 'INV-EL-003',
                'category' => 'Elektronik',
                'title' => 'Proyektor tidak menyala',
                'description' => 'Proyektor di ruang 203 tidak dapat dinyalakan.',
                'status' => ReportStatus::Baru,
                'events' => [[null, ReportStatus::Baru, $siswa[0], null]],
                'assignments' => [[0, true]],
            ],
            [
                'reporter' => $siswa[1],
                'room' => '201',
                'item' => 'INV-EL-001',
                'category' => 'Elektronik',
                'title' => 'Komputer sering mati',
                'description' => 'Komputer mati sendiri saat digunakan.',
                'status' => ReportStatus::Diproses,
                'events' => [
                    [null, ReportStatus::Baru, $siswa[1], null],
                    [ReportStatus::Baru, ReportStatus::Diproses, $petugas[1], null],
                ],
                'assignments' => [[0, false], [1, true]],
            ],
            [
                'reporter' => $siswa[2],
                'room' => '202',
                'item' => 'INV-FU-002',
                'category' => 'Furnitur',
                'title' => 'Kursi siswa patah',
                'description' => 'Salah satu kursi siswa patah pada bagian kaki.',
                'status' => ReportStatus::Selesai,
                'events' => [
                    [null, ReportStatus::Baru, $siswa[2], null],
                    [ReportStatus::Baru, ReportStatus::Diproses, $petugas[0], null],
                    [ReportStatus::Diproses, ReportStatus::Selesai, $petugas[0], 'Kursi sudah diganti.'],
                ],
                'assignments' => [[0, false]],
            ],
            [
                'reporter' => $siswa[3],
                'room' => '204',
                'item' => 'INV-SA-001',
                'category' => 'Sanitasi',
                'title' => 'Wastafel bocor',
                'description' => 'Air terus menetes dari sambungan wastafel.',
                'status' => ReportStatus::Ditolak,
                'events' => [
                    [null, ReportStatus::Baru, $siswa[3], null],
                    [ReportStatus::Baru, ReportStatus::Ditolak, $petugas[1], 'Kerusakan bukan pada fasilitas sekolah.'],
                ],
                'assignments' => [[1, false]],
            ],
            [
                'reporter' => $siswa[0],
                'room' => '301',
                'item' => 'INV-EL-004',
                'category' => 'Elektronik',
                'title' => 'Laptop tidak mengisi daya',
                'description' => 'Laptop guru tidak mengisi daya saat adaptor terpasang.',
                'status' => ReportStatus::Baru,
                'events' => [[null, ReportStatus::Baru, $siswa[0], null]],
                'assignments' => [[1, true]],
            ],
            [
                'reporter' => $siswa[1],
                'room' => '205',
                'item' => 'INV-SA-002',
                'category' => 'Sanitasi',
                'title' => 'Kloset tidak dapat disiram',
                'description' => 'Tombol siram tidak berfungsi.',
                'status' => ReportStatus::Diproses,
                'events' => [
                    [null, ReportStatus::Baru, $siswa[1], null],
                    [ReportStatus::Baru, ReportStatus::Diproses, $petugas[0], null],
                ],
                'assignments' => [[0, true]],
            ],
        ];

        foreach ($reportDefinitions as $definition) {
            $report = Report::query()->create([
                'reporter_user_id' => $definition['reporter']->id,
                'category_id' => $categories[$definition['category']]->id,
                'room_id' => $rooms[$definition['room']]->id,
                'item_id' => $items[$definition['item']]->id,
                'title' => $definition['title'],
                'description' => $definition['description'],
                'status' => $definition['status'],
            ]);

            foreach ($definition['events'] as $eventIndex => [$oldStatus, $newStatus, $changedBy, $note]) {
                ReportStatusHistory::query()->create([
                    'report_id' => $report->id,
                    'changed_by_user_id' => $changedBy->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'note' => $note,
                    'changed_at' => now()->addSeconds($eventIndex),
                ]);
            }

            foreach ($definition['assignments'] as [$petugasIndex, $isActive]) {
                ReportAssignment::query()->create([
                    'report_id' => $report->id,
                    'assigned_to_user_id' => $petugas[$petugasIndex]->id,
                    'assigned_by_user_id' => $admin->id,
                    'is_active' => $isActive,
                    'assigned_at' => now(),
                ]);
            }
        }
    }
}
