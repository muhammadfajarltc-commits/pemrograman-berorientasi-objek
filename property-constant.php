idirivaldi12-collab
pemrograman-berorientasi-objek
Repository navigation
Code
Issues
Pull requests
Actions
Projects
Wiki
Security and quality
Insights
Settings
Files
Go to file
t
T
README.md
property-constant.php
pemrograman-berorientasi-objek
/property-constant.php
 

Code

Blame
37 lines (31 loc) · 717 Bytes
<?php

class produk {
    //property
    public string $kode;
    public string $nama;
    public int $harga;
    public int $stok;

    //constan
    public const PAJAK = 0.11;

    public function pajak() {
        return self::PAJAK * 100; // 1,1jt
    }

    public function total() {
        return $this->harga + ($this->harga * self::PAJAK);
    }
}

//object
$produk = new produk();
$produk->kode = 'A001';
$produk->nama = 'Laptop';
$produk->harga = 1000000;
$produk->stok = 5;

echo "Produk: ". $produk->nama;
echo "<br/>";
echo "Harga: ". $produk->harga;
echo "<br/>";
echo "Stok: ". $produk->stok;
echo "<br/>";
echo "Pajak: ". $produk->pajak(). "%";
echo "<br/>";
echo "Total Harga: Rp". $produk->total();