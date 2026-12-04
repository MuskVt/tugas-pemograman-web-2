<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $kategori = $request->kategori;

        $produks = Produk::query()
            // Pencarian berdasarkan nama atau ID produk
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_produk', 'like', "%{$search}%")
                            ->orWhere('kode_produk', 'like', "%{$search}%");
                });
            })

            // Filter berdasarkan kategori
            ->when($kategori, function ($query, $kategori) {
                $query->where('kategori', $kategori);
            })

            // Urutkan dan pagination
            ->orderBy('kode_produk', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('produk.index', [
            'title' => 'Produk',
            'produks' => $produks,

            // Mengambil daftar kategori untuk dropdown
            'kategoris' => Produk::select('kategori')
                ->distinct()
                ->orderBy('kategori', 'asc')
                ->pluck('kategori'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produk.create', ['title' => 'Create Product']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // tempat untuk memvalidasi data dari tombol create tadi
        // dd($request->all());
        $validated = $request->validate([
            'nama_produk' => 'required|max:25',
            'kode_produk' => 'required|regex:/^P[0-9]{3}$/', // cara bacanya /../ <ini awal dan akhir pola | [0-9] < nilai yang   bisa di isi | {3} = max nilai yang di isi/ pengulangan| $ = akhiri text
            'kategori' => ['required', 'in:Makanan,Minuman,Perawatan Tubuh,Bahan Pokok,'],
            'harga' => 'required|numeric|min:1',
        ],  [

            // pesan pesan pada tabel jika tidak memenuhi persyararan/validasi

            // pesan nama produk
            'nama_produk.required' => 'Nama Produk tidak boleh kosong',
            'nama_produk.max' => 'Nama Produk tidak boleh lebih dari :max karakter',
            
            // pesan ID Produk
            'kode_produk.required' => 'ID Produk tidak boleh kosong',
            'kode_produk.regex' => 'ID Produk wajib diawali huruf P dan diikuti 3 angka',
            
            // pesan kategori
            'kategori.required' => ' harus diisi',
            'kategori.in'  => 'Pilihan Invalid',

            // pesan Harga Produk
            'harga.required' => 'Harga Produk tidak boleh kosong',
            'harga.digits' => 'Harga Produk wajib :digits digit',
            'harga.numeric' => 'Harga Produk wajib angka',

            ]);
            
            // saat berhasil akan diubah dan dibawa kembali ke index
            Produk::create($validated);
            return to_route('produk.index')->withSuccess('Data Produk Berhasil Ditambahkan');
            
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
    $produk->load('produksis'); // agar produksi bisa di baca produk

        return view('produk.show', [
            'title' => 'Produk ' . $produk->nama_produk, // Mengambil nama produk dari objek $produk sementara titik penghubunfnya
            'produk' => $produk,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        return view('produk.edit', [
            'title' => 'Edit Produk',
            'produk' =>$produk,
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {

        // tempat untuk memvalidasi data dari tombol create tadi
        // dd($request->all());
        $validated = $request->validate([
            'nama_produk' => 'required|max:25',
            'kode_produk' => 'required|regex:/^P[0-9]{3}$/',
            'kategori' => ['required', 'in:Makanan,Minuman,Perawatan Tubuh,Bahan Pokok,'],
            'harga' => 'required|numeric|min:1',
        ],  [

            // pesan pesan pada tabel jika tidak memenuhi persyararan/validasi

            // pesan Nama Produk
            'nama_produk.required' => 'Nama Produk tidak boleh kosong',
            'nama_produk.max' => 'Nama Produk tidak boleh lebih dari :max karakter',
            
            // pesan ID Produk
            'kode_produk.required' => 'ID Produk tidak boleh kosong',
            'kode_produk.regex' => 'ID Produk wajib diawali huruf P dan diikuti 3 angka',
            
            // pesan Kategori
            'kategori.required' => ' harus diisi',
            'kategori.in'  => 'Pilihan Invalid',

            // pesan Harga Produk
            'harga.required' => 'Harga Produk tidak boleh kosong',
            'harga.digits' => 'Harga Produk wajib :digits digit',
            'harga.numeric' => 'Harga Produk wajib angka',


            ]   
    );
            
    $produk->update($validated);

    // saat berhasil akan diubah dan dibawa kembali ke index
    return to_route('produk.index')->withSuccess('Data Produk Berhasil Diubah');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        // saat berhasil akan diubah dan dibawa kembali ke index
        return to_route('produk.index')->withSuccess('Data Produk Telah Dihapus');
    }
}
