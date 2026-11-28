# Tema WordPress

Confrontare archivio Erbario Biblico 1.0.3 e sorgenti attivi.

## Lotto 3 — 28/11/2026
WPVibe site_info conferma tema Erbario Biblico 1.0.3 e plugin attivi incluso UpdraftPlus (non verificato backup recente). Letti front-page.php, functions.php, header.php, footer.php, search.php live e parti di search-seo.php/frontend.php del plugin. Confrontato inventario live (22 file) con ZIP Libreria 1.0.3-p0 (21 file effettivi): live contiene anche pdb-plant-plate-caption.php e hook template_include priorità 121 in functions.php; priorità 120 archivi SEO e landmark main da preservare. Confronto strutturale, non hash integrale; ZIP plugin non materializzabile, sorgenti live selezionati letti. Creata copia WPVibe piante-della-bibbia-theme-wpvibe-draft; modificati solo front-page.php e assets/home-atlas.css, sorgenti salvati in ../prototipo-home/. Nessuna attivazione. Prossimo: menu/footer, responsive effettivo, versionamento cache e rollback verificato.

## Lotto 4 — 28 novembre 2026
Bozza WPVibe: header.php, footer.php e assets/editorial-shell.css aggiornati; mantenuti hook, wp_head/wp_footer e condizione landmark del plugin. Menu WP #3 invariato; aggiunta voce percorsi via template e accesso metodo. Sorgenti salvati in prototipo-home. Nessuna attivazione.

## Lotto 5 — 28 novembre 2026
Modificati solo front-page.php e assets/home-atlas.css nella bozza WPVibe; versione CSS 1.1.0-draft3. Sorgenti aggiornati in prototipo-home. Nessun aggiornamento tema live.

## Lotto 6 — 28 novembre 2026
Creati in bozza WPVibe page-templates/hub.php, page-percorsi-tematici.php, assets/hub-editorial.css; sorgenti archiviati in prototipo-home/. Template editoriale riutilizzabile per pagine, header/footer conservati. Nessun cambiamento tema pubblico.

## Lotto 15A — 28 novembre 2026
WPVibe bozza front-page.php draft5: card dinamiche per 8 hub, status gate, accesso indice quando pubblicato, navigazione per famiglie pubbliche. Footer predisposto per rimandi inversi prima chiusura landmark. Entrambi sorgenti su GitHub. Nessuna attivazione. WPVibe 5 chiamate residue utilizzate, reset non speso.

## 15E.1 — integrazione copertine nel prototipo GitHub, 28 novembre 2026
Audit sorgenti: homepage e shortcode indice leggono già featured dinamicamente; il template hub non mostrava la copertina; CSS plugin max-height 280px limitava le tavole, navigazione rinviava all'ancora home anche con indice pubblicato. Aggiornati sei file in prototipo-home/: front-page.php draft6 (medium_large, cards solo pubbliche non protette, separazione metodologia), page-templates/hub.php draft5 (figure con ALT, caption e cover, nessuna cover nell'indice o contenuto protetto), assets/home-atlas.css, assets/hub-editorial.css (griglie 4/2/1, 2:3 senza ritagli, figure responsiva), header.php e footer.php (indice #8767 solo se pubblico e non protetto, altrimenti ancora home). Commit c4b180b, f8d71bb, 4b536e1, e568688, 6d3c753, 84390e5. Nessun aggiornamento WPVibe: quota 100/100, reset preservato, attuale bozza WPVibe non sincronizzata; tema pubblico invariato. Test locali sul template hub e CSS corrispondenti ai blob Git 63bd1c27eb1da62d8338157235747952ed209785 e 6ee83af39b32a42d07d02917a373e3c5803fcb8d. PHP lint OK, 5/5 scenari con stub. Chromium 12/12 verifiche, larghezze 1440/1024/768/600/390/320 px, colonne attese e nessun overflow globale, immagini tutte caricate. Primo tentativo file:// bloccato dall'ambiente, rendering locale mediante set_content con CSS e WebP incorporati riuscito. Anteprime in Libreria 15E-anteprima-hub-desktop.png, 15E-anteprima-indice-desktop.png, 15E-anteprima-indice-mobile.png; fixture indice con otto card simulate, non shortcode live, testi sintetici, senza header/footer effettivi. Verifica PHP lint altri file, integrazione WordPress, qualità srcset indice e test tema completo rimangono aperti. Prossimo: sincronizzare sei file nella bozza WPVibe quando quota disponibile e collaudare anteprima autorizzata, senza pubblicare.
