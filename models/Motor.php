<?php
namespace Models;
class Motor extends Kendaraan {
    public function getInfo(){
        return "Motor : ".$this->nama." - ".$this->merk." (".$this->tahun.")";
    }

    public function jenisMotor(){
        return "Motor : ".$this->nama." - ".$this->merk." (".$this->tahun.")";
    }

}