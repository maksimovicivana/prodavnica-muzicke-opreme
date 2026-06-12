<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$konekcija = otvoriKonekciju();
$artikli = array();
$napomenaForme = '';
if (!empty($konekcija->konekcijaDB)) {
    $repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
    $artikli = $repoArtikala->DajSveArtikle();
} else {
    $napomenaForme = 'Baza trenutno nije dostupna. Forma se prikazuje, ali unos neće biti moguć dok se konekcija ne uspostavi.';
}
zatvoriKonekciju($konekcija);

$stariUnos = preuzmiStariUnosPorudzbine();
$podaciForme = $stariUnos ? $stariUnos['podaciForme'] : podrazumevaniPodaciPorudzbine();
$stavkeForme = $stariUnos ? $stariUnos['stavkeForme'] : array();

$naslovStranice = 'Nova porudžbina';
$opisStranice = 'Unos zaglavlja dokumenta i više stavki na jednoj stranici uz automatski obračun ukupnog iznosa.';
$prikaziMeni = true;
$naslovForme = 'Unos porudžbine';
$akcijaForme = 'PorudzbinaSnimi.php';
$natpisDugmeta = 'Sačuvaj porudžbinu';
$skrivenaPolja = array();

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbinaForma.php';
?>
<section class="kartica-panela">
    <div class="zaglavlje-panela">
        <div>
            <h2>Dodatni unos</h2>
            <p>Ako zatreba unos preko stored procedure, dostupan je i dodatni ekran sa istim podacima.</p>
        </div>
        <a href="PorudzbinaUnosSP.php" class="dugme dugme-diskretno">Otvori dodatni unos</a>
    </div>
</section>
<?php
include __DIR__ . '/delovi/layoutKraj.php';
