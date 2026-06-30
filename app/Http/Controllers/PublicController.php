<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workshop;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PublicController extends Controller
{
    /**
     * Data statis daftar proyek. Disimpan di sini karena belum punya tabel database sendiri.
     * Tiap proyek punya 'slug' unik yang dipakai di URL detail.
     */
    private function projectList(): array
    {
        return [
            [
                'slug'        => 'eco-products-catalog',
                'kategori'    => 'Web Application',
                'kategori_warna' => 'emerald',
                'judul'       => 'Eco Products Catalog',
                'deskripsi'   => 'Sistem katalog berbasis web yang dirancang khusus untuk mempromosikan produk ramah lingkungan secara interaktif lengkap dengan manajemen aset gambar dinamis.',
                'deskripsi_lengkap' => 'Eco Products Catalog adalah platform katalog produk ramah lingkungan yang memungkinkan pengelola toko menampilkan koleksi produk secara interaktif. Sistem ini dilengkapi manajemen aset gambar dinamis, sehingga admin dapat mengunggah, mengganti, dan mengatur galeri produk tanpa perlu menyentuh kode. Fokus utama proyek ini adalah pengalaman pengguna yang ringan, cepat, dan ramah perangkat mobile.',
                'gambar'      => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80',
                'tech'        => ['Laravel', 'MySQL', 'Tailwind CSS'],
                'fitur'       => [
                    'Manajemen katalog produk dengan kategori dinamis',
                    'Upload dan pengelolaan galeri gambar produk',
                    'Pencarian dan filter produk berbasis tag',
                    'Tampilan responsif untuk desktop dan mobile',
                ],
            ],
            [
                'slug'        => 'hardware-peripherals-shop',
                'kategori'    => 'E-Commerce',
                'kategori_warna' => 'blue',
                'judul'       => 'Hardware & Peripherals Shop',
                'deskripsi'   => 'Platform toko online ritel perangkat keras komputer yang terintegrasi dengan analisis manajemen stok produk seperti mouse, keyboard, dan komponen PC.',
                'deskripsi_lengkap' => 'Hardware & Peripherals Shop adalah platform e-commerce yang berfokus pada penjualan perangkat keras komputer. Sistem ini terintegrasi dengan modul manajemen stok otomatis, sehingga jumlah barang selalu akurat setiap kali ada transaksi. Proses pembayaran ditangani melalui integrasi Midtrans API, memudahkan pelanggan bertransaksi dengan berbagai metode pembayaran.',
                'gambar'      => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'tech'        => ['PHP Native', 'Bootstrap 5', 'Midtrans API'],
                'fitur'       => [
                    'Manajemen stok produk otomatis',
                    'Integrasi pembayaran online via Midtrans',
                    'Riwayat transaksi dan invoice pelanggan',
                    'Dashboard admin untuk monitoring penjualan',
                ],
            ],
            [
                'slug'        => 'it-workshop-management',
                'kategori'    => 'System Network',
                'kategori_warna' => 'purple',
                'judul'       => 'IT Workshop Management',
                'deskripsi'   => 'Aplikasi backend manajemen absensi, sertifikat, dan pendataan pembicara secara otomatis untuk event seminar teknologi berskala regional.',
                'deskripsi_lengkap' => 'IT Workshop Management adalah aplikasi backend yang dirancang untuk mengelola seluruh kebutuhan administrasi event workshop teknologi, mulai dari pendataan pembicara, absensi peserta, hingga penerbitan sertifikat otomatis. Aplikasi ini juga menjadi dasar dari halaman publik Workshop IT yang sedang kamu lihat sekarang.',
                'gambar'      => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80',
                'tech'        => ['Laravel 11', 'SQLite', 'Alpine.js'],
                'fitur'       => [
                    'Manajemen data workshop dan pembicara',
                    'Pencatatan absensi peserta secara digital',
                    'Penerbitan sertifikat otomatis dalam format PDF',
                    'Panel admin dengan autentikasi login',
                ],
            ],
        ];
    }

    /**
     * Menampilkan halaman beranda utama (Frontend Index)
     */
    public function index()
    {
        // Mengambil semua data workshop dari database untuk disalurkan ke frontend
        $workshops = Workshop::all(); 
        
        return view('frontend.index', compact('workshops'));
    }

    /**
     * Halaman Fitur Navbar: Experience
     */
    public function experience()
    {
        return view('frontend.experience');
    }

    /**
     * Halaman Fitur Navbar: Projects
     */
    public function projects()
    {
        $projects = $this->projectList();

        return view('frontend.projects', compact('projects'));
    }

    /**
     * Halaman Detail Satu Proyek (berdasarkan slug)
     */
    public function projectDetail($slug)
    {
        $project = collect($this->projectList())->firstWhere('slug', $slug);

        abort_if(!$project, Response::HTTP_NOT_FOUND);

        return view('frontend.project-detail', compact('project'));
    }

    /**
     * Halaman Fitur Navbar: About
     */
    public function about()
    {
        return view('frontend.about');
    }

    /**
     * Halaman Fitur Navbar: Contact
     */
    public function contact()
    {
        return view('frontend.contact');
    }

    /**
     * Menampilkan halaman detail satu workshop (tema, pembicara, lokasi, tanggal, penyelenggara)
     */
    public function showWorkshop($id_workshop)
    {
        $workshop = Workshop::findOrFail($id_workshop);

        return view('frontend.workshop-detail', compact('workshop'));
    }
}