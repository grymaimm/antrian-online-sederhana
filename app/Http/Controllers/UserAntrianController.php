<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAntrianController extends Controller
{
    public function index()
    {
        return view('antrian');
    }

    public function ambil()
    {
        return DB::transaction(function () {

            $today = Carbon::today()->toDateString();

            $last = Antrian::whereDate('tanggal', $today)
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$last) {
                $nomor = 'B-001';
            } else {
                $num = intval(substr($last->nomor_antrian, 2)) + 1;
                $nomor = 'B-' . str_pad($num, 3, '0', STR_PAD_LEFT);
            }

            Antrian::create([
                'nomor_antrian' => $nomor,
                'tanggal' => $today,
                'status' => 'menunggu'
            ]);

            return redirect('/')
                ->with('success', "Nomor Antrian Anda: $nomor");
        });
    }
}
