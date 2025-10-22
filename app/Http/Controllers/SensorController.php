<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function sensor()
    {
        return view('sensor');
    }

    public function prosesData(Request $request)
    {
        $ketinggianAir = $request->input('ketinggianAir');
        $curahHujan = $request->input('curahHujan');
        $kelembapanTanah = $request->input('kelembapanTanah');
        $lokasi = $request->input('lokasi');

        return view('hasilSensor', compact('ketinggianAir', 'curahHujan', 'kelembapanTanah', 'lokasi'));

    }
}
