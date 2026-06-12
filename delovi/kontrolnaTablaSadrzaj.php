<section class="kartica-panela">
    <div class="zaglavlje-panela">
        <div>
            <h2>Kontrolna tabla prodavnice</h2>
            <p>Brz pregled stanja šifarnika, broja porudžbina i najvažnijih akcija za rad u aplikaciji.</p>
        </div>
    </div>

    <div class="mreza-statistika">
        <article class="kartica-statistike">
            <h3>Aktivni artikli</h3>
            <p>Ukupan broj artikala iz šifarnika koji se mogu dodavati u porudžbine.</p>
            <strong><?php echo bezbedanTekst($brojArtikala); ?></strong>
        </article>
        <article class="kartica-statistike">
            <h3>Evidentirane porudžbine</h3>
            <p>Ukupan broj porudžbina koje su trenutno evidentirane u sistemu.</p>
            <strong><?php echo bezbedanTekst($brojPorudzbina); ?></strong>
        </article>
        <article class="kartica-statistike">
            <h3>Poslednji status</h3>
            <p>Najzastupljeniji operativni korak u trenutnom radu sa porudžbinama.</p>
            <strong><?php echo bezbedanTekst($istaknutiStatus); ?></strong>
        </article>
    </div>

    <div class="mreza-kartica">
        <article class="kartica-mogucnosti">
            <h3>Unos porudžbine</h3>
            <p>Jednostavan unos porudžbine i svih njenih stavki uz proveru dostupne količine.</p>
            <a class="dugme" href="PorudzbinaUnos.php">Otvori formu</a>
        </article>
        <article class="kartica-mogucnosti">
            <h3>Arhiva i štampa</h3>
            <p>Filtriranje, izmena, brisanje, tabelarni pregled i parametarska štampa pojedinačne porudžbine.</p>
            <a class="dugme" href="PorudzbineLista.php">Otvori arhivu</a>
        </article>
    </div>
</section>

