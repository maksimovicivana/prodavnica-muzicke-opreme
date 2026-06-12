<?php
$izdvojeniArtikli = isset($izdvojeniArtikli) && is_array($izdvojeniArtikli) ? $izdvojeniArtikli : array();
?>
<section class="kartica-panela">
    <div class="zaglavlje-panela">
        <div>
            <h2>Digitalna evidencija za prodavnicu muzičke opreme</h2>
        </div>
        <a href="OperaterPrijava.php" class="dugme">Otvori radni panel</a>
    </div>

    <section class="kartica-panela">
        <div class="zaglavlje-panela">
            <div>
                <h2>Izdvojeni artikli iz šifarnika</h2>
                <p>Javni pregled nekoliko artikala koje zaposleni koristi pri formiranju porudžbina.</p>
            </div>
        </div>

        <?php if (count($izdvojeniArtikli) === 0) { ?>
            <div class="prazan-prikaz">Baza trenutno nije dostupna ili šifarnik artikala još nije popunjen.</div>
        <?php } else { ?>
            <div class="mreza-kartica">
                <?php foreach ($izdvojeniArtikli as $artikal) { ?>
                    <article class="kartica-artikla">
                        <div class="meta-artikla">
                            <span><?php echo bezbedanTekst($artikal['Kategorija']); ?></span>
                            <span><?php echo bezbedanTekst($artikal['Brend']); ?></span>
                        </div>
                        <h3><?php echo bezbedanTekst($artikal['NazivArtikla']); ?></h3>
                        <p><?php echo bezbedanTekst($artikal['Opis']); ?></p>
                        <div class="meta-artikla">
                            <strong class="cena-artikla"><?php echo bezbedanTekst(formatirajValutu($artikal['Cena'])); ?></strong>
                            <span>Lager: <?php echo bezbedanTekst($artikal['StanjeNaLageru']); ?></span>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>
    </section>
</section>