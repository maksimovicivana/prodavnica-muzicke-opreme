<?php
require_once __DIR__ . '/klase/BaznaKonekcija.php';
require_once __DIR__ . '/klase/BaznaTabela.php';
require_once __DIR__ . '/klase/BaznaTransakcija.php';
require_once __DIR__ . '/klase/ArtikalOpreme.php';
require_once __DIR__ . '/klase/StavkaPorudzbine.php';
require_once __DIR__ . '/klase/DokumentPorudzbina.php';
require_once __DIR__ . '/klase/DBArtikal.php';
require_once __DIR__ . '/klase/DBPorudzbina.php';
require_once __DIR__ . '/klase/DBPorudzbinaSP.php';
require_once __DIR__ . '/klase/DBPorudzbinaV.php';
require_once __DIR__ . '/klase/DBKorisnik.php';
require_once __DIR__ . '/klase/ValidacijaLagera.php';

function pokreniSesiju()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $putanjaSesija = __DIR__ . '/privremeno/sesije';
        if (!is_dir($putanjaSesija)) {
            mkdir($putanjaSesija, 0777, true);
        }
        session_save_path($putanjaSesija);
        session_start();
    }
}

function preusmeri($putanja)
{
    header('Location: ' . $putanja);
    exit;
}

function zahtevajPrijavu()
{
    pokreniSesiju();

    if (empty($_SESSION['korisnik'])) {
        preusmeri('PocetnaProdavnice.php');
    }
}

function odjaviKorisnika()
{
    pokreniSesiju();
    session_unset();
    session_destroy();
}

function otvoriKonekciju()
{
    $konekcija = new Konekcija(__DIR__ . '/klase/BaznaParametriKonekcije.xml');
    $konekcija->connect();

    return $konekcija;
}

function zatvoriKonekciju($konekcija)
{
    if ($konekcija && !empty($konekcija->konekcijaDB)) {
        $konekcija->disconnect();
    }
}

function bezbedanTekst($vrednost)
{
    return htmlspecialchars((string) $vrednost, ENT_QUOTES, 'UTF-8');
}

function ocistiTekst($vrednost)
{
    return trim((string) $vrednost);
}

function procitajDecimalniBroj($vrednost)
{
    $normalizovanaVrednost = trim((string) $vrednost);
    $normalizovanaVrednost = str_replace(' ', '', $normalizovanaVrednost);

    if (strpos($normalizovanaVrednost, ',') !== false && strpos($normalizovanaVrednost, '.') !== false) {
        $normalizovanaVrednost = str_replace('.', '', $normalizovanaVrednost);
        $normalizovanaVrednost = str_replace(',', '.', $normalizovanaVrednost);
    } elseif (strpos($normalizovanaVrednost, ',') !== false) {
        $normalizovanaVrednost = str_replace(',', '.', $normalizovanaVrednost);
    }

    if ($normalizovanaVrednost === '') {
        return 0;
    }

    return (float) $normalizovanaVrednost;
}

function datumJeIspravan($vrednost)
{
    $datum = DateTime::createFromFormat('Y-m-d', (string) $vrednost);

    return $datum && $datum->format('Y-m-d') === (string) $vrednost;
}

function formatirajValutu($iznos)
{
    return number_format((float) $iznos, 2, ',', '.') . ' RSD';
}

function formatirajDatum($datum)
{
    if (empty($datum)) {
        return '';
    }

    $vreme = strtotime($datum);
    if ($vreme === false) {
        return $datum;
    }

    return date('d.m.Y.', $vreme);
}

function opcijeStatusa()
{
    return array('Nova', 'Potvrđena', 'Spremna za isporuku', 'Završena');
}

function opcijePlacanja()
{
    return array('Kartica', 'Pouzećem', 'Predračun');
}

function klasaBedzaStatusa($status)
{
    $mapaKlasa = array(
        'Nova' => 'bedz-neutralan',
        'Potvrđena' => 'bedz-topao',
        'Spremna za isporuku' => 'bedz-obavestenje',
        'Završena' => 'bedz-uspeh',
    );

    return isset($mapaKlasa[$status]) ? $mapaKlasa[$status] : 'bedz-neutralan';
}

function postaviFlashPoruku($vrsta, $poruka)
{
    pokreniSesiju();
    $_SESSION['obavestenje'] = array(
        'vrsta' => $vrsta,
        'poruka' => $poruka,
    );
}

function preuzmiFlashPoruku()
{
    pokreniSesiju();

    if (empty($_SESSION['obavestenje'])) {
        return null;
    }

    $obavestenje = $_SESSION['obavestenje'];
    unset($_SESSION['obavestenje']);

    return $obavestenje;
}

function sacuvajStariUnosPorudzbine($podaciForme, $stavkeForme, $dodatniPodaci = array())
{
    pokreniSesiju();
    $_SESSION['stari_unos_porudzbine'] = array(
        'podaciForme' => $podaciForme,
        'stavkeForme' => $stavkeForme,
        'dodatniPodaci' => $dodatniPodaci,
    );
}

function preuzmiStariUnosPorudzbine()
{
    pokreniSesiju();

    if (empty($_SESSION['stari_unos_porudzbine'])) {
        return null;
    }

    $stariUnos = $_SESSION['stari_unos_porudzbine'];
    unset($_SESSION['stari_unos_porudzbine']);

    return $stariUnos;
}

function podrazumevaniPodaciPorudzbine()
{
    return array(
        'brojPorudzbine' => 'POR-' . date('Ymd-His'),
        'kupac' => '',
        'emailKupca' => '',
        'datumPorudzbine' => date('Y-m-d'),
        'statusPorudzbine' => 'Nova',
        'nacinPlacanja' => 'Kartica',
        'napomena' => '',
    );
}

function preuzmiStavkeIzPosta()
{
    $sifreArtikala = isset($_POST['sifraArtikla']) ? (array) $_POST['sifraArtikla'] : array();
    $kolicine = isset($_POST['kolicina']) ? (array) $_POST['kolicina'] : array();
    $cene = isset($_POST['jedinicnaCena']) ? (array) $_POST['jedinicnaCena'] : array();
    $popusti = isset($_POST['popustProcenat']) ? (array) $_POST['popustProcenat'] : array();

    $stavke = array();
    $brojStavki = max(count($sifreArtikala), count($kolicine), count($cene), count($popusti));

    for ($i = 0; $i < $brojStavki; $i++) {
        $sifraArtikla = isset($sifreArtikala[$i]) ? ocistiTekst($sifreArtikala[$i]) : '';
        $vrednostKolicine = isset($kolicine[$i]) ? trim((string) $kolicine[$i]) : '';
        $kolicina = filter_var($vrednostKolicine, FILTER_VALIDATE_INT);
        $kolicina = $kolicina === false ? 0 : (int) $kolicina;
        $jedinicnaCena = isset($cene[$i]) ? procitajDecimalniBroj($cene[$i]) : 0;
        $popust = isset($popusti[$i]) ? procitajDecimalniBroj($popusti[$i]) : 0;

        if ($sifraArtikla === '' && $kolicina === 0 && $jedinicnaCena === 0 && $popust === 0) {
            continue;
        }

        $stavke[] = array(
            'sifraArtikla' => $sifraArtikla,
            'kolicina' => $kolicina,
            'jedinicnaCena' => $jedinicnaCena,
            'popustProcenat' => $popust,
        );
    }

    return $stavke;
}

function normalizujStavke($ulazneStavke)
{
    $stavke = array();

    foreach ((array) $ulazneStavke as $ulaznaStavka) {
        $sifraArtikla = isset($ulaznaStavka['sifraArtikla']) ? ocistiTekst($ulaznaStavka['sifraArtikla']) : '';
        $vrednostKolicine = isset($ulaznaStavka['kolicina']) ? trim((string) $ulaznaStavka['kolicina']) : '';
        $kolicina = filter_var($vrednostKolicine, FILTER_VALIDATE_INT);
        $kolicina = $kolicina === false ? 0 : (int) $kolicina;
        $jedinicnaCena = isset($ulaznaStavka['jedinicnaCena']) ? procitajDecimalniBroj($ulaznaStavka['jedinicnaCena']) : 0;
        $popust = isset($ulaznaStavka['popustProcenat']) ? procitajDecimalniBroj($ulaznaStavka['popustProcenat']) : 0;

        if ($sifraArtikla === '' && $kolicina === 0 && $jedinicnaCena === 0 && $popust === 0) {
            continue;
        }

        $stavke[] = array(
            'sifraArtikla' => $sifraArtikla,
            'kolicina' => $kolicina,
            'jedinicnaCena' => $jedinicnaCena,
            'popustProcenat' => $popust,
        );
    }

    return $stavke;
}

function napraviPorudzbinuIzPodataka($mapaArtikala, $podaciPorudzbine, $stavkePorudzbine)
{
    $podaci = array_merge(podrazumevaniPodaciPorudzbine(), $podaciPorudzbine);
    $porudzbina = new DokumentPorudzbina($podaci);

    foreach (normalizujStavke($stavkePorudzbine) as $stavkaPodaci) {
        $sifraArtikla = $stavkaPodaci['sifraArtikla'];
        if (!isset($mapaArtikala[$sifraArtikla])) {
            continue;
        }

        $artikal = new ArtikalOpreme($mapaArtikala[$sifraArtikla]);
        $porudzbina->dodajStavku(new StavkaPorudzbine(
            $artikal,
            $stavkaPodaci['kolicina'],
            $stavkaPodaci['jedinicnaCena'],
            $stavkaPodaci['popustProcenat']
        ));
    }

    return $porudzbina;
}

function napraviPorudzbinuIzZahteva($mapaArtikala, $podaciPorudzbine)
{
    return napraviPorudzbinuIzPodataka($mapaArtikala, $podaciPorudzbine, preuzmiStavkeIzPosta());
}

function preuzmiPodatkeFormeIzPosta()
{
    return array(
        'brojPorudzbine' => isset($_POST['brojPorudzbine']) ? ocistiTekst($_POST['brojPorudzbine']) : '',
        'kupac' => isset($_POST['kupac']) ? ocistiTekst($_POST['kupac']) : '',
        'emailKupca' => isset($_POST['emailKupca']) ? ocistiTekst($_POST['emailKupca']) : '',
        'datumPorudzbine' => isset($_POST['datumPorudzbine']) ? ocistiTekst($_POST['datumPorudzbine']) : date('Y-m-d'),
        'statusPorudzbine' => isset($_POST['statusPorudzbine']) ? ocistiTekst($_POST['statusPorudzbine']) : 'Nova',
        'nacinPlacanja' => isset($_POST['nacinPlacanja']) ? ocistiTekst($_POST['nacinPlacanja']) : 'Kartica',
        'napomena' => isset($_POST['napomena']) ? ocistiTekst($_POST['napomena']) : '',
    );
}

function validirajZahtevPorudzbine($porudzbina, $validacijaObjekat, $dodatniLager = array(), $repoPorudzbina = null, $brojZaPreskok = '')
{
    $greske = array();

    if (ocistiTekst($porudzbina->brojPorudzbine) === '') {
        $greske[] = 'Broj porudžbine je obavezan.';
    } elseif (!preg_match('/^POR-[0-9]{8}-[0-9]{6}$/', $porudzbina->brojPorudzbine)) {
        $greske[] = 'Broj porudžbine mora biti u formatu POR-GGGGMMDD-HHMMSS.';
    }

    if (ocistiTekst($porudzbina->kupac) === '') {
        $greske[] = 'Naziv kupca ili kontakt osobe je obavezan.';
    }

    if (ocistiTekst($porudzbina->emailKupca) === '') {
        $greske[] = 'E-mail kupca je obavezan.';
    } elseif (!filter_var($porudzbina->emailKupca, FILTER_VALIDATE_EMAIL)) {
        $greske[] = 'E-mail kupca mora biti u ispravnom formatu.';
    }

    if (ocistiTekst($porudzbina->datumPorudzbine) === '') {
        $greske[] = 'Datum porudžbine je obavezan.';
    } elseif (!datumJeIspravan($porudzbina->datumPorudzbine)) {
        $greske[] = 'Datum porudžbine mora biti ispravan datum.';
    }

    if (mb_strlen($porudzbina->brojPorudzbine, 'UTF-8') > 20) {
        $greske[] = 'Broj porudžbine ne sme biti duži od 20 karaktera.';
    }

    if (mb_strlen($porudzbina->kupac, 'UTF-8') < 3 || mb_strlen($porudzbina->kupac, 'UTF-8') > 100) {
        $greske[] = 'Naziv kupca mora imati između 3 i 100 karaktera.';
    }

    if (mb_strlen($porudzbina->emailKupca, 'UTF-8') > 100) {
        $greske[] = 'E-mail kupca ne sme biti duži od 100 karaktera.';
    }

    if (mb_strlen($porudzbina->napomena, 'UTF-8') > 255) {
        $greske[] = 'Napomena ne sme biti duža od 255 karaktera.';
    }

    if (!in_array($porudzbina->statusPorudzbine, opcijeStatusa(), true)) {
        $greske[] = 'Status porudžbine mora biti iz dozvoljenog skupa vrednosti.';
    }

    if (!in_array($porudzbina->nacinPlacanja, opcijePlacanja(), true)) {
        $greske[] = 'Način plaćanja mora biti iz dozvoljenog skupa vrednosti.';
    }

    if ($repoPorudzbina && $repoPorudzbina->DaLiPostojiPorudzbina($porudzbina->brojPorudzbine, $brojZaPreskok)) {
        $greske[] = 'Porudžbina sa tim brojem već postoji.';
    }

    if (count($porudzbina->stavke) === 0) {
        $greske[] = 'Potrebno je uneti najmanje jednu stavku porudžbine.';
    }

    $vecVidjeniArtikli = array();
    foreach ($porudzbina->stavke as $stavka) {
        if (!is_int($stavka->kolicina)) {
            $greske[] = 'Količina mora biti ceo broj.';
        }

        if ($stavka->kolicina < 1) {
            $greske[] = 'Količina na svakoj stavci mora biti veća od nule.';
        }

        if (!is_numeric($stavka->jedinicnaCena)) {
            $greske[] = 'Jedinična cena mora biti broj.';
        }

        if ($stavka->jedinicnaCena <= 0) {
            $greske[] = 'Jedinična cena mora biti veća od nule.';
        }

        if (!is_numeric($stavka->popustProcenat)) {
            $greske[] = 'Popust mora biti broj.';
        }

        if ($stavka->popustProcenat < 0 || $stavka->popustProcenat > 100) {
            $greske[] = 'Popust mora biti između 0 i 100 procenata.';
        }

        if (isset($vecVidjeniArtikli[$stavka->artikal->sifraArtikla])) {
            $greske[] = 'Isti artikal nije moguće uneti više puta u jednoj porudžbini.';
        } else {
            $vecVidjeniArtikli[$stavka->artikal->sifraArtikla] = true;
        }

        $raspolozivo = $validacijaObjekat->DajBrojDostupnihKomada($stavka->artikal->sifraArtikla);
        if (isset($dodatniLager[$stavka->artikal->sifraArtikla])) {
            $raspolozivo += (int) $dodatniLager[$stavka->artikal->sifraArtikla];
        }

        if ($raspolozivo < (int) $stavka->kolicina) {
            $greske[] = 'Za artikal ' . $stavka->artikal->nazivArtikla . ' nema dovoljno komada na lageru.';
        }
    }

    return array_values(array_unique($greske));
}

function podaciFormeIzPregledaPorudzbine($red)
{
    return array(
        'brojPorudzbine' => isset($red['BrojPorudzbine']) ? $red['BrojPorudzbine'] : '',
        'kupac' => isset($red['Kupac']) ? $red['Kupac'] : '',
        'emailKupca' => isset($red['EmailKupca']) ? $red['EmailKupca'] : '',
        'datumPorudzbine' => isset($red['DatumPorudzbine']) ? $red['DatumPorudzbine'] : date('Y-m-d'),
        'statusPorudzbine' => isset($red['StatusPorudzbine']) ? $red['StatusPorudzbine'] : 'Nova',
        'nacinPlacanja' => isset($red['NacinPlacanja']) ? $red['NacinPlacanja'] : 'Kartica',
        'napomena' => isset($red['Napomena']) ? $red['Napomena'] : '',
    );
}
?>
