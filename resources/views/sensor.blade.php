<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sensor</title>
</head>

<body>
    <h2>Masukkan Data</h2>
    <form action="/hasilSensor" method="post">
        @csrf
        <label for="lokasi">Pilih Lokasi</label>
        <select name="lokasi" id="lokasi">
            <option value="1">Dayeuhkolot</option>
            <option value="2">Baleendah</option>
            <option value="3">Majalaya</option>
        </select>
        <br>
        <label for="ketinggianAir">Ketinggian Air:</label>
        <input type="number" name="ketinggianAir" id="ketinggianAir">
        <br>
        <label for="curahHujan">Curah Hujan:</label>
        <input type="number" name="curahHujan" id="curahHujan">
        <br>
        <label for="kelembapanTanah">Kelembapan Tanah:</label>
        <input type="number" name="kelembapanTanah" id="kelembapanTanah">
        <br>
        <button type="submit"> Kirim </button>
    </form>
</body>

</html>