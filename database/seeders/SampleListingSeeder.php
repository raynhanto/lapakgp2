<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SampleListingSeeder extends Seeder
{
    private ImageManager $manager;

    private array $members = [
        ['name' => 'Budi Santoso',    'email' => 'budi@example.com',    'wa' => '6281234500001', 'blok' => 'A', 'no' => 12],
        ['name' => 'Siti Rahayu',     'email' => 'siti@example.com',    'wa' => '6281234500002', 'blok' => 'B', 'no' => 5],
        ['name' => 'Agus Purnomo',    'email' => 'agus@example.com',    'wa' => '6281234500003', 'blok' => 'C', 'no' => 7],
        ['name' => 'Dewi Anggraini',  'email' => 'dewi@example.com',    'wa' => '6281234500004', 'blok' => 'D', 'no' => 3],
        ['name' => 'Hendra Wijaya',   'email' => 'hendra@example.com',  'wa' => '6281234500005', 'blok' => 'A', 'no' => 24],
        ['name' => 'Rina Kusuma',     'email' => 'rina@example.com',    'wa' => '6281234500006', 'blok' => 'B', 'no' => 18],
        ['name' => 'Joko Susilo',     'email' => 'joko@example.com',    'wa' => '6281234500007', 'blok' => 'E', 'no' => 2],
        ['name' => 'Maya Putri',      'email' => 'maya@example.com',    'wa' => '6281234500008', 'blok' => 'C', 'no' => 15],
    ];

    private array $listings = [
        // PRELOVED
        [
            'category'    => 'preloved',
            'subcategory' => 'Elektronik',
            'title'       => 'Laptop Lenovo ThinkPad X1 Carbon Gen 9',
            'description' => "Jual laptop Lenovo ThinkPad X1 Carbon Gen 9, kondisi mulus. Spek: Core i7 Gen 11, RAM 16GB, SSD 512GB, layar 14\" FHD IPS. Beli tahun 2022, jarang pakai karena WFH sudah selesai. Lengkap dengan charger original dan tas laptop. Tidak ada dead pixel, baterai masih bagus tahan 6-7 jam. Serius buyer hubungi WA.",
            'price'       => 8500000,
            'price_label' => 'Rp 8.500.000',
            'approved'    => true,
            'member_idx'  => 0,
            'picsum_ids'  => [0, 1],
        ],
        [
            'category'    => 'preloved',
            'subcategory' => 'Perabot & Furnitur',
            'title'       => 'Sofa L-Shape Minimalis 3+2 Seater',
            'description' => "Sofa L-shape minimalis warna abu-abu, bahan fabric premium. Ukuran 250x180cm. Kondisi sangat baik, sudah pakai 2 tahun tapi masih enak. Alasan jual karena mau pindahan ke rumah baru yang lebih kecil. Bongkar pasang sendiri, bisa bantu angkat kalau ambil di rumah. Khusus area Cisauk dan sekitarnya.",
            'price'       => 2800000,
            'price_label' => 'Rp 2.800.000 (nego)',
            'approved'    => true,
            'member_idx'  => 1,
            'picsum_ids'  => [2, 3],
        ],
        [
            'category'    => 'preloved',
            'subcategory' => 'Mainan Anak',
            'title'       => 'Sepeda Anak Roda Tiga Polygon 16"',
            'description' => "Sepeda anak Polygon ukuran 16 inch roda dua (sudah lepas roda bantu), warna biru. Cocok untuk anak 5-8 tahun. Kondisi masih sangat bagus, ban masih tebal. Dijual karena anak sudah besar dan minta sepeda dewasa. Harga tidak termasuk helm.",
            'price'       => 350000,
            'price_label' => 'Rp 350.000',
            'approved'    => true,
            'member_idx'  => 2,
            'picsum_ids'  => [4],
        ],
        [
            'category'    => 'preloved',
            'subcategory' => 'Elektronik',
            'title'       => 'iPhone 13 128GB Blue Fullset',
            'description' => "iPhone 13 128GB warna Blue, kondisi 98% mulus. Beli November 2021, ada beberapa baret halus di body tapi layar mulus tidak ada goresan. Baterai masih 89%. Dijual dengan box original, charger original (20W), dan softcase bawaan. Sudah pake tempered glass sejak hari pertama.",
            'price'       => 6200000,
            'price_label' => 'Rp 6.200.000',
            'approved'    => true,
            'member_idx'  => 3,
            'picsum_ids'  => [5, 6],
        ],
        [
            'category'    => 'preloved',
            'subcategory' => 'Fashion & Aksesoris',
            'title'       => 'Tas Ransel Outdoor Deuter 40L',
            'description' => "Ransel Deuter Act Trail 40L warna merah-hitam. Dipakai hiking 3x, kondisi masih sangat bagus. Frame internal aluminium, strap bahu ergonomis, rain cover sudah include. Ukuran: 40L. Ideal untuk pendakian 2-3 hari. Dijual karena lebih sering outdoor pakai carrier yang lebih besar.",
            'price'       => 950000,
            'price_label' => 'Rp 950.000 (nego)',
            'approved'    => false,
            'member_idx'  => 4,
            'picsum_ids'  => [7],
        ],
        [
            'category'    => 'preloved',
            'subcategory' => 'Perabot & Furnitur',
            'title'       => 'Kulkas 2 Pintu Samsung 310L No Frost',
            'description' => "Kulkas Samsung 2 pintu kapasitas 310L type RT31K5711BS, warna silver. Tahun 2020, kondisi sangat baik. Fitur: No Frost, Digital Inverter, All Around Cooling. Listrik hemat, suhu stabil. Dijual karena beli kulkas baru yang lebih besar. Ambil sendiri, bisa bantu guling.",
            'price'       => 3200000,
            'price_label' => 'Rp 3.200.000',
            'approved'    => true,
            'member_idx'  => 5,
            'picsum_ids'  => [8, 9],
        ],
        // JUALAN
        [
            'category'    => 'jualan',
            'subcategory' => 'Makanan & Jajan',
            'title'       => 'Nasi Kotak Harian - Pesan Antar ke Dalam Komplek',
            'description' => "Jual nasi kotak harian siap antar ke seluruh area GP2. Menu berganti tiap hari: nasi + lauk + sayur + kerupuk + buah. Porsi besar, enak, dan higienis. Minimal order 5 kotak. Order ditutup jam 8 pagi untuk delivery jam 11.30 siang. Pembayaran via transfer atau cash. Bisa langganan mingguan/bulanan, ada diskon!",
            'price'       => 18000,
            'price_label' => 'Rp 18.000/kotak',
            'approved'    => true,
            'member_idx'  => 6,
            'picsum_ids'  => [10, 11],
        ],
        [
            'category'    => 'jualan',
            'subcategory' => 'Makanan & Jajan',
            'title'       => 'Kue Lapis Legit Homemade - PO',
            'description' => "Terima PO kue lapis legit homemade. Bahan premium: butter Wijsman, telur kampung, tepung terigu protein rendah. Rasa original dan pandan tersedia. Ukuran 20x20cm. Tahan 7 hari suhu ruang, 14 hari di kulkas. Minimal PO H-5. Packaging rapi siap hantaran/kado. Harga belum ongkir dalam komplek (gratis untuk order 2 pcs+).",
            'price'       => 185000,
            'price_label' => 'Rp 185.000/loyang',
            'approved'    => true,
            'member_idx'  => 7,
            'picsum_ids'  => [12, 13],
        ],
        [
            'category'    => 'jualan',
            'subcategory' => 'Minuman',
            'title'       => 'Es Teh Kekinian - Antar ke Dalam Komplek',
            'description' => "Jual es teh kekinian fresh! Varian: Es Teh Tawar, Es Teh Manis, Es Teh Lemon, Es Teh Susu, Matcha Latte, Brown Sugar Milk Tea. Ukuran cup 500ml. Menggunakan teh pilihan dan bahan-bahan segar. Order via WA, siap antar dalam 30 menit untuk area GP2. Buka setiap hari 9.00-20.00.",
            'price'       => 8000,
            'price_label' => 'Mulai Rp 8.000',
            'approved'    => true,
            'member_idx'  => 0,
            'picsum_ids'  => [14],
        ],
        [
            'category'    => 'jualan',
            'subcategory' => 'Skincare & Herbal',
            'title'       => 'Serum Vitamin C Brightening 30ml - BPOM',
            'description' => "Serum Vitamin C 20% dengan kandungan Niacinamide 5% dan Hyaluronic Acid. Sudah BPOM, aman untuk kulit sensitif. Manfaat: mencerahkan, meratakan warna kulit, anti aging. Tekstur ringan cepat meresap. Stok terbatas, produksi sendiri. Sudah banyak repeat order dari warga GP2. Tersedia konsultasi kulit gratis via WA.",
            'price'       => 75000,
            'price_label' => 'Rp 75.000/botol',
            'approved'    => true,
            'member_idx'  => 1,
            'picsum_ids'  => [15, 16],
        ],
        [
            'category'    => 'jualan',
            'subcategory' => 'Kerajinan Tangan',
            'title'       => 'Bucket Flower Bouquet - Custom Order',
            'description' => "Terima pesanan buket bunga artificial premium (bukan bunga plastik murahan). Bisa custom ukuran, warna, dan tema sesuai request. Cocok untuk: hadiah ulang tahun, wisuda, anniversary, pernikahan. Foto adalah contoh hasil karya. Harga mulai dari Rp 80.000 untuk ukuran mini. Proses 2-3 hari kerja. Bisa antar area GP2 dan Cisauk.",
            'price'       => 80000,
            'price_label' => 'Mulai Rp 80.000',
            'approved'    => false,
            'member_idx'  => 2,
            'picsum_ids'  => [17],
        ],
        [
            'category'    => 'jualan',
            'subcategory' => 'Produk Bayi',
            'title'       => 'MPASI Homemade Frozen - Organik',
            'description' => "Jual MPASI homemade frozen untuk bayi 6 bulan ke atas. Menu: bubur ayam sayur, nasi tim ikan salmon brokoli, bubur daging sapi wortel kentang, dan menu lainnya. Semua bahan organik, tanpa pengawet, tanpa gula, tanpa garam untuk bayi di bawah 1 tahun. Frozen tahan 1 bulan. Kemasan vacuum sealed 100ml. Konsultasi menu gratis!",
            'price'       => 12000,
            'price_label' => 'Rp 12.000/pack (min. 10 pack)',
            'approved'    => true,
            'member_idx'  => 3,
            'picsum_ids'  => [18, 19],
        ],
        // JASA
        [
            'category'    => 'jasa',
            'subcategory' => 'Les & Bimbel',
            'title'       => 'Les Privat Matematika & IPA SD-SMP',
            'description' => "Buka les privat Matematika dan IPA untuk tingkat SD-SMP. Pengajar: lulusan S1 Pendidikan Matematika UNPAD, pengalaman mengajar 5 tahun. Metode: sabar, menyenangkan, dan mudah dipahami. Jadwal fleksibel menyesuaikan anak. Lokasi: rumah siswa (area GP2 dan sekitar Cisauk). 1 sesi = 90 menit. Tersedia paket 8x pertemuan/bulan.",
            'price'       => 150000,
            'price_label' => 'Rp 150.000/sesi',
            'approved'    => true,
            'member_idx'  => 4,
            'picsum_ids'  => [20],
        ],
        [
            'category'    => 'jasa',
            'subcategory' => 'Servis & Perbaikan',
            'title'       => 'Servis AC, Cuci AC, Tambah Freon - Panggilan',
            'description' => "Menerima servis AC panggilan area Cisauk dan sekitarnya. Layanan: cuci AC (Rp 100rb), tambah freon R32/R410A, ganti sparepart, bongkar pasang unit. Teknisi berpengalaman 10 tahun, bergaransi. Bawa peralatan lengkap. Booking via WA, bisa hari yang sama kalau slot masih ada. Pelanggan di GP2 sudah banyak yang puas!",
            'price'       => 100000,
            'price_label' => 'Mulai Rp 100.000',
            'approved'    => true,
            'member_idx'  => 5,
            'picsum_ids'  => [21, 22],
        ],
        [
            'category'    => 'jasa',
            'subcategory' => 'Laundry',
            'title'       => 'Laundry Kiloan Antar Jemput Area GP2',
            'description' => "Laundry kiloan dengan layanan antar jemput gratis di seluruh area Golden Park 2. Cuci + kering + lipat: Rp 7.000/kg (min. 3kg). Cuci + setrika: Rp 10.000/kg. Selesai dalam 2 hari, bisa express 1 hari +Rp 3.000/kg. Menggunakan detergen & pewangi pilihan. Baju dipisah per customer. Order via WA, jemput H+0, selesai H+2.",
            'price'       => 7000,
            'price_label' => 'Rp 7.000/kg',
            'approved'    => true,
            'member_idx'  => 6,
            'picsum_ids'  => [23],
        ],
        [
            'category'    => 'jasa',
            'subcategory' => 'Catering',
            'title'       => 'Catering Nasi Box Arisan & Acara - Min. 25 Box',
            'description' => "Menerima pesanan catering nasi box untuk acara arisan, syukuran, ulang tahun, dan acara keluarga. Tersedia 3 paket: Paket A (nasi+1 lauk+sayur) Rp 25.000, Paket B (nasi+2 lauk+sayur+kerupuk) Rp 35.000, Paket C (nasi+2 lauk+sayur+kerupuk+minuman) Rp 45.000. Minimum order 25 box. PO minimal H-3. Pengalaman catering di GP2 sudah 3 tahun.",
            'price'       => 25000,
            'price_label' => 'Mulai Rp 25.000/box',
            'approved'    => true,
            'member_idx'  => 7,
            'picsum_ids'  => [24, 25],
        ],
        [
            'category'    => 'jasa',
            'subcategory' => 'Jahit & Obras',
            'title'       => 'Jasa Jahit & Permak Baju di Rumah',
            'description' => "Menerima jasa jahit permak pakaian, korseting baju kebesaran, ganti resleting, tambal lubang, dan jahit baju baru dari kain (dengan pola sendiri atau request). Pengalaman menjahit 15 tahun. Harga terjangkau, rapi, dan cepat. Ambil antar area GP2. Konsultasi terlebih dahulu via WA untuk estimasi harga dan waktu pengerjaan.",
            'price'       => null,
            'price_label' => 'Hubungi untuk harga',
            'approved'    => true,
            'member_idx'  => 0,
            'picsum_ids'  => [26],
        ],
    ];

    // Picsum photo IDs [picsum_id, width, height]
    private array $picsumConfig = [
        0  => [180, 800, 600],
        1  => [0,   800, 600],
        2  => [376, 800, 600],
        3  => [584, 800, 600],
        4  => [145, 800, 600],
        5  => [160, 800, 600],
        6  => [349, 800, 600],
        7  => [519, 800, 600],
        8  => [116, 800, 600],
        9  => [425, 800, 600],
        10 => [292, 800, 600],
        11 => [493, 800, 600],
        12 => [431, 800, 600],
        13 => [452, 800, 600],
        14 => [312, 800, 600],
        15 => [326, 800, 600],
        16 => [42,  800, 600],
        17 => [260, 800, 600],
        18 => [139, 800, 600],
        19 => [429, 800, 600],
        20 => [321, 800, 600],
        21 => [175, 800, 600],
        22 => [239, 800, 600],
        23 => [399, 800, 600],
        24 => [404, 800, 600],
        25 => [488, 800, 600],
        26 => [296, 800, 600],
    ];

    public function run(): void
    {
        $this->manager = new ImageManager(new Driver());

        $this->command->info('Creating sample members...');
        $userIds = $this->createMembers();

        $this->command->info('Creating sample listings with images...');
        foreach ($this->listings as $i => $data) {
            $this->command->info("  [{$i}] {$data['title']}");
            $this->createListing($data, $userIds[$data['member_idx']]);
        }
    }

    private function createMembers(): array
    {
        $ids = [];
        foreach ($this->members as $m) {
            $user = User::firstOrCreate(
                ['email' => $m['email']],
                [
                    'name'            => $m['name'],
                    'password'        => Hash::make('password123'),
                    'whatsapp_number' => $m['wa'],
                    'role'            => 'member',
                    'is_active'       => true,
                ]
            );
            if (!UserAddress::where('user_id', $user->id)->exists()) {
                UserAddress::create([
                    'user_id'     => $user->id,
                    'blok'        => $m['blok'],
                    'nomor_rumah' => $m['no'],
                    'is_primary'  => true,
                ]);
            }
            $ids[] = $user->id;
        }
        return $ids;
    }

    private function createListing(array $data, int $userId): void
    {
        $listing = Listing::create([
            'user_id'     => $userId,
            'category'    => $data['category'],
            'subcategory' => $data['subcategory'],
            'title'       => $data['title'],
            'description' => $data['description'],
            'price'       => $data['price'],
            'price_label' => $data['price_label'],
            'status'      => 'active',
            'contact_wa'  => $this->members[
                array_search($userId, array_map(fn($m) => $m['email'], $this->members)) ?? 0
            ]['wa'] ?? '6281234500001',
            'is_approved' => $data['approved'],
            'approved_at' => $data['approved'] ? now() : null,
            'approved_by' => $data['approved'] ? 1 : null,
            'api_token'   => Str::random(64),
        ]);

        // fix contact_wa from user
        $user = User::find($userId);
        $listing->update(['contact_wa' => $user->whatsapp_number]);

        $destDir = 'listings/' . $listing->id;
        Storage::disk('public')->makeDirectory($destDir);

        foreach ($data['picsum_ids'] as $photoIdx => $picsumIdx) {
            $cfg = $this->picsumConfig[$picsumIdx];
            [$picsumId, $w, $h] = $cfg;

            $imageUrl = "https://picsum.photos/id/{$picsumId}/{$w}/{$h}";
            $imageData = @file_get_contents($imageUrl);

            if (!$imageData) {
                // Fallback: generate a solid color placeholder
                $imageData = $this->generatePlaceholder($data['category'], $w, $h);
                $ext = 'png';
                $tempFile = tempnam(sys_get_temp_dir(), 'lapak_') . '.' . $ext;
                file_put_contents($tempFile, $imageData);
            } else {
                $ext = 'jpg';
                $tempFile = tempnam(sys_get_temp_dir(), 'lapak_') . '.' . $ext;
                file_put_contents($tempFile, $imageData);
            }

            $filename = Str::uuid() . '.webp';
            $destPath = $destDir . '/' . $filename;
            $fullDest = Storage::disk('public')->path($destPath);

            $image = $this->manager->read($tempFile);
            $image->scaleDown(1200, 1200);
            $image->toWebp(80)->save($fullDest);

            @unlink($tempFile);

            ListingPhoto::create([
                'listing_id' => $listing->id,
                'file_path'  => $destPath,
                'sort_order' => $photoIdx,
                'is_cover'   => $photoIdx === 0,
                'created_at' => now(),
            ]);
        }
    }

    private function generatePlaceholder(string $category, int $w, int $h): string
    {
        $colors = [
            'preloved' => [0xEE, 0xED, 0xFE],
            'jualan'   => [0xE1, 0xF5, 0xEE],
            'jasa'     => [0xFA, 0xEE, 0xDA],
        ];
        [$r, $g, $b] = $colors[$category] ?? [0xF1, 0xEF, 0xE8];

        $img = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($img, $r, $g, $b);
        imagefill($img, 0, 0, $bg);

        ob_start();
        imagepng($img);
        $data = ob_get_clean();
        imagedestroy($img);
        return $data;
    }
}
