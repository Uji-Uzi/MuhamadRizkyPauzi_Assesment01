<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController ;

Route::get('/sensor', [SensorController ::Class, 'sensor']);
Route::post('/hasilSensor',[SensorController ::Class, 'hasilSensor']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return 'Kabupaten Bandung sering mengalami banjir akibat curah hujan Anggi dan sistem drainase
yang kurang opAmal. Pemerintah daerah sedang mengembangkan proyek SmartFlood
Bandung, yaitu sistem IoT terintegrasi Smart City untuk memantau Anggi muka air, curah
hujan, dan kelembapan tanah di beberapa AAk rawan banjir. Anda sebagai pengembang web
diminta membuat antarmuka web Laravel sebagai simulasi sistem monitoring tersebut.
Aplikasi ini akan menampilkan data sensor IoT, menganalisis Angkat risiko banjir, dan
menampilkan informasi kondisi wilayah dalam format sederhana';
});

Route::get('/home', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/home', function () {
    return view('home');
});
