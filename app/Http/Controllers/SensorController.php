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

        switch($lokasi) {
            case '1';
            return "Dayeuhkolot";
            break;

            case '2';
            return "Baleendah";
            break;

            case '3';
            return "Majalaya";
            break;

            default:
        }
        return view('hasilSensor', compact('ketinggianAir', 'curahHujan', 'kelembapanTanah', 'lokasi'));
    }
}
