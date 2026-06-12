<?php
class Tabela
{
    public $OtvorenaKonekcija;
    public $NazivBazePodataka;
    public $NazivTabele;
    public $TipMYSQL;
    public $Kolekcija;
    public $BrojZapisa;
    public $PrviRedZapisa;
    public $ListaZapisa;

    public function __construct($novaOtvorenaKonekcija, $noviNazivTabele)
    {
        $this->OtvorenaKonekcija = $novaOtvorenaKonekcija;
        $this->NazivBazePodataka = $novaOtvorenaKonekcija->KompletanNazivBazePodataka;
        $this->NazivTabele = $noviNazivTabele;
        $this->TipMYSQL = $novaOtvorenaKonekcija->VerzijaMYSQLNaredbi;
    }

    public function UcitajSve($kriterijumSortiranja)
    {
        $sql = 'select * from `' . $this->NazivBazePodataka . '`.`' . $this->NazivTabele . '` ORDER BY ' . $kriterijumSortiranja;

        if ($this->TipMYSQL == 'mysqli') {
            $this->Kolekcija = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $sql);
            $this->BrojZapisa = mysqli_num_rows($this->Kolekcija);
        } else {
            $this->Kolekcija = mysql_query($sql);
            $this->BrojZapisa = mysql_num_rows($this->Kolekcija);
        }
    }

    public function UcitajSvePoUpitu($upit)
    {
        if ($this->TipMYSQL == 'mysqli') {
            $this->Kolekcija = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $upit);
            $this->BrojZapisa = mysqli_num_rows($this->Kolekcija);
        } else {
            $this->Kolekcija = mysql_query($upit);
            $this->BrojZapisa = mysql_num_rows($this->Kolekcija);
        }
    }

    public function UcitajSvaPoljaFiltrirano($kriterijumFiltriranja, $kriterijumSortiranja)
    {
        $sql = 'select * from `' . $this->NazivBazePodataka . '`.`' . $this->NazivTabele . '` WHERE ' . $kriterijumFiltriranja . ' ORDER BY ' . $kriterijumSortiranja;

        if ($this->TipMYSQL == 'mysqli') {
            $this->Kolekcija = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $sql);
            $this->BrojZapisa = mysqli_num_rows($this->Kolekcija);
        } else {
            $this->Kolekcija = mysql_query($sql);
            $this->BrojZapisa = mysql_num_rows($this->Kolekcija);
        }
    }

    public function UcitajPoljaFiltrirano($polja, $kriterijumFiltriranja, $kriterijumSortiranja)
    {
        $sql = 'select ' . $polja . ' from `' . $this->NazivBazePodataka . '`.`' . $this->NazivTabele . '` WHERE ' . $kriterijumFiltriranja . ' ORDER BY ' . $kriterijumSortiranja;

        if ($this->TipMYSQL == 'mysqli') {
            $this->Kolekcija = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $sql);
            $this->BrojZapisa = mysqli_num_rows($this->Kolekcija);
        } else {
            $this->Kolekcija = mysql_query($sql);
            $this->BrojZapisa = mysql_num_rows($this->Kolekcija);
        }
    }

    public function DajVrednostJednogPoljaPrvogZapisa($nazivTrazenogPolja, $kriterijumFiltriranja, $kriterijumSortiranja)
    {
        $sql = 'select ' . $nazivTrazenogPolja . ' from `' . $this->NazivBazePodataka . '`.`' . $this->NazivTabele . '` WHERE ' . $kriterijumFiltriranja . ' ORDER BY ' . $kriterijumSortiranja;

        if ($this->TipMYSQL == 'mysqli') {
            $kolekcija = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $sql);
            $red = mysqli_fetch_array($kolekcija, MYSQLI_NUM);
            $vrednost = $red[0];
        } else {
            $kolekcija = mysql_query($sql);
            $vrednost = mysql_result($kolekcija, 0, $nazivTrazenogPolja);
        }

        return $vrednost;
    }

    public function PrebaciKolekcijuUListu($kolekcija)
    {
        $listaZapisa = array();
        $this->ListaZapisa = array();

        if ($this->TipMYSQL == 'mysqli') {
            while ($redZapisa = mysqli_fetch_array($kolekcija, MYSQLI_NUM)) {
                $this->ListaZapisa[] = $redZapisa;
            }
        } else {
            while ($redZapisa = mysql_fetch_array($kolekcija, MYSQLI_NUM)) {
                $this->ListaZapisa[] = $redZapisa;
            }
        }

        $listaZapisa = $this->ListaZapisa;
        return $listaZapisa;
    }

    public function DajVrednostPoRednomBrojuZapisaPoRBPolja($kolekcija, $redniBrojZapisa, $redniBrojPolja)
    {
        if ($this->TipMYSQL == 'mysqli') {
            $this->PrebaciKolekcijuUListu($kolekcija);
            $redZapisa = $this->ListaZapisa[$redniBrojZapisa];
            $vrednost = $redZapisa[$redniBrojPolja];
        } else {
            $vrednost = mysql_result($kolekcija, $redniBrojZapisa, $redniBrojPolja);
        }

        return $vrednost;
    }

    public function PostojiZapis($kriterijumFiltriranja)
    {
        $sql = 'SELECT * FROM `' . $this->NazivBazePodataka . '`.`' . $this->NazivTabele . '` WHERE ' . $kriterijumFiltriranja;

        if ($this->TipMYSQL == 'mysqli') {
            $kolekcijaLokalna = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $sql);
            $brojZapisaLokalna = mysqli_num_rows($kolekcijaLokalna);
        } else {
            $kolekcijaLokalna = mysql_query($sql);
            $brojZapisaLokalna = mysql_num_rows($kolekcijaLokalna);
        }

        return $brojZapisaLokalna > 0;
    }

    public function IzvrsiAktivanSQLUpit($aktivanSQLUpit)
    {
        if ($this->TipMYSQL == 'mysqli') {
            mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $aktivanSQLUpit);
            $greska = mysqli_error($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            mysql_query($aktivanSQLUpit, $this->OtvorenaKonekcija->konekcijaMYSQL);
            $greska = mysql_error();
        }

        return $greska;
    }

    public function EscapirajVrednost($vrednost)
    {
        if ($vrednost === null) {
            return '';
        }

        if ($this->TipMYSQL == 'mysqli') {
            return mysqli_real_escape_string($this->OtvorenaKonekcija->konekcijaDB, (string) $vrednost);
        }

        return mysql_real_escape_string((string) $vrednost);
    }

    public function VratiSveAsocijativno($upit)
    {
        $rezultat = array();

        if ($this->TipMYSQL == 'mysqli') {
            $kolekcija = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $upit);
            if ($kolekcija) {
                while ($redZapisa = mysqli_fetch_assoc($kolekcija)) {
                    $rezultat[] = $redZapisa;
                }
            }
        } else {
            $kolekcija = mysql_query($upit);
            if ($kolekcija) {
                while ($redZapisa = mysql_fetch_assoc($kolekcija)) {
                    $rezultat[] = $redZapisa;
                }
            }
        }

        return $rezultat;
    }

    public function VratiPrviAsocijativniRed($upit)
    {
        $redovi = $this->VratiSveAsocijativno($upit);
        if (count($redovi) > 0) {
            return $redovi[0];
        }

        return null;
    }

    public function DajBrojPogodjenihRedova()
    {
        if ($this->TipMYSQL == 'mysqli') {
            return mysqli_affected_rows($this->OtvorenaKonekcija->konekcijaDB);
        }

        return mysql_affected_rows($this->OtvorenaKonekcija->konekcijaMYSQL);
    }

    public function DajPoslednjiInsertId()
    {
        if ($this->TipMYSQL == 'mysqli') {
            return mysqli_insert_id($this->OtvorenaKonekcija->konekcijaDB);
        }

        return mysql_insert_id($this->OtvorenaKonekcija->konekcijaMYSQL);
    }
}
?>
