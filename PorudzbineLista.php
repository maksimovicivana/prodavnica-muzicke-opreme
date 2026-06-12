<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$aktivnaPretraga = isset($_GET['pretraga']) ? ocistiTekst($_GET['pretraga']) : '';
$aktivniStatus = isset($_GET['status']) ? ocistiTekst($_GET['status']) : '';
$porudzbine = array();

$konekcija = otvoriKonekciju();
if (!empty($konekcija->konekcijaDB)) {
    $repoPregledaPorudzbina = new DBPorudzbinaV($konekcija, 'PORUDZBINA');
    $porudzbine = $repoPregledaPorudzbina->DajSvePorudzbine($aktivnaPretraga, $aktivniStatus);
}
zatvoriKonekciju($konekcija);

$naslovStranice = 'Arhiva porudžbina';
$opisStranice = 'Tabelarni pregled sa filtriranjem, detaljnim prikazom, izmenom, brisanjem i pripremom dokumenta za štampu.';
$prikaziMeni = true;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbineTabela.php';
include __DIR__ . '/delovi/layoutKraj.php';
