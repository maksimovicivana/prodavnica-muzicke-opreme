<?php
echo '<style>
:root {
    --pozadina: #f4efe7;
    --blaga-pozadina: #eae1d2;
    --povrsina: #ffffff;
    --svetla-povrsina: #ffffff;
    --ivica-povrsine: rgba(170, 132, 78, 0.18);
    --tekst: #2e261d;
    --taman-tekst: #1e1b18;
    --priguseno: #716354;
    --akcenat: #d18a2f;
    --jak-akcenat: #b87422;
    --blag-akcenat: #f2e0c4;
    --opasnost: #b94b43;
    --uspeh: #3f8f67;
    --info: #3f7aa5;
    --neutralno: #5f6d79;
    --senka: 0 18px 40px rgba(78, 57, 31, 0.12);
    --radius-xl: 28px;
    --radius-lg: 20px;
    --radius-md: 14px;
}

* {
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    min-height: 100%;
}

body {
    font-family: "Segoe UI", "Trebuchet MS", sans-serif;
    color: var(--tekst);
    background: linear-gradient(180deg, #f7f1e7 0%, #f1eadf 100%);
}

.okvir-aplikacije {
    position: relative;
    width: min(1200px, calc(100% - 32px));
    margin: 20px auto;
    padding: 24px;
    border: 1px solid rgba(101, 76, 44, 0.08);
    border-radius: 34px;
    background: rgba(255, 252, 247, 0.96);
    box-shadow: var(--senka);
}

.okvir-aplikacije-za-stampu {
    width: min(1100px, calc(100% - 24px));
    background: #ffffff;
    color: var(--taman-tekst);
}

.zaglavlje-aplikacije {
    display: flex;
    justify-content: space-between;
    gap: 24px;
    align-items: flex-start;
    padding: 18px 20px 24px;
    border-radius: var(--radius-xl);
    background: linear-gradient(135deg, #fffaf2, #f5ecde);
    border: 1px solid rgba(170, 132, 78, 0.14);
}

.natpis-iznad-naslova,
.uvodni-natpis {
    margin: 0 0 8px;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--jak-akcenat);
    font-size: 0.74rem;
}

.glavni-naslov {
    display: inline-block;
    margin-bottom: 8px;
    color: #2d241b;
    font-family: "Palatino Linotype", "Book Antiqua", serif;
    font-size: clamp(1.7rem, 2.6vw, 2.5rem);
    font-weight: 700;
    text-decoration: none;
}

.podnaslov-naslova {
    max-width: 640px;
    color: var(--priguseno);
    line-height: 1.6;
}

.gornja-navigacija {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.gornja-navigacija a,
.korisnik-gornje-navigacije {
    display: inline-flex;
    align-items: center;
    min-height: 42px;
    padding: 0 16px;
    border-radius: 999px;
    border: 1px solid rgba(170, 132, 78, 0.18);
    color: var(--tekst);
    text-decoration: none;
    background: rgba(255, 255, 255, 0.8);
}

.gornja-navigacija a:hover {
    border-color: rgba(170, 132, 78, 0.34);
    color: #1f1a15;
}

.korisnik-gornje-navigacije {
    color: var(--blag-akcenat);
}

.uvodni-blok {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin: 24px 0;
    padding: 28px;
    border-radius: var(--radius-xl);
    background: linear-gradient(135deg, #f8efe0, #f3e6d2);
    color: var(--taman-tekst);
}

.uvodni-blok h1 {
    margin: 0 0 12px;
    font-family: "Palatino Linotype", "Book Antiqua", serif;
    font-size: clamp(1.8rem, 3vw, 2.8rem);
}

.uvodni-blok p {
    margin: 0;
    line-height: 1.7;
}

.naglasak-uvoda {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 14px;
}

.linija-naglaska {
    width: 100%;
    height: 6px;
    border-radius: 999px;
    background: linear-gradient(90deg, #1d2933 0%, #d18a2f 100%);
}

.tekst-naglaska {
    padding: 18px;
    border-radius: var(--radius-lg);
    background: rgba(255, 255, 255, 0.72);
    color: var(--taman-tekst);
    line-height: 1.7;
}

.poruka-sistema {
    margin: 0 0 24px;
    padding: 16px 18px;
    border-radius: var(--radius-md);
    border: 1px solid transparent;
}

.poruka-uspeh {
    background: rgba(63, 143, 103, 0.18);
    border-color: rgba(63, 143, 103, 0.45);
}

.poruka-greska {
    background: rgba(185, 75, 67, 0.18);
    border-color: rgba(185, 75, 67, 0.45);
}

.raspored-stranice {
    display: block;
}

.raspored-stranice-sa-menijem {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 24px;
}

.kartica-menija,
.povrsina-sadrzaja,
.kartica-panela {
    border-radius: var(--radius-xl);
}

.kartica-menija {
    padding: 24px 20px;
    background: #fffaf4;
    border: 1px solid rgba(101, 76, 44, 0.08);
    position: sticky;
    top: 20px;
    height: fit-content;
}

.kartica-menija h2 {
    margin: 0 0 18px;
    font-family: "Palatino Linotype", "Book Antiqua", serif;
}

.meni-sa-strane {
    display: grid;
    gap: 10px;
}

.meni-sa-strane a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    border-radius: var(--radius-md);
    color: var(--tekst);
    text-decoration: none;
    background: rgba(255,255,255,0.84);
    border: 1px solid rgba(101, 76, 44, 0.06);
}

.meni-sa-strane a:hover,
.meni-sa-strane a.is-active {
    border-color: rgba(240, 180, 95, 0.3);
    background: rgba(240, 180, 95, 0.09);
}

.povrsina-sadrzaja {
    min-height: 420px;
    min-width: 0;
}

.kartica-panela {
    padding: 24px;
    background: rgba(245, 239, 227, 0.97);
    color: var(--taman-tekst);
    border: 1px solid rgba(36, 30, 21, 0.08);
    min-width: 0;
}

.kartica-panela + .kartica-panela {
    margin-top: 20px;
}

.kartica-panela-za-stampu {
    background: #ffffff;
    padding: 8px 0 0;
}

.zaglavlje-panela,
.zaglavlje-stavki,
.rezime-porudzbine,
.akcije-forme,
.traka-filtera,
.mreza-statistika,
.mreza-kartica,
.mreza-mogucnosti,
.mreza-detalja,
.zaglavlje-stampe {
    display: grid;
    gap: 16px;
}

.zaglavlje-panela,
.zaglavlje-stavki,
.rezime-porudzbine,
.akcije-forme {
    grid-template-columns: 1fr auto;
    align-items: center;
}

.zaglavlje-panela h2,
.zaglavlje-stavki h3,
.kartica-detalja h3,
.kartica-statistike h3,
.kartica-mogucnosti h3 {
    margin: 0 0 8px;
    font-family: "Palatino Linotype", "Book Antiqua", serif;
}

.zaglavlje-panela p,
.zaglavlje-stavki p,
.kartica-mogucnosti p,
.kartica-statistike p,
.kartica-detalja p {
    margin: 0;
    line-height: 1.6;
}

.napomena-panela {
    padding: 12px 16px;
    border-radius: var(--radius-md);
    background: rgba(209, 138, 47, 0.12);
    color: #6a451a;
    max-width: 340px;
}

.mreza-statistika,
.mreza-kartica,
.mreza-mogucnosti,
.mreza-detalja {
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    margin-top: 18px;
}

.kartica-statistike,
.kartica-mogucnosti,
.kartica-detalja,
.istaknuta-traka {
    padding: 22px;
    border-radius: var(--radius-lg);
    background: linear-gradient(145deg, rgba(255, 253, 248, 0.98), rgba(247, 240, 228, 0.96));
    color: var(--taman-tekst);
    border: 1px solid rgba(101, 76, 44, 0.08);
}

.kartica-statistike strong {
    display: block;
    margin-top: 18px;
    color: #8f571c;
    font-size: 2rem;
}

.istaknuta-traka {
    margin-top: 20px;
    background: linear-gradient(135deg, #f0d7ae, #e9c58b);
    color: var(--taman-tekst);
}

.istaknuta-traka p {
    margin: 0;
    line-height: 1.7;
}

.mreza-forme {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.mreza-forme-puna {
    grid-column: 1 / -1;
}

label span {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #463628;
}

input,
select,
textarea,
button {
    font: inherit;
}

input,
select,
textarea {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(67, 53, 37, 0.16);
    background: #fffdfa;
    color: var(--taman-tekst);
}

textarea {
    resize: vertical;
}

input:focus,
select:focus,
textarea:focus {
    outline: 2px solid rgba(209, 138, 47, 0.26);
    border-color: rgba(209, 138, 47, 0.45);
}

.dugme {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 18px;
    border-radius: 999px;
    border: 1px solid transparent;
    background: linear-gradient(135deg, #d18a2f, #b96b20);
    color: #fffdf8;
    text-decoration: none;
    cursor: pointer;
}

.dugme:hover {
    filter: brightness(1.03);
}

.dugme-sporedno {
    background: #1b2a35;
    color: #f7f2ea;
}

.dugme-diskretno {
    background: transparent;
    color: #403123;
    border-color: rgba(64, 49, 35, 0.16);
}

.dugme-opasnost {
    background: #b94b43;
}

.omot-tabele {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.tabela-podataka {
    width: 100%;
    min-width: 1060px;
    border-collapse: collapse;
    margin-top: 16px;
    background: #fffdf8;
}

.tabela-podataka th,
.tabela-podataka td {
    padding: 14px 12px;
    border-bottom: 1px solid rgba(60, 46, 30, 0.09);
    vertical-align: top;
    text-align: left;
}

.tabela-podataka th {
    color: #6a4a24;
    font-size: 0.86rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.col-broj {
    width: 220px;
}

.col-datum,
.col-placanje,
.col-stavke,
.col-ukupno,
.col-akcije {
    white-space: nowrap;
}

.col-datum {
    width: 130px;
}

.col-status {
    width: 150px;
}

.col-placanje {
    width: 130px;
}

.col-stavke {
    width: 80px;
}

.col-ukupno {
    width: 150px;
}

.col-akcije {
    width: 132px;
}

.broj-porudzbine {
    display: inline-block;
    line-height: 1.35;
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}

.prigusen-tekst {
    color: #776757;
    font-size: 0.92rem;
}

.gomila-akcija {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
}

.gomila-akcija form {
    margin: 0;
}

.gomila-akcija .dugme {
    min-height: 38px;
    padding: 0 14px;
}

.traka-filtera {
    grid-template-columns: minmax(0, 2fr) minmax(220px, 1fr) auto;
    align-items: end;
}

.akcije-filtera {
    display: flex;
    gap: 10px;
}

.status-bedz {
    display: inline-flex;
    align-items: center;
    min-height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 0.92rem;
    font-weight: 600;
}

.bedz-neutralan {
    background: rgba(95, 109, 121, 0.14);
    color: #41505c;
}

.bedz-topao {
    background: rgba(209, 138, 47, 0.14);
    color: #935d16;
}

.bedz-obavestenje {
    background: rgba(63, 122, 165, 0.14);
    color: #29597d;
}

.bedz-uspeh {
    background: rgba(63, 143, 103, 0.14);
    color: #256b4a;
}

.rezime-porudzbine-kutija {
    display: inline-grid;
    justify-items: end;
    gap: 6px;
    padding: 14px 18px;
    border-radius: var(--radius-lg);
    background: rgba(27, 42, 53, 0.07);
}

.rezime-porudzbine-kutija strong {
    font-size: 1.25rem;
}

.poruka-u-redu {
    min-height: 24px;
    color: #9b2f2f;
}

.table-total-label,
.table-total-value {
    font-weight: 700;
}

.kartica-detalja {
    color: var(--taman-tekst);
    background: rgba(27, 42, 53, 0.07);
}

.zaglavlje-stampe {
    grid-template-columns: 1fr auto;
    align-items: start;
    margin-bottom: 18px;
}

.meta-stampe {
    display: grid;
    gap: 8px;
    justify-items: end;
    color: #4f4235;
}

.podnozje-aplikacije {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    margin-top: 24px;
    padding: 18px 20px 4px;
    color: var(--priguseno);
    font-size: 0.95rem;
}

.prazan-prikaz {
    padding: 26px;
    border-radius: var(--radius-lg);
    background: rgba(27, 42, 53, 0.07);
    color: #4a3f35;
}

.kartica-artikla {
    display: grid;
    gap: 14px;
    padding: 18px;
    border-radius: var(--radius-lg);
    background: rgba(27, 42, 53, 0.07);
}

.meta-artikla {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    color: #6f5f4e;
}

.cena-artikla {
    font-size: 1.2rem;
    color: #7d4b11;
    font-weight: 700;
}

.telo-stampe .zaglavlje-aplikacije,
.telo-stampe .uvodni-blok,
.telo-stampe .podnozje-aplikacije,
.telo-stampe .kartica-menija,
.telo-stampe .gornja-navigacija {
    box-shadow: none;
}

@media (max-width: 960px) {
    .raspored-stranice-sa-menijem {
        grid-template-columns: 1fr;
    }

    .kartica-menija {
        position: static;
    }

    .uvodni-blok,
    .zaglavlje-panela,
    .zaglavlje-stavki,
    .rezime-porudzbine,
    .akcije-forme,
    .zaglavlje-stampe,
    .traka-filtera {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 720px) {
    .okvir-aplikacije {
        width: min(100% - 16px, 1200px);
        padding: 16px;
        border-radius: 24px;
    }

    .zaglavlje-aplikacije {
        padding: 18px;
    }

    .mreza-forme {
        grid-template-columns: 1fr;
    }

    .tabela-podataka th,
    .tabela-podataka td {
        padding: 12px 10px;
        font-size: 0.95rem;
    }

    .gornja-navigacija {
        justify-content: flex-start;
    }

    .podnozje-aplikacije {
        flex-direction: column;
    }
}

@media print {
    body {
        background: #ffffff;
        color: #000000;
    }

    .etapa-aplikacije,
    .uvodni-blok,
    .kartica-menija,
    .poruka-sistema,
    .traka-filtera,
    .dugme,
    .gornja-navigacija,
    .podnozje-aplikacije {
        display: none !important;
    }

    .okvir-aplikacije,
    .kartica-panela {
        width: 100%;
        margin: 0;
        padding: 0;
        background: #ffffff;
        color: #000000;
        border: 0;
        box-shadow: none;
    }
}
</style>';
?>
