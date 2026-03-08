<?php
namespace Models;
use Interfaces\KendaraanInterface;
class Kendaraan implements KendaraanInterface {
    
    // Property
    protected $nama;
    protected $merk;
    protected $tahun;

    //Contoh Private
    private $status = "Tersedia";

    //Constructor
    public function __construct($nama,$merk,$tahun){
        $this->nama = $nama;
        $this->merk = $merk;
        $this->tahun = $tahun;
    }

    // Method dari interface
    public function getInfo(){
        return "$this->nama - $this->merk ($this->tahun)";
    }

    //Contoh Public
    public function tampilStatus(){
        return $this->status;
    }

    //Contoh If Else
    public function cekTahun(){
        if($this->tahun >= 2020){
            return "Kendaraan Baru";
        }else{
            return "Kendaraan Lama";
        }
    }

    // Overloading
    public function info($nama="",$merk=""){
        if($nama != "" && $merk != ""){
        }
        return $this->nama." - ".$this->merk;
    }
}