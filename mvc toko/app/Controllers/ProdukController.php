<?php
require_once 'app/Models/Produk.php';

class ProdukController 
{
    public function daftarProduk() 
    {
        $produk = new Produk();
        $data = $produk->tampilkanSemuaProduk();
        require 'app/Views/produk_views.php';
    }
}