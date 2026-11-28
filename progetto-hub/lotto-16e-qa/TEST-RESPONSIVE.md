# 16E.3 — correzione CSS candidata
Non installata sul sito. CSS circoscritto a .pdbhub, tabelle native (nessuna colonna nascosta) e indici interni.
Test realmente eseguito in Chromium locale/Playwright su fixture del template, con tabelle di 2, 3, 4 colonne, testo scientifico e RTL, non HTML pubblico né CSS completo attivo.

| viewport px | documento px | contenitore px | larghezza interna 2/3/4 colonne px |
|---|---|---|---|
| 320 | 320 | 280 | 280 / 464 / 576 |
| 390 | 390 | 350 | 350 / 464 / 576 |
| 600 | 600 | 552 | 552 / 552 / 576 |
| 768 | 768 | 707 | 707 / 707 / 707 |
| 1280 | 1280 | 1084 | 1084 / 1084 / 1084 |

15/15 tabelle fixture contenute entro viewport; overflow confinato allo scroll wrapper. 5/5 aperture indice con Enter e navigazione ancora; focus wrapper 5/5 con tabindex esplicito nella fixture, non ancora presente nelle pagine. Il primo test a 600px imponeva erroneamente scroll anche alla tabella 3 colonne già contenuta: corretto l'assert, non il CSS. Nessuna certificazione WCAG o QA browser pubblico.
Prossimo: rendere i wrapper nominati e raggiungibili da tastiera; installare CSS e patch contatori tramite procedura autorizzata; collaudare DOM e layout reale. Non sovrascrivere il tema attivo.
