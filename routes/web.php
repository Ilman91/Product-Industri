<?php


use App\Http\Controllers\PostsController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RelasiController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MuridController;
use App\Models\Hobi;
use App\Models\Siswa;
use App\Models\Biodata;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'Selamat datang di About';
});

Route::get('/profile', function () {
    return 'Selamat datang di Profil';
});



Route::get('/hitung/{angka1}/{angka2}', function ($angka1, $angka2) {
    $jumlah = $angka1 + $angka2;
    return "Bilangan1: $angka1<br>
            Bilangan2: $angka2<br>
            Hasil: $jumlah";
});

Route::get('/persegi/{sisi}', function ($sisi) {
    $luas = $sisi * $sisi;
    return "Sisi: $sisi<br>
            Luas Persegi: $luas";
});

Route::get('/persegipanjang/{panjang}/{lebar}', function ($panjang, $lebar) {
    $luas = $panjang * $lebar;
    return "Panjang: $panjang<br>
            Lebar: $lebar<br>
            Luas Persegi Panjang: $luas";
});

Route::get('/segitiga/{alas}/{tinggi}', function ($alas, $tinggi) {
    $luas = 0.5 * $alas * $tinggi;
    return "Alas: $alas<br>
            Tinggi: $tinggi<br>
            Luas Segitiga: $luas";
});

Route::get('/lingkaran/{jari_jari}', function ($jari_jari) {
    $luas = 3.14 * $jari_jari * $jari_jari;
    return "Jari-jari: $jari_jari<br>
            Luas Lingkaran: $luas";
});

Route::get('/coffee/{namaPemesan}/{nomorTelepon}/{tanggalBeli}/{jenis}/{menu}/{jumlah}', function ($namaPemesan, $nomorTelepon, $tanggalBeli, $jenis, $menu, $jumlah) {
    $harga = 0;
    if ($jenis == "Minuman") {
        if ($menu == "Espresso") {
            $harga = 15000;
        } elseif ($menu == "Cappuccino") {
            $harga = 20000;
        } elseif ($menu == "Latte") {
            $harga = 25000;
        } elseif ($menu == "Mocha") {
            $harga = 30000;
        } else {
            $menu = "Tidak Ditemukan";
            $harga = 0;
        }
    } elseif ($jenis == "Makanan") {
        if ($menu == "Pancake") {
            $harga = 20000;
        } elseif ($menu == "Waffle") {
            $harga = 25000;
        } elseif ($menu == "Croissant") {
            $harga = 15000;
        } elseif ($menu == "Muffin") {
            $harga = 10000;
        } else {
            $menu = "Tidak Ditemukan";
            $harga = 0;
        }
    }
    $total = $harga * $jumlah;
    if ($total > 50000) {
        $diskon = 0.1;
        $totaldiskon = $total * $diskon;
    } else {
        $totaldiskon = 0;
    }
    $totalbayar = $total - $totaldiskon;
    return "<h2>Selamat datang di Assalaam Coffee</h2>
            Nama Pemesan: $namaPemesan<br>
            Nomor Telepon: $nomorTelepon<br>
            Tanggal Beli: $tanggalBeli<br>
            Jenis: $jenis<br>
            Menu: $menu<br>
            Harga: $harga<br>
            Jumlah: $jumlah<hr>

            Total: $total<br>
            Diskon 10%: $totaldiskon<br>
            Total Bayar: $totalbayar<br>
            ";
});

//route view
Route::get('halaman1', function () {
    $siswa = ['Ilman', 'Alya', 'Budi', 'Citra', 'Dewi'];
    return view('tampil', ['siswa' => $siswa], compact('siswa'));
}); 

Route::get('halaman2', function () {
    $hobi = ['Membaca', 'Menulis', 'Berenang', 'Bersepeda', 'Traveling'];
    return view('tampil2', ['hobi' => $hobi], compact('hobi'));
}); 

Route::get('halaman3', function () {
    $makanan = ['Nasi Goreng', 'Mie Ayam', 'Sate', 'Gado-Gado', 'Rendang'];
    return view('tampil3', ['makanan' => $makanan], compact('makanan'));
});

// Route::get('post', [PostsController::class, 'tampil']);

Route::get('siswa', function () {
    $siswa = Siswa::all();
    return view('halaman-siswa', compact('siswa'));
});

Route::get('biodata', [BiodataController::class, 'tampil']);

//Route::get('biodata', function () {
    //$biodata = Biodata::all();
    //$biodata = new Biodata;
    //$biodata->nama = "Jamaludin";
    //$biodata->jenis_kelamin = "Laki-laki";
    //$biodata->tanggal_lahir = "2010-01-01";
    //$biodata->tempat_lahir = "Bandung";
    //$biodata->agama = "Islam";
    //$biodata->alamat = "Jl. Merdeka No. 123, Bandung";
    //$biodata->telepon = "0812345678199";
    //$biodata->email = "jamaludin@example.com";
    //$biodata->save();
    //return $biodata;
    //return view('halaman-biodata', compact('biodata'));
//});

//Route::get('post', function () {
    //menampilkan data tertentu
    //return Post::find(1);

    //menampilkan semua data
    //$post = Post::all();
    //return view('halaman-post', compact('post'));

    //menambah data
    //$post = Post::find(1);
    //$post->content = "Belajar dengan giat";
    //$post->save();
    //return $post;

    //menghapus data
    //$post = Post::find(1);
    //$post->delete();
    //return $post;

    //menambah data baru
    //$post = new Post;
    //$post->title = "Judul Revisi Keempat";
    //$post->content = "Isi Konten Revisi Keempat";
    //$post->save();
    //return $post;
//});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index']);
Route::get('/product/add', [ProductController::class, 'store']);
Route::get('/product/update', [ProductController::class, 'update']);
Route::get('/product/delete', [ProductController::class, 'destroy']);

//Route::get('/products', [ProductController::class, 'index'])->name('products.index');
//Route::post('/products', [ProductController::class, 'store'])->name('products.store');
//Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
//Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::resource('post', PostsController::class);
Route::resource('biodata', BiodataController::class);
Route::resource('pengguna', PenggunaController::class);
Route::resource('telepon', App\Http\Controllers\TeleponController::class);

//
Route::get('/one-to-one', [App\Http\Controllers\RelasiController::class, 'oneToOne']);
use App\Models\Wali;

Route::get('/wali-ke-mahasiswa', function () {
    $wali = Wali::with('mahasiswa')->first();
    return "{$wali->nama} adalah wali dari {$wali->mahasiswa->nama}";
});

//
Route::get('/one-to-many', [App\Http\Controllers\RelasiController::class, 'oneToMany']);
use App\Models\Mahasiswa;

Route::get('/mahasiswa-ke-dosen', function () {
    $mhs = Mahasiswa::where('nim', 'M001')->first();
    return "{$mhs->nama} dibimbing oleh {$mhs->dosen->nama}";
});

//
Route::get('/many-to-many', [RelasiController::class, 'manyToMany']);
Route::get('/hobi/bola', function () {
    $hobi = Hobi::where('nama_hobi', 'Bermain Bola')->first();
    foreach ($hobi->mahasiswas as $mhs) {
        echo $mhs->nama . '<br>';
    }
});
Route::get('eloquent', [RelasiController::class, 'eloquent']);

Route::resource('kelas', KelasController::class);
Route::resource('murid', MuridController::class);


use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PembeliController;

Route::resource('barang', BarangController::class);
Route::resource('pembeli', PembeliController::class);
Route::resource('transaksi', TransaksiController::class);