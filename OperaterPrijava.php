<?php
require_once __DIR__ . '/Aplikacija.php';

pokreniSesiju();
if (!empty($_SESSION['korisnik'])) {
    preusmeri('KontrolnaTabla.php');
}

$naslovStranice = 'Prijava zaposlenog';
$opisStranice = 'Prijavite se kako biste unosili, pratili i ažurirali porudžbine prodavnice.';
$javniPrikaz = true;
$prikaziMeni = false;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/operaterPrijavaSadrzaj.php';
include __DIR__ . '/delovi/layoutKraj.php';
