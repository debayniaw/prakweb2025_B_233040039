<?php

class Rumah
{
    public $warna = "abu";
    public $jumlahkamar = '4';
    public $alamat = "Jl. Diponogoro No, 11";

    // konstruktor
    public function __construct($warnaBaru, $kamarBaru)
    {
        $this->warna = $warnaBaru;
        $this->jumlahkamar = $kamarBaru;
    }

    // method
    public function kunciPintu()
    {
        return "Pintu terkunci";
    }
    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
        return 'Rumah ini berwarna ' . $this->warna;
    }
}
 // pasang listrik
    function pasanglistrik( Rumah $rumah)
{

    return "Rumah yang berwarna" . $rumah->warna . "ini dipasang listrik";
}


// rumah 1 
$rumahSaya = new Rumah('Ungu', 2);
echo pasanglistrik($rumahSaya);
echo "<br>"
$rumahSaya->gantiWarna('biru');
echo "Rumah saya berwarna $rumahSaya->warna";
echo "<br>";
echo "Rumah saya $rumahSaya->jumlahkamar";
echo "<br>";
echo $rumahSaya->kunciPintu();
echo "<br>";

// rumah 2
$rumahTono = new Rumah('Merah', 6);
// $rumahTono->gantiWarna('hijau');
echo "Rumah Tono berwarna $rumahTono->warna";
echo "<br>";
echo "Rumah Tono $rumahTono->jumlahkamar";
echo "<br>";
