<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Produksi;
use Illuminate\Http\Request;



class ProduksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $kode_produk = $request->kode_produk;
        $produksis = Produksi::with('produk')

            // Pencarian berdasarkan ID Produksi
            ->when($search, function ($query, $search) {
                $query->where('kode_produksi', 'like', "%{$search}%");
            })

            // Filter berdasarkan ID Produk
                    ->when($kode_produk, function ($query, $kode_produk) {
                        $query->where('kode_produk', $kode_produk);
                    })

            // Urutkan dan pagination
            ->latest()->paginate(15)->withQueryString();

        return view('produksi.index', [
            'title' => 'Data Produksi',
            'produksis' => $produksis,

            // Mengambil daftar ID Produk untuk dropdown
            'produks' => Produk::orderBy('kode_produk', 'asc')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Data Produksi';
        $produks = Produk::all();

        return view('produksi.create', compact('title', 'produks'));
        //return view('produksi.create', ['title' => 'Create production report']);
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    // Validasi data produksi
    $validated = $request->validate([
            'kode_produksi' => 'required|regex:/^#[0-9]{5}$/',

            'tanggal_produksi' => 'required|date',
            'jumlah_produksi' => 'required|integer|min:1',
            'shift' => 'required|in:Pagi,Siang,Malam',
            'status' => 'required|in:Direncanakan,Sedang Berlangsung,Selesai',
            'catatan_produksi' => 'required|in:Produksi berjalan normal,Terdapat keterlambatan produksi,Mesin sedang dalam perawatan (maintenance)',
            'kode_produk' => 'required|exists:produks,kode_produk',
        ], [

            // Pesan ID Produksi
            'kode_produksi.required' => 'ID Produksi tidak boleh kosong',
            'kode_produksi.max' => 'ID Produksi maksimal 6 karakter',
            'kode_produksi.unique' => 'ID Produksi sudah digunakan',

            // Pesan Tanggal Produksi
            'tanggal_produksi.required' => 'Tanggal Produksi tidak boleh kosong',
            'tanggal_produksi.date' => 'Format tanggal tidak valid',

            // Pesan Jumlah Produksi
            'jumlah_produksi.required' => 'Jumlah Produksi tidak boleh kosong',
            'jumlah_produksi.integer' => 'Jumlah Produksi wajib berupa angka bulat',
            'jumlah_produksi.min' => 'Jumlah Produksi minimal 1',

            // Pesan Shift
            'shift.required' => 'Shift Produksi harus dipilih',
            'shift.in' => 'Pilihan Shift tidak valid',

            // Pesan Status
            'status.required' => 'Status Produksi harus dipilih',
            'status.in' => 'Pilihan Status tidak valid',

            // Pesan Catatan
            'catatan_produksi.required' => 'Status Produksi harus dipilih',
            'catatan_produksi.in' => 'Pilihan Status tidak valid',

            // Pesan ID Produk
            'kode_produk.required' => 'Produk harus dipilih',
            'kode_produk.exists' => 'Produk yang dipilih tidak ditemukan',

        ]);

        // Menyimpan data produksi
        Produksi::create($validated);

        // Kembali ke halaman index
        return to_route('produksi.index')
            ->withSuccess('Data Produksi Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produksi $produksi)
    {
        $produksi->load('produk');

        return view('produksi.show', [
            'title' => 'Produksi ' . $produksi->produk->nama_produk, // agar bisa di baca
            'produksi' => $produksi,
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produksi $produksi)
    {
        // routing edit
        $title = 'Edit Data Produksi';
        $produks = Produk::all();

        return view('produksi.edit', compact('title', 'produksi', 'produks')); //compact() adalah fungsi bawaan PHP yang digunakan untuk menggabungkan beberapa variabel menjadi satu array berdasarkan nama variabelnya.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produksi $produksi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produksi $produksi)
    {
    $produksi->delete(); // ya delete ?

    return to_route('produksi.index')
        ->withSuccess('Data Produksi Berhasil Dihapus');
    }
}
