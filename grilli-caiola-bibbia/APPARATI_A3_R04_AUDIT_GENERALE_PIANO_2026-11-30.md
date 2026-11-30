# Piano audit generale conclusivo R04 — 30 novembre 2026

Stato: predisposto, non avviato. R04-L13 chiuso editorialmente con riserve; nessuna chiusura scientifica incondizionata. R05/R06 non avviati.

## Obiettivi e perimetro
Riconciliare R04-L01–L13 con roadmap, registro A.3, audit medicinali, snapshot, journal di approvazione/pubblicazione, verbali finali e supplementi. Cumulato dichiarato: 160 monografie, 196 nuove fonti, 463 collegamenti, zero medicinali residui programmati; sono contatori di registro, da ricontare per ID univoci e distinguere modifiche successive, riuso, rettifiche e sovrapposizioni. R04-L13 è già riconciliato live: 17 coppie, 34 monografie, 53 fonti nuove pubblicate, 131 nuovi link, 323 relazioni originali, 454 finali.

## G01 — inventario e riconciliazione
- Inventario dei 13 lotti e sottolotti, ultimi journal applicati e snapshot con SHA. Mappare ID botanico/medicinale e livello di evidenza; confrontare perimetro M01–M20 e priorità P1/P2 senza assimilare inventario globale a perimetro R04.
- Ricontare distintamente ID monografie, nuove fonti e nuovi link, riusi, completamenti, eventuali sovrapposizioni e cancellazioni autorizzate. Separare conteggi editoriali da entità uniche; evidenziare scarti.
- Individuare eventuali bozze residue o approvazioni non applicate, preservare la bozza #5599 e piani estranei a R04.

## G02 — integrità tecnica e bibliografica live
- Per lotti piccoli, confrontare status, HTML, meta e relazioni di ogni record con l'ultimo checkpoint valido, incluse rettifiche autorizzate. Verificare che relazioni originali siano conservate e nuove relazioni puntino a record esistenti, pubblicati e pertinenti. Verificare fonti nuove e fonti riutilizzate/completate; identificare DOI/PMID omonimi e duplicati reali senza cancellare localizzatori distinti.
- Confrontare ID del medicinale con pdb_plant_id; tassonomia, organo, preparato, specie e livello di evidenza. Tenere separata la riserva tecnica #2602, documentando se il plugin consenta una rettifica tracciata; nessuna applicazione non approvata.
- Nuovo audit locale di tutto il perimetro, H1, note interne, ALT e warning. Tentare audit HTTP pubblico e head SEO con strumenti disponibili; se non certificabili, segnalarlo e non confondere renderer locale con HTTP.

## G03 — audit scientifico e tossicologico
- Prima P1 (tossicità grave, gravidanza/allattamento, minori, interazioni, segnalazioni cliniche), poi altre priorità. Per ogni affermazione rilevante controllare localizzatore, fonte primaria, taxon, organo, estratto e via, popolazione, endpoint, studio negativo/positivo, limiti e trasferibilità. Separare casi clinici, RCT, rassegne, animali, in vitro, tradizione e ambito normativo; non trasformare associazioni o assenza di significatività in causalità/equivalenza.
- Verificare versioni ufficiali e data dei documenti istituzionali, distinguendo EMA uso tradizionale/ben consolidato da EFSA alimento/mangime; distinguere indicazioni di specie affini. Nessuna posologia o istruzione di automedicazione.
- Riesaminare metadati bibliografici e claim ad alta priorità direttamente sulle fonti, senza dichiarare collazionato ciò che è accessibile soltanto come abstract. Annotare risultati discordanti, termini chimici da verificare, incongruenze e fonti non accessibili.

## G04 — registro riserve unico
- Consolidare tutte le riserve da L01–L13 e dalle fasi precedenti, senza chiuderle automaticamente. Per ognuna ID, fonte/claim, tipo (scientifica, bibliografica, tecnica), priorità, tentativi e prova mancante, stato e criterio di chiusura.
- Priorità documentarie note: Baytop–Sütlüpınar 1977, Babiker (1983/1988), Bate-Smith 1968, Evenari 1973, PDF/integrazioni/voucher non collazionati, discordanza etica Baghlaf, fascicolo Abudoleh, #2602; elenco non esaustivo, derivare inventario completo dai journal. Non chiudere una riserva in assenza della prova richiesta.

## G05 — verbale generale e passaggio controllato
- Report numerico riconciliato con scarti, tabella per lotto, esiti audit, registro riserve, proposte rettifiche motivate, link a checkpoint e hash. Distinguere chiusura del perimetro editoriale da completezza documentaria.
- Rettifiche materiali o nuove pubblicazioni: piano esplicito, approvazione, snapshot, expected_modified_gmt e readback; nessuna cancellazione automatica.
- Solo dopo verifica e approvazione dell'utente, decidere chiusura generale R04 con riserve e passaggio alle fasi R05/R06 secondo roadmap. Nessuna modifica anticipata a campi strutturati, date, SEO, media o altri apparati.

Criterio di completamento: perimetro e contatori riconciliati o scarti motivati; nessuna differenza live non spiegata; ogni riserva classificata e mantenuta o chiusa con prova; verbale e registri riletti dopo salvataggio. Le verifiche non eseguibili rimangono esplicite.
