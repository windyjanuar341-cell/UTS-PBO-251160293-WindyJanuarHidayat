<?php

abstract class Person
{
    // Class Constant
    public const KAMPUS = "STMIK Mardira Indonesia";

    // Encapsulation: protected agar dapat diwariskan ke child class
    protected $id;
    protected $nama;

    public function __construct($id, $nama)
    {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        if (!empty(trim($nama))) {
            $this->nama = $nama;
        }
    }

    // Abstract methods (wajib diimplementasikan oleh child class)
    abstract public function getRole();
    abstract public function getInfo();
}
