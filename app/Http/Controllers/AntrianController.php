<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    // public function index()
    // {
    //     $queues = Antrian::orderBy('nomor_antrian')->get();
    //     return view('admin.dashboard', compact('queues'));
    // }

    // public function next()
    // {
    //     Antrian::where('status', 'dipanggil')->update(['status' => 'selesai']);

    //     Antrian::where('status', 'menunggu')
    //         ->orderBy('nomor_antrian')
    //         ->first()
    //         ?->update(['status' => 'dipanggil']);

    //     return back();
    // }

    // public function prev()
    // {
    //     $last = Antrian::where('status', 'selesai')->latest()->first();
    //     if ($last) {
    //         $last->update(['status' => 'dipanggil']);
    //     }
    //     return back();
    // }

    // public function index()
    // {
    //     return view('admin.dashboard');
    // }

    // // TAMBAH ANTRIAN (TIDAK TERBATAS)
    // public function tambah()
    // {
    //     $lastNumber = Antrian::max('nomor_antrian');

    //     Antrian::create([
    //         'nomor_antrian' => $lastNumber ? $lastNumber + 1 : 1,
    //         'status' => 'menunggu'
    //     ]);

    //     return back();
    // }

    // // NEXT ANTRIAN
    // public function next()
    // {
    //     Antrian::where('status', 'dipanggil')
    //         ->update(['status' => 'selesai']);

    //     $next = Antrian::where('status', 'menunggu')
    //         ->orderBy('nomor_antrian')
    //         ->first();

    //     if ($next) {
    //         $next->update(['status' => 'dipanggil']);
    //     }

    //     return back();
    // }

    // // PREV ANTRIAN
    // public function prev()
    // {
    //     $prev = Antrian::where('status', 'selesai')
    //         ->orderBy('updated_at', 'desc')
    //         ->first();

    //     if ($prev) {
    //         Antrian::where('status', 'dipanggil')
    //             ->update(['status' => 'menunggu']);

    //         $prev->update(['status' => 'dipanggil']);
    //     }

    //     return back();
    // }

    // public function index()
    // {
    //     return view('admin.dashboard', [
    //         'current' => Antrian::where('status', 'dipanggil')->first(),
    //         'list' => Antrian::orderBy('id')->get()
    //     ]);
    // }

    // private function generateNomor()
    // {
    //     $last = Antrian::orderBy('id', 'desc')->first();

    //     if (!$last) {
    //         return 'B-001';
    //     }

    //     $number = intval(substr($last->nomor_antrian, 2)) + 1;
    //     return 'B-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    // }

    // public function next()
    // {
    //     Antrian::where('status', 'dipanggil')
    //         ->update(['status' => 'selesai']);

    //     Antrian::where('status', 'menunggu')
    //         ->orderBy('id')
    //         ->first()
    //         ?->update(['status' => 'dipanggil']);

    //     return back();
    // }

    // public function prev()
    // {
    //     $current = Antrian::where('status', 'dipanggil')->first();
    //     if ($current) {
    //         $prev = Antrian::where('id', '<', $current->id)
    //             ->orderBy('id', 'desc')
    //             ->first();

    //         if ($prev) {
    //             $current->update(['status' => 'menunggu']);
    //             $prev->update(['status' => 'dipanggil']);
    //         }
    //     }
    //     return back();
    // }

    // // TAMBAH ANTRIAN BARU
    // public function create()
    // {
    //     Antrian::create([
    //         'nomor_antrian' => $this->generateNomor()
    //     ]);

    //     return back();
    // }



    public function index()
    {
        $today = Carbon::today()->toDateString();

        return view('admin.dashboard', [
            'current' => Antrian::where('tanggal', $today)
                ->where('status', 'dipanggil')
                ->first(),
            'list' => Antrian::where('tanggal', $today)
                ->orderBy('id')
                ->get()
        ]);
    }

public function clear()
{
    Antrian::truncate();

    return redirect('/admin/dashboard')
        ->with('success', 'Semua antrian berhasil dikosongkan');
}

    public function next()
    {
        $today = Carbon::today()->toDateString();

        Antrian::where('tanggal', $today)
            ->where('status', 'dipanggil')
            ->update(['status' => 'selesai']);

        Antrian::where('tanggal', $today)
            ->where('status', 'menunggu')
            ->orderBy('id')
            ->first()
            ?->update(['status' => 'dipanggil']);

        return back();
    }

    public function prev()
    {
        $today = Carbon::today()->toDateString();

        $current = Antrian::where('tanggal', $today)
            ->where('status', 'dipanggil')
            ->first();

        if ($current) {
            $prev = Antrian::where('tanggal', $today)
                ->where('id', '<', $current->id)
                ->orderBy('id', 'desc')
                ->first();

            if ($prev) {
                $current->update(['status' => 'menunggu']);
                $prev->update(['status' => 'dipanggil']);
            }
        }

        return back();
    }
}
