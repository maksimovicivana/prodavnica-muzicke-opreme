<?php
$porudzbine = isset($porudzbine) ? $porudzbine : array();
$dozvoliAkcije = isset($dozvoliAkcije) ? $dozvoliAkcije : true;
$naslovListe = isset($naslovListe) ? $naslovListe : 'Arhiva porudžbina';
$opisListe = isset($opisListe) ? $opisListe : 'Pregled svih kreiranih dokumenata uz filtere i brže akcije.';
?>
<section class="kartica-panela">
    <div class="zaglavlje-panela">
        <div>
            <h2><?php echo bezbedanTekst($naslovListe); ?></h2>
            <p><?php echo bezbedanTekst($opisListe); ?></p>
        </div>
        <?php if ($dozvoliAkcije) { ?>
            <a href="PorudzbinaUnos.php" class="dugme">Nova porudžbina</a>
        <?php } ?>
    </div>

    <form method="get" class="traka-filtera">
        <label>
            <span>Pretraga</span>
            <input type="text" name="pretraga" value="<?php echo isset($aktivnaPretraga) ? bezbedanTekst($aktivnaPretraga) : ''; ?>" placeholder="Broj porudžbine, kupac ili e-mail">
        </label>
        <label>
            <span>Status</span>
            <select name="status">
                <option value="">Svi statusi</option>
                <?php foreach (opcijeStatusa() as $statusOpcija) { ?>
                    <option value="<?php echo bezbedanTekst($statusOpcija); ?>"<?php echo (isset($aktivniStatus) && $aktivniStatus === $statusOpcija) ? ' selected' : ''; ?>><?php echo bezbedanTekst($statusOpcija); ?></option>
                <?php } ?>
            </select>
        </label>
        <div class="akcije-filtera">
            <button type="submit" class="dugme dugme-sporedno">Filtriraj</button>
            <a href="<?php echo $dozvoliAkcije ? 'PorudzbineLista.php' : 'PorudzbineStampa.php'; ?>" class="dugme dugme-diskretno">Resetuj</a>
        </div>
    </form>

    <div class="omot-tabele">
        <table class="tabela-podataka">
            <thead>
                <tr>
                    <th class="col-broj">Broj</th>
                    <th>Kupac</th>
                    <th class="col-datum">Datum</th>
                    <th class="col-status">Status</th>
                    <th class="col-placanje">Plaćanje</th>
                    <th>Stavke</th>
                    <th class="col-ukupno">Ukupno</th>
                    <?php if ($dozvoliAkcije) { ?>
                        <th class="col-akcije">Akcije</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php if (count($porudzbine) === 0) { ?>
                    <tr>
                        <td colspan="<?php echo $dozvoliAkcije ? '8' : '7'; ?>">Nema rezultata za zadate kriterijume.</td>
                    </tr>
                <?php } ?>
                <?php foreach ($porudzbine as $red) { ?>
                    <tr>
                        <td class="col-broj"><strong class="broj-porudzbine"><?php echo bezbedanTekst($red['BrojPorudzbine']); ?></strong></td>
                        <td>
                            <?php echo bezbedanTekst($red['Kupac']); ?><br>
                            <span class="prigusen-tekst"><?php echo bezbedanTekst($red['EmailKupca']); ?></span>
                        </td>
                        <td class="col-datum"><?php echo bezbedanTekst(formatirajDatum($red['DatumPorudzbine'])); ?></td>
                        <td class="col-status"><span class="status-bedz <?php echo bezbedanTekst(klasaBedzaStatusa($red['StatusPorudzbine'])); ?>"><?php echo bezbedanTekst($red['StatusPorudzbine']); ?></span></td>
                        <td class="col-placanje"><?php echo bezbedanTekst($red['NacinPlacanja']); ?></td>
                        <td>
                            <strong><?php echo bezbedanTekst($red['BrojStavki']); ?> stavki</strong><br>
                            <span class="prigusen-tekst"><?php echo bezbedanTekst($red['PregledStavki'] !== '' ? $red['PregledStavki'] : 'Nema unetih stavki.'); ?></span>
                        </td>
                        <td class="col-ukupno"><?php echo bezbedanTekst(formatirajValutu($red['UkupanIznos'])); ?></td>
                        <?php if ($dozvoliAkcije) { ?>
                            <td class="col-akcije">
                                <div class="gomila-akcija">
                                    <form method="post" action="PregledPorudzbine.php">
                                        <input type="hidden" name="BrojPorudzbine" value="<?php echo bezbedanTekst($red['BrojPorudzbine']); ?>">
                                        <button type="submit" class="dugme dugme-diskretno">Detalj</button>
                                    </form>
                                    <form method="post" action="PorudzbinaIzmeniForm.php">
                                        <input type="hidden" name="BrojPorudzbine" value="<?php echo bezbedanTekst($red['BrojPorudzbine']); ?>">
                                        <button type="submit" class="dugme dugme-diskretno">Izmeni</button>
                                    </form>
                                    <form method="post" action="StampaPodatakaOPorudzbini.php" target="_blank">
                                        <input type="hidden" name="BrojPorudzbineFilter" value="<?php echo bezbedanTekst($red['BrojPorudzbine']); ?>">
                                        <button type="submit" class="dugme dugme-diskretno">Štampa</button>
                                    </form>
                                    <form method="post" action="PorudzbinaObrisi.php" onsubmit="return confirm('Da li ste sigurni da želite da obrišete porudžbinu?');">
                                        <input type="hidden" name="BrojPorudzbine" value="<?php echo bezbedanTekst($red['BrojPorudzbine']); ?>">
                                        <button type="submit" class="dugme dugme-opasnost">Obriši</button>
                                    </form>
                                </div>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>