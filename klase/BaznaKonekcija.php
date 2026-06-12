<?php
class Konekcija
{
    public $konekcijaMYSQL;
    public $konekcijaDB;
    public $KompletanNazivBazePodataka;
    public $VerzijaMYSQLNaredbi;
    private $PutanjaNazivFajlaXMLParametriKonekcije;
    private $host;
    private $korisnik;
    private $sifra;
    private $prefiks_baze_podataka;
    private $naziv_baze_podataka;

    private function UcitajVerzijuMYSQLNaredbi()
    {
        $verzijaPHP = phpversion();

        if ($verzijaPHP < '7.0.0') {
            $this->VerzijaMYSQLNaredbi = 'mysql';
        } else {
            $this->VerzijaMYSQLNaredbi = 'mysqli';
        }
    }

    private function UcitajParametreKonekcije($putanjaNazivFajlaXMLParametriKonekcije)
    {
        $xml = simplexml_load_file($putanjaNazivFajlaXMLParametriKonekcije) or die('Greška: Ne postoji fajl BaznaParametriKonekcije.xml');
        $this->host = $xml->host;
        $this->korisnik = $xml->korisnik;
        $this->sifra = $xml->sifra;
        $this->prefiks_baze_podataka = $xml->prefiks_baze_podataka;
        $this->naziv_baze_podataka = $xml->naziv_baze_podataka;
        $this->KompletanNazivBazePodataka = $this->prefiks_baze_podataka . $this->naziv_baze_podataka;
    }

    public function __construct($novaPutanjaNazivFajlaXMLParametriKonekcije)
    {
        $this->PutanjaNazivFajlaXMLParametriKonekcije = $novaPutanjaNazivFajlaXMLParametriKonekcije;
        $this->UcitajVerzijuMYSQLNaredbi();
        $this->UcitajParametreKonekcije($novaPutanjaNazivFajlaXMLParametriKonekcije);
    }

    public function connect()
    {
        if ($this->VerzijaMYSQLNaredbi == 'mysqli') {
            $this->konekcijaDB = mysqli_connect($this->host, $this->korisnik, $this->sifra, $this->KompletanNazivBazePodataka);
        } else {
            $this->konekcijaMYSQL = mysql_connect($this->host, $this->korisnik, $this->sifra);
            $this->konekcijaDB = mysql_select_db($this->KompletanNazivBazePodataka, $this->konekcijaMYSQL);
        }

        if ($this->konekcijaDB) {
            if ($this->VerzijaMYSQLNaredbi == 'mysqli') {
                if (!mysqli_set_charset($this->konekcijaDB, 'utf8mb4')) {
                    mysqli_set_charset($this->konekcijaDB, 'utf8');
                }
            } else {
                mysql_query('SET NAMES "utf8"', $this->konekcijaMYSQL);
            }
        }
    }

    public function disconnect()
    {
        if ($this->VerzijaMYSQLNaredbi == 'mysqli') {
            mysqli_close($this->konekcijaDB);
        } else {
            mysql_close($this->konekcijaMYSQL);
        }
    }
}
?>
