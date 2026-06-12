<section class="kartica-panela">
    <div class="zaglavlje-panela">
        <div>
            <h2>Parametarska štampa porudžbine</h2>
            <p>Unesite broj porudžbine i otvorite detaljan dokument spreman za štampu.</p>
        </div>
    </div>

    <form action="StampaPodatakaOPorudzbini.php" method="post" target="_blank" class="mreza-forme">
        <label>
            <span>Broj porudžbine</span>
            <input type="text" name="BrojPorudzbineFilter" placeholder="npr. POR-20260607-123045" pattern="POR-[0-9]{8}-[0-9]{6}" title="Primer: POR-20260607-123045" required>
        </label>
        <div class="akcije-forme">
            <button type="submit" class="dugme">Pripremi za štampu</button>
        </div>
    </form>
</section>
