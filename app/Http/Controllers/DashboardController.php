<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Pengajuan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function indexAdmin()
    {
        return view('admin.dashboard')
            ->with('latestUserList', User::with('role')->latest()->take(5)->get())
            ->with('totalNewUser', User::whereYear('created_at', date('Y'))->count())
            ->with('totalUser', User::count())
            ->with('totalMajor', MataKuliah::count());
    }

    public function indexMo()
    {
        $jurusan = Auth::user()->id_jurusan;

        $letters = Pengajuan::join('user', 'pengajuan_surat.nrp', '=', 'user.nik')
            ->where('user.id_jurusan', $jurusan)
            ->select('pengajuan_surat.status', 'pengajuan_surat.jenis_surat')
            ->get();

        return view('mo.dashboard')
            ->with('totalStudent', User::where('id_role', 4)->where('id_jurusan', $jurusan)->count())
            ->with('totalMataKuliah', MataKuliah::where('id_jurusan', $jurusan)->count())
            ->with('totalLetter', $letters->where('status', 'Disetujui')->count())
            ->with('totalLetterMA', $letters->where('jenis_surat', 'Surat Keterangan Mahasiswa Aktif')->count())
            ->with('totalLetterKL', $letters->where('jenis_surat', 'Surat Keterangan Lulus')->count())
            ->with('totalLetterTMK', $letters->where('jenis_surat', 'Surat Pengantar Tugas MK')->count())
            ->with('totalLetterHS', $letters->where('jenis_surat', 'Laporan Hasil Studi')->count())
            ->with('latestLetterList', Pengajuan::with('mahasiswa')
                ->whereHas('mahasiswa', function ($query) use ($jurusan) {
                    $query->where('id_jurusan', $jurusan);
                })
                ->latest('tanggal_persetujuan')
                ->take(5)
                ->get())
            ->with('latestStudentList', User::where('id_jurusan', $jurusan)
                ->where('id_role', 4)
                ->latest()
                ->take(5)
                ->get());
    }

    public function indexKaprodi()
    {
        $jurusan = Auth::user()->id_jurusan;
        $currentYear = (int) date('Y');

        $letters = Pengajuan::join('user', 'pengajuan_surat.nrp', '=', 'user.nik')
            ->where('user.id_jurusan', $jurusan)
            ->select('pengajuan_surat.status', 'pengajuan_surat.jenis_surat', 'pengajuan_surat.tanggal_pengajuan')
            ->get();

        $monthly = array_fill(1, 12, 0);
        foreach ($letters as $letter) {
            if (! empty($letter->tanggal_pengajuan)) {
                $date = Carbon::parse($letter->tanggal_pengajuan);
                if ($date->year === $currentYear) {
                    $monthly[$date->month]++;
                }
            }
        }

        return view('kaprodi.dashboard')
            ->with('totalSuratMenunggu', $letters->where('status', 'Menunggu Persetujuan')->count())
            ->with('totalSuratDisetujui', $letters->where('status', 'Disetujui')->count())
            ->with('totalSuratDitolak', $letters->where('status', 'Ditolak')->count())
            ->with('totalLetterMA', $letters->where('jenis_surat', 'Surat Keterangan Mahasiswa Aktif')->count())
            ->with('totalLetterKL', $letters->where('jenis_surat', 'Surat Keterangan Lulus')->count())
            ->with('totalLetterTMK', $letters->where('jenis_surat', 'Surat Pengantar Tugas MK')->count())
            ->with('totalLetterHS', $letters->where('jenis_surat', 'Laporan Hasil Studi')->count())
            ->with('totalSuratJan', $monthly[1])
            ->with('totalSuratFeb', $monthly[2])
            ->with('totalSuratMar', $monthly[3])
            ->with('totalSuratApr', $monthly[4])
            ->with('totalSuratMay', $monthly[5])
            ->with('totalSuratJun', $monthly[6])
            ->with('totalSuratJul', $monthly[7])
            ->with('totalSuratAug', $monthly[8])
            ->with('totalSuratSep', $monthly[9])
            ->with('totalSuratOkt', $monthly[10])
            ->with('totalSuratNov', $monthly[11])
            ->with('totalSuratDes', $monthly[12])
            ->with('latestLetterList', Pengajuan::with('mahasiswa')
                ->whereHas('mahasiswa', function ($query) use ($jurusan) {
                    $query->where('id_jurusan', $jurusan);
                })
                ->latest('tanggal_pengajuan')
                ->take(5)
                ->get());
    }
}
