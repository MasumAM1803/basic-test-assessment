<?php
  class Siswa {
    public $nrp;
    public $nama;
    public $daftarNilai;
    public function __construct()
    {
      // $this->daftarNilai = new SplFixedArray(3);
      // $this->daftarNilai = array();
      $this->daftarNilai = new Nilai();
    }

    function set_nama($nama) {
      $this->nama = $nama;
    }

    function get_nama() {
      return $this->nama;
    }
  }

  class Nilai {
    public $mapel;
    public $nilai;

    function set_mapel($mapel) {
      $this->mapel = $mapel;
    }

    function get_mapel() {
      return $this->mapel;
    }

    function set_nilai($nilai) {
      $this->nilai = $nilai;
    }

    function get_nilai() {
      return $this->nilai;
    }
  }

  $siswaBaru = new Siswa();
  $siswaBaru->daftarNilai->set_mapel('Inggris');
  $siswaBaru->daftarNilai->set_nilai(100);

  print_r("Mapel: " . $siswaBaru->daftarNilai->get_mapel());
  echo "<br>";
  print_r("Nilai: " . $siswaBaru->daftarNilai->get_nilai());
  echo "<br>";


  function getRandomName() {
    $character = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomStr = '';

    for ($i=0; $i < 10; $i++) { 
      $index = rand(0, strlen($character) - 1);
      $randomStr .= $character[$index];
    }
    return $randomStr;
  }

  $sepuluhSiswaBaru = array();
  $mapel = ['Inggris', 'Indonesia', 'Jepang'];
  $randomKeyMapel = array_rand($mapel);

  for ($i=0; $i < 10; $i++) { 
    $siswaBaru = new Siswa();
    $siswaBaru->set_nama(getRandomName());
    $siswaBaru->daftarNilai->set_mapel($mapel[$randomKeyMapel]);
    $siswaBaru->daftarNilai->set_nilai(rand(0, 100));
    array_push($sepuluhSiswaBaru, $siswaBaru);
  }

  print_r($sepuluhSiswaBaru);
  
?>