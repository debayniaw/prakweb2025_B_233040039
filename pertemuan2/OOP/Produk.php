<?
class Produk
{
    // Properti umum
    public $judul,
        $penulis,
        $penerbit,
        $harga;

    // Constructor milik Parent
    public function __construct($judul = "judul", $penulis = "penulis", $penerbit = "penerbit", $harga = 0)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->harga = $harga;
    }

    // Method milik Parent
    public function getLabel()
    {
        return "$this->penulis, $this->penerbit";
    }
}

class Komik extends Produk
{
    public $jmlHalaman;

    public function __construct($judul, $penulis, $penerbit, $harga, $jmlHalaman)
    {
        parent::__construct($judul, $penulis . $penerbit . $harga);
        $this->jmlHalaman = $jmlHalaman;
    }
    public function getInfoProduk()
    {
        $info = "Komik: " . parent::getLabel() . " | Harga: " . $this->harga . "| Halaman;" . $this->jmlHalaman;
        return $info;
    }
}
// komik 1

$komik1 = new Komik('naruto', 'penulis naruto', '2002', '10000', 20);
echo $komik1->getInfoProduk();
