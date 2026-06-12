<?php
class DBPorudzbinaV extends Tabela
{
    private function OsnovniUpitZaPregledPorudzbina()
    {
        return "SELECT pregled.`BrojPorudzbine`, pregled.`Kupac`, pregled.`EmailKupca`, pregled.`DatumPorudzbine`, pregled.`StatusPorudzbine`, pregled.`NacinPlacanja`, pregled.`UkupanIznos`, pregled.`BrojStavki`, COALESCE(stavke.`PregledStavki`, '') AS `PregledStavki` FROM `PregledPorudzbinaSaUkupnimIznosom` pregled LEFT JOIN (SELECT stavka.`BrojPorudzbine`, GROUP_CONCAT(CONCAT(stavka.`NazivArtikla`, ' x', stavka.`Kolicina`) ORDER BY stavka.`IDStavke` ASC SEPARATOR ', ') AS `PregledStavki` FROM `PregledStavkiPorudzbine` stavka GROUP BY stavka.`BrojPorudzbine`) stavke ON stavke.`BrojPorudzbine` = pregled.`BrojPorudzbine`";
    }

    public function DajSvePorudzbine($pretraga, $status)
    {
        $uslovi = array();

        if (!empty($pretraga)) {
            $pretragaEsc = $this->EscapirajVrednost($pretraga);
            $uslovi[] = "(pregled.`BrojPorudzbine` LIKE '%" . $pretragaEsc . "%' OR pregled.`Kupac` LIKE '%" . $pretragaEsc . "%' OR pregled.`EmailKupca` LIKE '%" . $pretragaEsc . "%' OR stavke.`PregledStavki` LIKE '%" . $pretragaEsc . "%')";
        }

        if (!empty($status)) {
            $statusEsc = $this->EscapirajVrednost($status);
            $uslovi[] = "pregled.`StatusPorudzbine`='" . $statusEsc . "'";
        }

        $upit = $this->OsnovniUpitZaPregledPorudzbina();
        if (count($uslovi) > 0) {
            $upit .= " WHERE " . implode(' AND ', $uslovi);
        }
        $upit .= " ORDER BY pregled.`DatumPorudzbine` DESC, pregled.`BrojPorudzbine` DESC";

        return $this->VratiSveAsocijativno($upit);
    }

    public function DajPregledPorudzbine($brojPorudzbine)
    {
        $broj = $this->EscapirajVrednost($brojPorudzbine);
        $upit = $this->OsnovniUpitZaPregledPorudzbina() . " WHERE pregled.`BrojPorudzbine`='" . $broj . "'";
        return $this->VratiPrviAsocijativniRed($upit);
    }

    public function DajBrojPorudzbina()
    {
        $red = $this->VratiPrviAsocijativniRed("SELECT COUNT(*) AS `Ukupno` FROM `PORUDZBINA`");
        if (!$red) {
            return 0;
        }

        return (int) $red['Ukupno'];
    }
}