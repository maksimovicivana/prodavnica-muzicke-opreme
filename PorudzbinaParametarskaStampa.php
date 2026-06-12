<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$naslovStranice = 'Parametarska štampa';
$opisStranice = 'Unesite broj porudžbine i otvorite detaljan dokument u zasebnom prikazu za štampu.';
$prikaziMeni = true;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbinaParametarskaStampaSadrzaj.php';
include __DIR__ . '/delovi/layoutKraj.php';
