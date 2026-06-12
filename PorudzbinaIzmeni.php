<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    preusmeri('PorudzbineLista.php');
}

$stariBrojPorudzbine = isset($_POST['StariBrojPorudzbine']) ? ocistiTekst($_POST['StariBrojPorudzbine']) : '';
if ($stariBrojPorudzbine === '') {
    postaviFlashPoruku('greska', 'Nedostaje identifikator porudžbine za izmenu.');
    preusmeri('PorudzbineLista.php');
}

$konekcija = otvoriKonekciju();
if (empty($konekcija->konekcijaDB)) {
    postaviFlashPoruku('greska', 'Konekcija sa bazom nije uspostavljena.');
    preusmeri('PorudzbinaIzmeniForm.php?broj=' . urlencode($stariBrojPorudzbine));
}

$repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
$validatorLagera = new ValidacijaLagera($konekcija, 'ARTIKAL');
$repoPorudzbina = new DBPorudzbina($konekcija, 'PORUDZBINA');

$stareStavke = $repoPorudzbina->DajStavkePorudzbine($stariBrojPorudzbine);
$dodatniLager = array();
foreach ($stareStavke as $stavka) {
    if (!isset($dodatniLager[$stavka['SifraArtikla']])) {
        $dodatniLager[$stavka['SifraArtikla']] = 0;
    }
    $dodatniLager[$stavka['SifraArtikla']] += (int) $stavka['Kolicina'];
}

$podaciForme = preuzmiPodatkeFormeIzPosta();
$stavkeForme = preuzmiStavkeIzPosta();
$porudzbina = napraviPorudzbinuIzZahteva($repoArtikala->DajMapuArtikala(), $podaciForme);
$greske = validirajZahtevPorudzbine($porudzbina, $validatorLagera, $dodatniLager, $repoPorudzbina, $stariBrojPorudzbine);

if (count($greske) > 0) {
    zatvoriKonekciju($konekcija);
    sacuvajStariUnosPorudzbine($podaciForme, $stavkeForme, array('stariBrojPorudzbine' => $stariBrojPorudzbine));
    postaviFlashPoruku('greska', implode(' ', $greske));
    preusmeri('PorudzbinaIzmeniForm.php?broj=' . urlencode($stariBrojPorudzbine));
}

$transakcija = new Transakcija($konekcija);
$transakcija->ZapocniTransakciju();

$greskaVracanjaLagera = $repoArtikala->VratiLagerZaPorudzbinu($stareStavke);
$greskaSnimanja = empty($greskaVracanjaLagera) ? $repoPorudzbina->IzmeniPorudzbinu($stariBrojPorudzbine, $porudzbina) : '';
$greskaPonovnogUmanjenja = empty($greskaVracanjaLagera . $greskaSnimanja) ? $repoArtikala->UmanjiLagerZaPorudzbinu($porudzbina->stavke) : '';
$ukupnaGreska = $greskaVracanjaLagera . $greskaSnimanja . $greskaPonovnogUmanjenja;
$transakcija->ZavrsiTransakciju($ukupnaGreska);
zatvoriKonekciju($konekcija);

if (!empty($ukupnaGreska)) {
    sacuvajStariUnosPorudzbine($podaciForme, $stavkeForme, array('stariBrojPorudzbine' => $stariBrojPorudzbine));
    postaviFlashPoruku('greska', 'Izmene nisu sačuvane. ' . $ukupnaGreska);
    preusmeri('PorudzbinaIzmeniForm.php?broj=' . urlencode($stariBrojPorudzbine));
}

postaviFlashPoruku('uspeh', 'Porudžbina je uspešno izmenjena.');
preusmeri('PorudzbineLista.php');
