<?php
class Transakcija
{
    private $OtvorenaKonekcija;
    private $VerzijaMySQLNaredbi;

    public function __construct($novaOtvorenaKonekcija)
    {
        $this->OtvorenaKonekcija = $novaOtvorenaKonekcija;
        $this->VerzijaMySQLNaredbi = $novaOtvorenaKonekcija->VerzijaMYSQLNaredbi;
    }

    public function DajVerzijuMySQL()
    {
        return $this->VerzijaMySQLNaredbi;
    }

    public function ZapocniTransakciju()
    {
        if ($this->VerzijaMySQLNaredbi == 'mysqli') {
            mysqli_query($this->OtvorenaKonekcija->konekcijaDB, 'SET AUTOCOMMIT=0');
            mysqli_query($this->OtvorenaKonekcija->konekcijaDB, 'START TRANSACTION');
        } else {
            mysql_query('SET AUTOCOMMIT=0');
            mysql_query('START TRANSACTION');
        }
    }

    public function ProveriGresku()
    {
        if ($this->VerzijaMySQLNaredbi == 'mysqli') {
            return mysqli_error($this->OtvorenaKonekcija->konekcijaDB);
        }

        return mysql_error();
    }

    public function PonistiTransakciju()
    {
        if ($this->VerzijaMySQLNaredbi == 'mysqli') {
            mysqli_query($this->OtvorenaKonekcija->konekcijaDB, 'ROLLBACK');
        } else {
            mysql_query('ROLLBACK');
        }
    }

    public function ZavrsiTransakciju($utvrdjenaGreska)
    {
        if ($this->VerzijaMySQLNaredbi == 'mysqli') {
            if (empty($utvrdjenaGreska)) {
                mysqli_query($this->OtvorenaKonekcija->konekcijaDB, 'COMMIT');
            } else {
                mysqli_query($this->OtvorenaKonekcija->konekcijaDB, 'ROLLBACK');
            }
        } else {
            if (empty($utvrdjenaGreska)) {
                mysql_query('COMMIT');
            } else {
                mysql_query('ROLLBACK');
            }
        }
    }
}
?>
