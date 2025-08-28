<?php
namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelanggaranController extends Controller
{
    /**
     * Menampilkan halaman rekapitulasi dengan data yang sudah ada.
     */
    public function index()
    {
        // Ambil semua data pelanggaran, urut dari terbaru
        $semuaPelanggaran = Pelanggaran::orderBy('tanggal', 'desc')->get();

        // Kelompokkan pelanggaran berdasarkan siswa (nama, jenjang, kelas)
        $dataDikelompokkan = $semuaPelanggaran->groupBy(function ($item) {
            return $item['nama_siswa'] . '-' . $item['jenjang'] . '-' . $item['kelas'];
        });

        // Proses data untuk dihitung total skor dan dikirim ke view
        $rekapData = [];
        foreach ($dataDikelompokkan as $group) {
            $siswa = $group->first(); // Ambil data siswa dari entri pertama
            $totalSkor = $group->sum('skor');
            $tanggalTerakhir = $group->max('tanggal'); // <-- tambahkan tanggal terakhir

            $rekapData[] = [
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->jenjang . ' ' . $siswa->kelas,
                'pelanggaran' => $group->pluck('jenis_pelanggaran')->all(),
                'total_skor' => $totalSkor,
                'tanggal' => $tanggalTerakhir, // <-- kolom tanggal sudah tersedia
            ];
        }

        return view('rekapitulasi', ['rekapData' => $rekapData]);
    }


    /**
     * API untuk menyimpan data pelanggaran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'jenjang' => 'required|string|max:10',
            'kelas' => 'required|string|max:10',
            'tanggal' => 'required|date',
            'kategori_pelanggaran' => 'required|string|max:255',
            'jenis_pelanggaran' => 'required|string',
            'skor' => 'required|integer',
        ]);

        $pelanggaran = Pelanggaran::create($validated);

        return response()->json([
            'message' => 'Pelanggaran berhasil dicatat!',
            'data' => $pelanggaran
        ], 201);
    }

}