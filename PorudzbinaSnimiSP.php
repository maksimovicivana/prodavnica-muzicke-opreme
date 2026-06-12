<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    preusmeri('PorudzbinaUnosSP.php');
}

$konekcija = otvoriKonekciju();
if (empty($konekcija->konekcijaDB)) {
    postaviFlashPoruku('greska', 'Konekcija sa bazom nije uspostavljena.');
    preusmeri('PorudzbinaUnosSP.php');
}

$repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
$validatorLagera = new ValidacijaLagera($konekcija, 'ARTIKAL');
$repoPorudzbina = new DBPorudzbinaSP($konekcija, 'PORUDZBINA');

$podaciForme = preuzmiPodatkeFormeIzPosta();
$stavkeForme = preuzmiStavkeIzPosta();
$porudzbina = napraviPorudzbinuIzZahteva($repoArtikala->DajMapuArtikala(), $podaciForme);
$greske = validirajZahtevPorudzbine($porudzbina, $validatorLagera, array(), $repoPorudzbina);

if (count($greske) > 0) {
    zatvoriKonekciju($konekcija);
    sacuvajStariUnosPorudzbine($podaciForme, $stavkeForme);
    postaviFlashPoruku('greska', implode(' ', $greske));
    preusmeri('PorudzbinaUnosSP.php');
}

$transakcija = new Transakcija($konekcija);
$transakcija->ZapocniTransakciju();

$greskaSnimanja = $repoPorudzbina->DodajPorudzbinu($porudzbina);
$greskaLagera = empty($greskaSnimanja) ? $repoArtikala->UmanjiLagerZaPorudzbinu($porudzbina->stavke) : '';
$ukupnaGreska = $greskaSnimanja . $greskaLagera;
$transakcija->ZavrsiTransakciju($ukupnaGreska);
zatvoriKonekciju($konekcija);

if (!empty($ukupnaGreska)) {
    sacuvajStariUnosPorudzbine($podaciForme, $stavkeForme);
    postaviFlashPoruku('greska', 'Porudžbina nije sačuvana. ' . $ukupnaGreska);
    preusmeri('PorudzbinaUnosSP.php');
}

postaviFlashPoruku('uspeh', 'Porudžbina je uspešno sačuvana.');
preusmeri('PorudzbineLista.php');
