<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Checkout;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\VehicleModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data contoh FIKTIF untuk pengujian dan demo lokal. Nama toko dan orang dikarang,
 * nomor WhatsApp memakai awalan 0800 yang bukan nomor seluler. Foto barang adalah
 * gambar penanda bertuliskan "foto contoh", bukan foto barang asli.
 * Kata sandi semua akun uji tercatat di README.md.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->deleteDirectory('barang');

        $buyerA = $this->user('Rina Kusuma', 'pembeli@contoh.test', '080000000101');
        $buyerB = $this->user('Bayu Pratama', 'bayu@contoh.test', '080000000102');
        $buyerC = $this->user('Sari Wulandari', 'sari@contoh.test', '080000000103');
        $buyerA->vehicles()->create(['vehicle_model_id' => $this->model('Vario 125'), 'year' => 2018, 'nickname' => 'motor harian']);

        $darto = $this->store('Darto Santoso', 'penjual@contoh.test', '080000000201', [
            'name' => 'Garasi Pak Darto', 'city' => 'Semarang', 'address' => 'Jl. Contoh Raya No. 12, Tembalang',
            'description' => "Copotan motor sendiri dan titipan tetangga. Kebanyakan part Honda matic.\nBalas chat jam 8 pagi sampai 9 malam.",
            'cod_enabled' => true, 'shipping_fee' => 15000, 'verification_status' => 'disetujui', 'verified_at' => now()->subWeeks(3),
        ]);
        $sinar = $this->store('Yusuf Hidayat', 'sinar@contoh.test', '080000000202', [
            'name' => 'Sinar Jaya Copotan', 'city' => 'Demak', 'address' => 'Jl. Contoh Pantura Km 3',
            'description' => 'Bongkaran motor Yamaha dan Suzuki. Semua barang dites sebelum dikirim, kecuali yang ditulis "belum diuji".',
            'cod_enabled' => false, 'shipping_fee' => 20000, 'verification_status' => 'disetujui', 'verified_at' => now()->subWeeks(2),
        ]);
        $sentosa = $this->store('Hendra Wijaya', 'sentosa@contoh.test', '080000000203', [
            'name' => 'Part Mobil Sentosa', 'city' => 'Surakarta', 'address' => 'Jl. Contoh Slamet Riyadi No. 40',
            'description' => 'Spesialis copotan Toyota dan Daihatsu keluarga. Bisa ambil di tempat.',
            'cod_enabled' => true, 'shipping_fee' => 35000, 'verification_status' => 'disetujui', 'verified_at' => now()->subDays(10),
        ]);
        $rizky = $this->store('Rizky Ramadhan', 'rizky@contoh.test', '080000000204', [
            'name' => 'Rizky Motor Bekas', 'city' => 'Kudus', 'address' => 'Jl. Contoh Sunan Kudus No. 7',
            'cod_enabled' => false, 'shipping_fee' => 12000, 'verification_status' => 'menunggu',
        ]);
        $rizky->verifications()->create([
            'owner_name' => 'Rizky Ramadhan', 'phone' => '080000000204',
            'address' => 'Jl. Contoh Sunan Kudus No. 7', 'status' => 'menunggu',
        ]);

        $p = fn (...$args) => $this->product(...$args);

        // Garasi Pak Darto
        $lampu = $p($darto, 'Lampu depan', 'Lampu depan Vario 125', 150000, 'bekas_baik',
            'Baret halus 2 cm di sisi kiri mika, tidak tembus.', 'Lengkap dengan soket dan 3 baut dudukan', 'berfungsi_normal',
            [['Vario 125', 2015, 2022], ['Vario 150', 2015, 2017]],
            "Copotan dari Vario saya sendiri karena ganti lampu LED. Mika masih jernih, reflektor tidak kusam. Baret halus di kiri sudah difoto jelas.", 'AHM', '33100-K60-N01', 21);
        $p($darto, 'CVT dan kopling', 'Kampas ganda CVT Beat FI', 85000, 'bekas_cukup', null, 'Kampas ganda saja, tanpa mangkok', 'berfungsi_normal',
            [['Beat', 2012, 2019]], "Lepas dari Beat FI 2016 waktu servis CVT. Ketebalan kampas kira-kira masih separuh. Cocok untuk yang mau hemat sementara.", 'AHM', null, 18);
        $p($darto, 'Spion', 'Spion kiri kanan Scoopy', 90000, 'bekas_sangat_baik', null, 'Sepasang, lengkap dengan mur', 'berfungsi_normal',
            [['Scoopy', 2017, null]], "Spion bawaan Scoopy, dilepas karena pemiliknya ganti spion model bulat. Kaca tidak retak, engsel masih kaku.", 'AHM', null, 14);
        $p($darto, 'Aki dan kelistrikan', 'Kiprok Vario 125 eSP', 120000, 'bekas_baik', null, 'Kiprok saja, soket dipotong rapi', 'berfungsi_normal',
            [['Vario 125', 2015, 2022], ['PCX 160', 2021, null]], "Kiprok copotan, tegangan pengisian dites di motor saya 14,2 volt. Soket kabel dipotong, jadi perlu sambung ulang.", 'Shindengen', null, 11);
        $p($darto, 'Bodi dan cover', 'Cover tengah Vario 150 merah', 175000, 'perlu_perbaikan',
            'Pecah 4 cm di kaitan bawah kanan, sudah dilem dari dalam. Cat pudar di bagian atas.', 'Cover saja, tanpa baut', 'belum_diuji',
            [['Vario 150', 2015, 2017]], "Cover tengah warna merah bawaan pabrik. Ada pecah di kaitan bawah, dilem dari dalam. Cocok untuk yang mau cat ulang.", 'AHM', null, 9);
        $sold1 = $p($darto, 'Kampas rem', 'Kampas rem depan Vario', 40000, 'bekas_baik', null, 'Sepasang kampas', 'berfungsi_normal',
            [['Vario 125', 2012, null], ['Beat', 2012, null]], "Kampas rem depan copotan, ketebalan masih sekitar 3 mm. Tidak ada retak di lapisan.", 'Federal', null, 30);

        // Sinar Jaya Copotan
        $p($sinar, 'Kampas rem', 'Kampas rem belakang NMAX', 45000, 'bekas_cukup', null, 'Sepasang kampas', 'berfungsi_normal',
            [['NMAX', 2015, 2019]], "Kampas belakang NMAX lama. Ketebalan sekitar 2,5 mm. Masih aman dipakai, tapi siapkan ganti dalam beberapa bulan.", 'Yamaha Genuine Parts', null, 16);
        $p($sinar, 'Karburator dan injeksi', 'Karburator Jupiter Z', 210000, 'rekondisi', null, 'Karburator lengkap dengan kabel gas', 'berfungsi_normal',
            [['Jupiter Z', 2006, 2010]], "Sudah dibersihkan ultrasonik dan ganti seal. Stasioner normal waktu dites di Jupiter Z 2008.", 'Mikuni', null, 12);
        $p($sinar, 'Shock absorber', 'Shock belakang Satria F150', 260000, 'bekas_baik',
            'Karat tipis di per bagian bawah, tidak keropos.', 'Satu shock, tanpa baut', 'berfungsi_normal',
            [['Satria F150', 2007, 2016]], "Shock monoshock Satria FU. Tidak bocor oli, rebound masih terasa. Karat tipis di per sudah difoto.", 'Suzuki', null, 8);
        $p($sinar, 'Komponen mesin', 'Blok silinder Mio Sporty', 350000, 'bekas_cukup', null, 'Blok silinder saja, tanpa piston', 'belum_diuji',
            [['Mio', 2003, 2011]], "Blok dari Mio Sporty yang turun mesin. Dinding silinder terlihat mulus, tapi belum diukur. Status fungsi ditulis belum diuji.", 'Yamaha', null, 6);
        $p($sinar, 'Rantai dan gir', 'Gir set Vixion', 130000, 'bekas_cukup', null, 'Gir depan, gir belakang, dan rantai', 'berfungsi_normal',
            [['Vixion', 2007, 2017]], "Gir set copotan Vixion lama. Gigi gir belakang mulai runcing, rantai masih bisa disetel.", null, null, 4);

        // Part Mobil Sentosa
        $p($sentosa, 'Spion', 'Spion kanan Avanza elektrik', 210000, 'bekas_sangat_baik', null, 'Spion lengkap dengan motor elektrik dan soket', 'berfungsi_normal',
            [['Avanza', 2012, 2018], ['Xenia', 2012, 2018]], "Spion kanan Avanza Veloz, lipat elektrik masih jalan. Dilepas karena ganti spion lampu sein.", 'Toyota', '87910-BZ210', 20);
        $p($sentosa, 'Lampu belakang dan sein', 'Stop lamp kiri Innova', 375000, 'bekas_baik',
            'Retak rambut 1 cm di sudut luar mika, tidak bocor air.', 'Lampu dengan soket dan bohlam', 'berfungsi_normal',
            [['Kijang Innova', 2008, 2015]], "Stop lamp kiri Innova lama. Retak rambut di sudut sudah ditutup dari dalam, dites semprot air tidak rembes.", 'Toyota', null, 15);
        $p($sentosa, 'Jok dan trim', 'Jok baris kedua Xenia', 650000, 'bekas_cukup',
            'Sobek 5 cm di jahitan sandaran kiri.', 'Jok utuh dengan rel dan tuas', 'berfungsi_normal',
            [['Xenia', 2004, 2011]], "Jok tengah Xenia lama, busa masih tebal. Ada sobek di jahitan sandaran kiri, bisa dijahit di tukang jok.", 'Daihatsu', null, 7);
        $p($sentosa, 'Filter', 'Filter udara Calya', 35000, 'bekas_sangat_baik', null, 'Filter saja', 'berfungsi_normal',
            [['Calya', 2016, null]], "Filter udara baru dipakai sekitar 2.000 km lalu diganti karena servis berkala di dealer.", 'Toyota', '17801-BZ050', 3);
        $p($sentosa, 'Dashboard dan panel', 'Panel AC Gran Max', 180000, 'perlu_perbaikan',
            'Satu tombol blower macet, kenop suhu kendor.', 'Panel dengan kabel sling', 'berfungsi_sebagian',
            [['Gran Max', 2007, null]], "Panel AC manual Gran Max. Kenop suhu dan mode jalan, tapi tombol blower kecepatan 2 macet.", 'Daihatsu', null, 2);

        // Antrean moderasi dan contoh listing ditolak, draf.
        $p($darto, 'Lampu belakang dan sein', 'Lampu sein depan Beat Street', 60000, 'bekas_baik', null, 'Sepasang sein dengan bohlam', 'berfungsi_normal',
            [['Beat', 2016, null]], "Sein depan Beat Street, mika bening tidak buram. Bohlam masih menyala dua-duanya.", 'AHM', null, 0, 'menunggu_moderasi', 30);
        $p($sinar, 'Knalpot dan leher knalpot', 'Knalpot standar Aerox 155', 480000, 'bekas_baik',
            'Penyok kecil di cover knalpot bagian bawah.', 'Knalpot lengkap dengan cover dan baut', 'berfungsi_normal',
            [['Aerox 155', 2016, 2020]], "Knalpot bawaan Aerox, dilepas karena pemilik pasang knalpot racing. Suara standar, tidak bocor.", 'Yamaha', null, 0, 'menunggu_moderasi', 6);
        $p($sentosa, 'Velg', 'Velg 15 inci Rush satu set', 1800000, 'bekas_baik',
            'Baret pinggiran di dua velg akibat trotoar.', 'Empat velg tanpa ban', 'berfungsi_normal',
            [['Rush', 2006, 2017], ['Terios', 2006, 2017]], "Velg bawaan Rush TRD. Tidak peyang, sudah dicek di mesin balancing. Baret pinggiran di dua velg.", 'Toyota', null, 0, 'menunggu_moderasi', 2);
        $rejected = $p($sinar, 'Komponen mesin', 'Kruk as Ninja 250', 900000, 'bekas_baik', null, 'Kruk as saja', 'belum_diuji',
            [['Ninja 250', 2008, null]], "Kruk as Ninja 250 copotan, belum dicek ovalnya. Foto diambil dari internet karena barang masih di gudang.", 'Kawasaki', null, 0, 'ditolak');
        $rejected->moderations()->create(['admin_id' => User::where('email', 'admin@contoh.test')->value('id'), 'decision' => 'ditolak', 'reason_code' => 'foto_tidak_asli', 'note' => 'Deskripsi menyebut foto diambil dari internet. Unggah foto barang yang kamu pegang.']);
        $p($darto, 'Komponen mesin', 'Radiator PCX 160', 400000, 'bekas_baik', null, 'Radiator dengan tutup', 'belum_diuji', [['PCX 160', 2021, null]],
            "Draf: masih menunggu dicek kebocoran sebelum diajukan.", 'AHM', null, 0, 'draf');

        // Riwayat pesanan supaya skor kesesuaian dan ulasan punya data.
        $history = [
            [$buyerB, true, 5, 'Baret persis seperti di foto. Langsung pasang, menyala normal.', 40],
            [$buyerC, true, 4, 'Barang oke, pengiriman sehari lebih lama dari perkiraan.', 33],
            [$buyerB, true, 5, null, 26],
            [$buyerC, true, 5, 'Dibungkus rapi pakai kardus dobel.', 19],
            [$buyerB, false, 3, 'Ketebalan kampas ternyata lebih tipis dari tulisan.', 12],
            [$buyerC, true, 4, null, 8],
        ];
        foreach ($history as [$buyer, $conform, $rating, $comment, $daysAgo]) {
            $order = $this->order($buyer, $darto, $sold1, 'selesai', $daysAgo);
            $order->conformity()->create(['is_conform' => $conform, 'reason' => $conform ? null : $comment, 'created_at' => $order->received_at]);
            if (! $conform) {
                $order->conformity->complaint()->create(['status' => 'ditolak', 'decided_by' => User::where('email', 'admin@contoh.test')->value('id'), 'decision_note' => 'Foto lembar kondisi menunjukkan ketebalan yang sama dengan foto pembeli.', 'decided_at' => $order->completed_at]);
            }
            $order->review()->create(['rating' => $rating, 'comment' => $comment, 'created_at' => $order->completed_at, 'updated_at' => $order->completed_at]);
        }

        // Pesanan aktif untuk mencoba tiap langkah alur.
        $this->order($buyerA, $darto, $lampu, 'menunggu_konfirmasi', 0);
        $this->order($buyerA, $sentosa, Product::where('name', 'Filter udara Calya')->first(), 'dikirim', 2);
        $received = $this->order($buyerA, $darto, $sold1, 'diterima', 1);
        $complaintOrder = $this->order($buyerC, $sentosa, Product::where('name', 'Spion kanan Avanza elektrik')->first(), 'bermasalah', 3);
        $c = $complaintOrder->conformity()->create(['is_conform' => false, 'reason' => 'Motor elektrik lipat tidak jalan sama sekali, padahal di lembar kondisi tertulis berfungsi normal.', 'created_at' => $complaintOrder->received_at->copy()->addHour()]);
        $c->complaint()->create(['status' => 'terbuka']);
    }

    private function user(string $name, string $email, string $phone): User
    {
        $user = User::create(['name' => $name, 'email' => $email, 'phone' => $phone, 'password' => config('app.seed_demo_password')]);
        $user->assignRole('pembeli');

        return $user;
    }

    private function store(string $owner, string $email, string $phone, array $data): Store
    {
        $user = $this->user($owner, $email, $phone);
        $user->assignRole('penjual');

        return $user->store()->create($data + ['slug' => Str::slug($data['name']), 'whatsapp' => $phone]);
    }

    private function model(string $name): int
    {
        return VehicleModel::where('name', $name)->value('id');
    }

    private function product(Store $store, string $category, string $name, int $price, string $grade, ?string $defects, string $completeness,
        string $functional, array $compat, string $description, ?string $brand = null, ?string $partNo = null, int $daysAgo = 5,
        string $status = 'tayang', int $hoursWaiting = 0): Product
    {
        $published = Carbon::now()->subDays($daysAgo)->setTime(9 + $daysAgo % 9, 15);
        $product = $store->products()->create([
            'category_id' => Category::where('name', $category)->whereNotNull('parent_id')->value('id'),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'part_brand' => $brand,
            'part_number' => $partNo,
            'description' => $description,
            'price' => $price,
            'stock' => $name === 'Kampas rem depan Vario' ? 3 : 1,
            'condition_grade' => $grade,
            'has_defects' => $defects !== null,
            'defect_notes' => $defects,
            'completeness' => $completeness,
            'functional_status' => $functional,
            'status' => $status,
            'published_at' => $status === 'tayang' ? $published : null,
            'submitted_at' => $status === 'menunggu_moderasi' ? now()->subHours($hoursWaiting) : ($status === 'tayang' ? $published->copy()->subHours(5) : null),
        ]);
        $product->forceFill(['created_at' => $published->copy()->subHours(6), 'updated_at' => $published])->saveQuietly();

        foreach ($compat as [$model, $start, $end]) {
            $product->compatibilities()->create(['vehicle_model_id' => $this->model($model), 'year_start' => $start, 'year_end' => $end]);
        }
        foreach ([['depan', 'Tampak depan'], ['belakang_samping', 'Tampak belakang / samping'], ['detail', 'Close-up detail']] as $i => [$angle, $label]) {
            $path = $this->placeholder($product, $label, $i);
            $product->images()->create(['path' => $path, 'angle' => $angle, 'sort_order' => $i, 'width' => 1200, 'height' => 900]);
        }
        if ($status === 'tayang') {
            $product->moderations()->create(['admin_id' => User::where('email', 'admin@contoh.test')->value('id'), 'decision' => 'disetujui', 'created_at' => $published]);
        }

        return $product;
    }

    /** Membuat pesanan contoh dengan riwayat status yang konsisten. */
    private function order(User $buyer, Store $store, Product $product, string $status, int $daysAgo): Order
    {
        $at = now()->subDays($daysAgo)->subHours(3);
        $checkout = new Checkout([
            'code' => 'CO-'.$at->format('ymd').'-'.Str::upper(Str::random(5)),
            'payment_method' => 'cod',
            'items_total' => $product->price, 'shipping_total' => $store->shipping_fee, 'grand_total' => $product->price + $store->shipping_fee,
            'recipient_name' => $buyer->name, 'recipient_phone' => $buyer->phone,
            'shipping_address' => 'Jl. Contoh Pengiriman No. 5, Kecamatan Contoh, Kota Semarang 50275',
        ]);
        $checkout->buyer()->associate($buyer);
        $checkout->created_at = $at;
        $checkout->save();

        $steps = ['menunggu_konfirmasi', 'diproses', 'dikirim', 'diterima'];
        $reach = match ($status) {
            'menunggu_konfirmasi' => 1, 'diproses' => 2, 'dikirim' => 3, default => 4,
        };
        $order = $checkout->orders()->create([
            'store_id' => $store->id,
            'code' => 'PS-'.$at->format('ymd').'-'.Str::upper(Str::random(5)),
            'status' => $status,
            'payment_status' => in_array($status, ['selesai', 'bermasalah', 'diterima'], true) ? 'cod_diterima' : 'cod_menunggu',
            'items_total' => $product->price, 'shipping_fee' => $store->shipping_fee, 'total' => $product->price + $store->shipping_fee,
            'confirm_deadline_at' => $at->copy()->addHours(24),
            'courier' => $reach >= 3 ? 'JNE REG' : null,
            'tracking_number' => $reach >= 3 ? 'CONTOH'.random_int(100000, 999999) : null,
            'shipped_at' => $reach >= 3 ? $at->copy()->addHours(20) : null,
            'received_at' => $reach >= 4 ? (in_array($status, ['diterima', 'bermasalah']) ? now()->subHours(6) : $at->copy()->addDays(3)) : null,
            'completed_at' => $status === 'selesai' ? $at->copy()->addDays(3)->addHours(2) : null,
        ]);
        $order->forceFill(['created_at' => $at, 'updated_at' => $at])->saveQuietly();
        $order->items()->create([
            'product_id' => $product->id, 'product_name' => $product->name, 'condition_grade' => $product->condition_grade,
            'unit_price' => $product->price, 'quantity' => 1, 'subtotal' => $product->price,
        ]);

        $from = null;
        foreach (array_slice($steps, 0, $reach) as $i => $step) {
            $order->histories()->create([
                'from_status' => $from, 'to_status' => $step,
                'actor_role' => $i === 0 || $step === 'diterima' ? 'pembeli' : 'penjual',
                'actor_id' => $i === 0 || $step === 'diterima' ? $buyer->id : $store->user_id,
                'note' => match ($step) {
                    'menunggu_konfirmasi' => 'Checkout COD dibuat',
                    'diproses' => 'Penjual mengonfirmasi pesanan',
                    'dikirim' => 'Dikirim lewat JNE REG, resi '.$order->tracking_number,
                    default => 'Pembeli menandai barang sudah diterima',
                },
                // Waktu riwayat mengikuti waktu kirim dan terima yang sebenarnya, tidak pernah melewati sekarang.
                'created_at' => match ($step) {
                    'dikirim' => $order->shipped_at,
                    'diterima' => $order->received_at,
                    default => $at->copy()->addHours($i === 0 ? 0 : 4),
                },
            ]);
            $from = $step;
        }
        if (in_array($status, ['selesai', 'bermasalah'], true)) {
            $order->histories()->create(['from_status' => 'diterima', 'to_status' => $status, 'actor_role' => 'pembeli', 'actor_id' => $buyer->id,
                'note' => $status === 'selesai' ? 'Pembeli menjawab kesesuaian' : 'Pembeli: barang tidak sesuai deskripsi. Laporan dibuka untuk admin',
                'created_at' => $order->completed_at ?? $order->received_at->copy()->addHour()]);
        }

        return $order;
    }

    /** Gambar penanda 1200x900 bertuliskan nama barang dan sisi foto. Jujur sebagai contoh, bukan foto asli. */
    private function placeholder(Product $product, string $angle, int $variant): string
    {
        $img = imagecreatetruecolor(1200, 900);
        $tones = [[231, 227, 218], [224, 220, 210], [236, 233, 226]];
        [$r, $g, $b] = $tones[$variant];
        imagefill($img, 0, 0, imagecolorallocate($img, $r, $g, $b));
        $ink = imagecolorallocate($img, 28, 29, 31);
        $graphite = imagecolorallocate($img, 91, 95, 102);


        $font = collect(['C:/Windows/Fonts/segoeuib.ttf', 'C:/Windows/Fonts/arialbd.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'])->first(fn ($f) => is_file($f));
        $regular = collect(['C:/Windows/Fonts/segoeui.ttf', 'C:/Windows/Fonts/arial.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'])->first(fn ($f) => is_file($f));
        if ($font && $regular) {
            $this->centered($img, $font, 46, 450, Str::limit($product->name, 34), $ink);
            $this->centered($img, $regular, 30, 520, $angle, $graphite);
        } else {
            imagestring($img, 5, 420, 420, $product->name, $ink);
        }

        ob_start();
        imagejpeg($img, null, 82);
        $path = 'barang/'.$product->id.'/contoh-'.$variant.'.jpg';
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }

    private function centered($img, string $font, int $size, int $y, string $text, int $color): void
    {
        $box = imagettfbbox($size, 0, $font, $text);
        $x = (int) ((1200 - ($box[2] - $box[0])) / 2);
        imagettftext($img, $size, 0, $x, $y, $color, $font, $text);
    }

}
