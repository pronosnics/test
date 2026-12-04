# B06-L02 — specifica candidata (non implementata)
## Scopo e perimetro
Navigazione reciproca nelle schede pubbliche senza nuove asserzioni scientifiche. L01c ha confermato il metadato medicina e due reti di fonti complete; manca sorgente core esatto. Scelta proposta: un solo componente di presentazione riutilizzabile, in integrazione con renderer esistente dopo verifica hook; preferire modifica minima e reversibile, non scegliere ancora plugin/patch.
## Contratto relazionale
- Identificazioni: singola riga ID con plant_id, quote_id e term_id opzionali, source_id, status, explanation, source_locator. Mostrare status della riga, riferimento e fonte, mai certezza globale della pianta. Raggruppare visivamente per destinazione solo conservando tutte le righe/provenienze e stati diversi. Da pianta collegare esplicitamente lemma e passo presenti; da lemma/passo mostrare piante collegate, alternative documentate nello stesso contesto. Nessun prodotto cartesiano fra passi e lemmi, nessuna propagazione transitiva di certezza, nessuna inferenza da titolo o Strong.
- Passage_terms: attestazione registrata autonoma, con nota, non equivale a identificazione botanica. Se una identificazione contiene la coppia ma passage_terms manca, presentare eventualmente il riferimento come contesto dell'identificazione, non come attestazione verificata. Per 7 righe R02 mantenere separate proposte e gate scientifico; menorah è oggetto non fitonimo.
- Medicina: usare soltanto pdb_plant_id valido, tipo pdb_plant pubblicato, non protetto; inversa per valore esatto del meta. Nessun uso di somiglianza del titolo; separare dati storici da evidenze e sicurezza, preservare blocchi clinico-tossicologici. Nessuna inferenza medicinale da condivisione di lemma.
- Fonti: source_citations con object_type verificato e oggetto pubblicato, fonte pubblicata; preservare citazioni/localizzatori distinti, separare fonti dell'identificazione da citazioni della scheda; no conteggio pagine come righe. Non risolvere tre differenze B05 senza indagine.
## UX proposta
Sezione dinamica contestuale nelle singole schede, titolo H2 coerente e link semantici; evitare doppioni di sezioni già presenti (bibbia, nomi, piante, medicina, fonti); eventuale link diretto nella riga/card esistente preferibile a nuovo blocco ridondante. Etichette testuali Consolidata/Probabile/Controversa con nota, non solo colore; distinzione Attestazione testuale / Identificazione proposta / Confronto storico-artistico; nomi scientifici in corsivo, greco/ebraico con lang e direzione appropriata. Omettere sezioni vuote e non inventare link quando null; titolo esplicativo e ancore stabili. Fonte/versetto/lemma accessibili da tastiera, mobile senza overflow. Nessuna nuova immagine.
## Sicurezza e prestazioni
Solo SELECT o API WP di lettura, parametri preparati, id numerici, prefisso DB autorizzato dal core; output esc_html/esc_url e wp_kses per testo ammesso. Controllare post_type, publish, password vuota per sorgente e destinazioni, anche quando amministratore. Non esporre bozze/orfane bloccate, note amministrative o localizzatori non pubblicabili; rispettare limiti esistenti. Caricamento mirato per ID, prefetch batch dei target, paginazione solo se necessaria e deterministica; nessuna cache persistente aggiuntiva senza invalidazione testata. In caso di errore/schema non conforme, mantenere renderer preesistente. Nessun cambiamento head SEO, canonical, body salvato o schema DB.
## Matrice accettazione candidata
1 H7021 #2641/#2642: entrambe piante e stati 348/349 distinti; link #1944→2641 (R01) senza nuova relazione.
2 #63: #308→350 diretto; non creare quote per la riga senza quote_id (R03).
3 #5: #194↔143, non creare lemma fittizio.
4 #25/26/475/598/599: non inventare attestazione mancante, eventuale raccordo distinto previa autorizzazione.
5 #403/404: menorah non è specie; non promuovere Salvia judaica da controversa.
6 Coppie medicina 129/141,143/146,152/156,2639/2640: reciproche; evidenze, sicurezza e testi invariati.
7 Fonte 313 e 4300: tutti 9 legami bidirezionali conservati; liste complete e gestione cap diagnostico.
8 Due righe con stesso target e diversa fonte/localizzatore: entrambe visibili, nessuna fusione scientifica.
9 Null, ID inesistente, tipo errato, privato/bozza/password: niente leak o link falsi.
10 Nessuna duplicazione di pannelli, ancore uniche, navigazione con tastiera, viewport 320/375/768 e desktop, nessun overflow.
11 Verifica confronto completo delle tabelle e dei campi esposti prima/dopo, snapshot e fingerprint, SEO/HTTP, performance comparabile e rollback puntuale.
Tutti i test 1–11 sono criteri candidati, non una suite già eseguita sul nuovo renderer. Gate: ZIP 0.2.15 originale, hash atteso, inventario e sorgenti, verifica punti di estensione e design su ramo separato; approvazione distinta per sviluppo/applicazione, backup prima di scritture, collaudo isolato, nessun deploy automatico.
