<?php
require_once __DIR__ . '/Aplikacija.php';

pokreniSesiju();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    preusmeri('OperaterPrijava.php');
}

$korisnickoImeZaPrijavu = isset($_POST['korisnickoIme']) ? ocistiTekst($_POST['korisnickoIme']) : '';
$sifraZaPrijavu = isset($_POST['sifra']) ? ocistiTekst($_POST['sifra']) : '';

$konekcija = otvoriKonekciju();
if (empty($konekcija->konekcijaDB)) {
    postaviFlashPoruku('greska', 'Konekcija sa bazom nije uspostavljena. Proverite parametre konekcije.');
    preusmeri('OperaterPrijava.php');
}

$repoKorisnika = new DBKorisnik($konekcija, 'KORISNIK');
$postojiKorisnik = $repoKorisnika->DaLiPostojiKorisnik($korisnickoImeZaPrijavu, $sifraZaPrijavu);

if ($postojiKorisnik === 'DA') {
    $_SESSION['prezime'] = $repoKorisnika->DajPrezimePrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
    $_SESSION['ime'] = $repoKorisnika->DajImePrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
    $_SESSION['idkorisnika'] = $repoKorisnika->DajIDPrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
    $_SESSION['korisnik'] = $repoKorisnika->DajImePrezimePrijavljenogKorisnika($korisnickoImeZaPrijavu, $sifraZaPrijavu);
    zatvoriKonekciju($konekcija);
    postaviFlashPoruku('uspeh', 'Uspešno ste prijavljeni u radni panel.');
    preusmeri('KontrolnaTabla.php');
}

zatvoriKonekciju($konekcija);
postaviFlashPoruku('greska', 'Korisničko ime ili šifra nisu ispravni.');
preusmeri('OperaterPrijava.php');
