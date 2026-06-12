<?php
class DBKorisnik extends Tabela
{
    public function DaLiPostojiKorisnik($korisnickoImeZaPrijavu, $sifraZaPrijavu)
    {
        $korisnickoIme = $this->EscapirajVrednost($korisnickoImeZaPrijavu);
        $sifra = $this->EscapirajVrednost($sifraZaPrijavu);
        $upit = "SELECT * FROM `KORISNIK` WHERE `KORISNICKOIME`='" . $korisnickoIme . "' AND `SIFRA`='" . $sifra . "'";
        $red = $this->VratiPrviAsocijativniRed($upit);

        return $red ? 'DA' : 'NE';
    }

    public function DajKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu)
    {
        $korisnickoIme = $this->EscapirajVrednost($korisnickoImeZaPrijavu);
        $sifra = $this->EscapirajVrednost($sifraZaPrijavu);
        $upit = "SELECT * FROM `KORISNIK` WHERE `KORISNICKOIME`='" . $korisnickoIme . "' AND `SIFRA`='" . $sifra . "'";

        return $this->VratiPrviAsocijativniRed($upit);
    }

    public function DajImePrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu)
    {
        $korisnik = $this->DajKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
        return $korisnik ? $korisnik['IME'] : 'Nepoznat';
    }

    public function DajPrezimePrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu)
    {
        $korisnik = $this->DajKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
        return $korisnik ? $korisnik['PREZIME'] : 'korisnik';
    }

    public function DajImePrezimePrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu)
    {
        $korisnik = $this->DajKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
        if (!$korisnik) {
            return 'Nepoznat korisnik';
        }

        return trim($korisnik['IME'] . ' ' . $korisnik['PREZIME']);
    }

    public function DajIDPrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu)
    {
        $korisnik = $this->DajKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
        if (!$korisnik) {
            return 0;
        }

        return (int) $korisnik['IDKORISNIKA'];
    }
}
