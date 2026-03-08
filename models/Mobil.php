<?php
namespace Models;
class Mobil extends Kendaraan {
    private $tipe;
    public function __construct($nama,$merk,$tahun,$tipe){
        parent::__construct($nama,$merk,$tahun);
        $this->tipe = $tipe;
    }

    //Method Override (Polymorphism)
    public function getInfo(){
        return "Mobil : ".$this->nama." - ".$this->merk." (".$this->tahun.")";
    }

    // Getter untuk tipe
    public function getTipe(){
        return $this->tipe;
    }
}