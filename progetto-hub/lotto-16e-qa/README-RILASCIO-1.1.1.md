# Candidato PDB Erbario Biblico 1.1.1 — 28/11/2026
Stato: quattro file sostitutivi versionati, NON pacchetto installabile, NON distribuito.
Obiettivo: un solo aggiornamento grafico, conservando il tema 1.1.0 originale e tutte le correzioni delle didascalie.

| Candidato in questa cartella | Destinazione relativa alla radice del tema |
|---|---|
| front-page-1.1.1-candidato.php | front-page.php |
| hub-template-1.1.1-candidato.php | page-templates/hub.php |
| home-atlas-1.1.1-candidato.css | assets/home-atlas.css |
| hub-editorial-1.1.1-candidato.css | assets/hub-editorial.css |

Il candidato front-page parte dal sorgente accessibilità 16C, incorpora directory alfabetica dinamica, conserva prime nove card e raggruppa elenco completo in details, usa get_term_link e preserva nomi. Simulazione JS sulle 70 famiglie live: 70/70 ID distinti e raggruppati, 18 iniziali, zero fallback; non test PHP integrato. Versioni CSS enqueue 1.1.1. Patch tabelle CSS già collaudata su fixture, non sito reale. 20 wrapper su 8 pagine live aggiornati con role region/aria-label/tabindex; sorgenti prima/dopo (778 versione dopo) archiviati, confronto inverso e rilettura API con invarianti SEO. Nessuna modifica CPT.
 
Prima di creare ZIP: acquisire archivio integrale esatto della versione attiva (backup/ZIP locale 1.1.0). La precedente materializzazione del file in Libreria non era autorizzata; non aggirare il blocco. Confrontare i quattro file originali con le basi Git e preservare ogni differenza attiva non prevista. Non ricostruire il tema da un overlay incompleto. Verificare tutte le dipendenze, lint PHP completo, versione style.css e costanti eventualmente presenti, directory distinta per conservare rollback, collaudo staging. Non distribuire file parziali come tema. Dopo installazione, verificare home, 20 tabelle, indici, 70 famiglie, copertine/didascalie, tastiera e mobile; se regressioni riattivare tema precedente. L'utente non deve installare il CSS scaricato separatamente.
