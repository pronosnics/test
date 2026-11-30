# R04-G01 — verbale inventario e riconciliazione generale (30/11/2026)

## Perimetro e metodo
Sola lettura WordPress, scritture esclusivamente nei registri GitHub. Approvazione dell'utente G01 nel quadro G01–G05. Riletti 13 audit conclusivi L01–L13, 54 snapshot principali in JSON, preflight residuo L08–L13 e matrice L13, journal selezionati per risolvere la composizione dei conteggi. Registrate le SHA dei blob effettivamente ottenuti, 11 snapshot con blob esplicitamente coincidente nella stessa riga del registro; per gli altri il registro riporta il riferimento al file e spesso il commit, non si dichiara perciò confronto a quel commit per tutti i file. Non è stato svolto un confronto byte per byte di ogni journal e supplemento storico. L09B Lawsonia resta documentata retrospettivamente, non attestazione del suo snapshot autonomo originario.

## Conteggi
| Lotto | Monografie | Nuove fonti | Nuovi link documentati | Relazioni originali | Relazioni finali | SHA audit |
|---|---:|---:|---:|---:|---:|---|
| R04-L01 | 8 | 4 | 11 | 95 | 106 | 96793bfa5ef8f08fc30086a45c2c0ab7ad32b7d2 |
| R04-L02 | 4 | 6 | 12 | 31 | 43 | 8ce428c88b709578d71fb11552eb38dfbf171526 |
| R04-L03 | 6 | 8 | 16 | 87 | 103 | ff61e17d4c19ffe8dd94c8a7c25ee64b21d24ef6 |
| R04-L04 | 6 | 8 | 16 | 89 | 105 | 72d9283b77c734449da645b0d27fcf3dd5d03ac8 |
| R04-L05 | 6 | 8 | 16 | 46 | 62 | f5b73581dc9310db8a5d72517f467b30c8df00b6 |
| R04-L06 | 7 | 10 | 25 | 61 | 86 | ff11aaae60ba99fdb160719085b87a5763bdff77 |
| R04-L07 | 8 | 14 | 31 | 68 | 99 | 850851af759a580f54b341f3162413a107aaa236 |
| R04-L08 | 10 | 11 | 24 | 100 | 124 | e4c52e565db04376cc1f691f95c87b5a7f9ae4a4 |
| R04-L09 | 12 | 14 | 28 | 163 | 191 | 426f7f1e1dc3d03a4b0473457ba4e34a38704d4f |
| R04-L10 | 16 | 12 | 28 | 153 | 181 | 175646586935def7f79274518a2d918cb839c682 |
| R04-L11 | 22 | 17 | 53 | 286 | 339 | 7b4a9803e60585adf648ce641cb9901106603726 |
| R04-L12 | 21 | 31 | 72 | 186 | 258 | 70ce3d49ded6719906fbcc16dfb3a03ab4b9bb71 |
| R04-L13 | 34 | 53 | 131 | 323 | 454 | eb39578a9bcc3fd8ef0874fa06f7864fe2c5742f |
| Totale | 160 | 196 | 463 | 1688 | 2151 | — |

- 160 ID monografia distinti (81 botaniche, 79 medicinali), 160/160 publish verificati ora via atlas-list; 159 aggiornati secondo i verbali, 1 controllato senza scrittura (#1369 Conium, L01). Nessuna sovrapposizione fra lotti. Non conteggio delle singole operazioni di update o delle specie distinte.
- 196 ID fonte nuovi distinti, 196/196 publish verificati ora tramite inventario paginato; le fonti riutilizzate/completate non contate come nuove. Identità del record WordPress non prova unicità bibliografica del lavoro scientifico.
- 463 ID relazioni nuovi documentati, intervalli contigui #6394–6856, nessuna sovrapposizione. Per L01–L12 il conteggio è da verbali e intervalli, non nuova rilettura individuale live di ogni link; L13 ha precedente riconciliazione live 131/131. 1688/2151 sono somme del perimetro dei 160 record al momento dei rispettivi audit, non inventario simultaneo dell'intero sito.
- Esempi che non aumentano le 196 nuove pubblicazioni: L01 riuso #8849–8851; L06 #8973 e #8937/#8986 condivise; L08 #2164 integrata e #6184/#6186 riutilizzate; L10 #8930 riusata; L11 cinque completamenti documentati (#2824,#2960,#3005,#5238,#8668); L12 31 nuove, sette completate (#3121,#4978,#3608,#3609,#3642,#5835,#4789), un riuso #7278; L13 fonti preesistenti e condivise conteggiate a parte nei rispettivi audit. Conteggio esaustivo univoco di tutte le fonti riutilizzate/completate e mappa link→fonte/oggetto richiedono G02 (anche la stessa fonte può ricorrere in più lotti). Nessuna fusione o cancellazione.
- L02 piano 4b3327ba-c888-4512-9693-c2846d288d09: journal amministrativo live applied per #485/#490; sono due rettifiche di relazioni già esistenti, non due nuovi link. Stato pending corrente nullo; non si deduce lo stato storico di piani estranei. #2602 resta aperta.

## Riconciliazione del perimetro pianificato
- M20: 199 medicinali distinti (198 pubblicati e bozza #5599). Inventario live ora 199, 198 pubblicati, 1 bozza #5599; 243 botaniche. Non equivale a verifica scientifica di tutte le schede.
- 58 medicinali distinti nel preflight residuo L08–L13, coperti esattamente nei lotti previsti (5+6+8+11+11+17). Nessun assente o extra. Le altre 21 medicinali del perimetro R04 erano nei lotti L01–L07. La matrice L13 17/17 è esattamente riconciliata.
- Fonte draft #3415 (Kozuharova et al., Asteraceae alimentari), unica bozza fonte restituita, estranea ai 196 ID R04; mantenuta. Nessuna bozza fra le nuove fonti approvate R04. Bozza medicinale #5599 preservata. R07 dossiers mancanti e campi strutturati R05/R06 non riaperti.

## Esito e passaggio
G01 completato per inventario, ricostruzione documentaria e riconciliazione contatori: 13/13 lotti, zero scarti numerici dei contatori registrati, 58/58 residui programmati. Riserva metodologica: 160 esprime perimetro controllato, non 160 scritture. Non certifica la corrispondenza live di tutti i testi, metadati o relazioni L01–L12, né completa collazione di ogni fonte e journal supplementare; attività G02/G03. Tutte le riserve scientifiche, bibliografiche, tecniche, precedenti e HTTP/SEO restano aperte; in G04 consolidarle con criteri probatori. Non avviare R05/R06 prima del verbale G05 e dell'approvazione utente.

## Evidenze
- [Inventario per ID](APPARATI_A3_R04_G01_INVENTARIO_ID_2026-11-30.json) blob 416f010f63163801c5cc90ffd2bdbe05b172fa1a, commit 1545a1492471444bcd24cbbc54552278be5f4069.
- [Manifest snapshot e matrici](APPARATI_A3_R04_G01_SNAPSHOT_MATRICE_2026-11-30.json) blob 17fbc744afe051af178d7b20ca51fc22526073ea, commit 362eef03ff81d4fd40e956464ed106faff734f66.
- [Piano G01–G05](APPARATI_A3_R04_AUDIT_GENERALE_PIANO_2026-11-30.md).
- [Riconciliazione L13](APPARATI_A3_R04_L13_FINAL_RECONCILIATION_2026-11-30.json).
