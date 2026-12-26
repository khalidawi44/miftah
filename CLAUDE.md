# Règles de travail sur Miftâh (à appliquer à chaque session)

Ces règles viennent de Fabrice (propriétaire de l'appli). Elles s'appliquent à toute modification de ce dépôt.

## 1. Livrer complet du premier coup
- Avant de coder, faire la liste de tout ce qu'un utilisateur attend de ce type d'outil (comme un vrai logiciel : GIMP, Canva, un vrai lecteur audio…) et tout livrer d'un coup. Fabrice ne doit avoir qu'à remonter des bugs, jamais à redemander une fonction évidente.
- Liste minimale pour tout outil de création ou d'édition : annuler, rétablir, supprimer, origine / tout effacer, sélection, calques (ordre, masquer, verrouiller), zoom − / ×1 / + jusqu'à ×16 au moins, zoom à deux doigts, plein écran avec fermeture, réduire la fenêtre, sauvegarder / rouvrir / supprimer une création, imprimer en A5 / A4 / A3 / mesures perso en mm, choix du sens, taille du dessin en mm, PDF, SVG si possible, pochoir par couleur, morceaux A4 pour les grands formats, couleurs perso (#RRGGBB ou R,V,B), métaux (or, argent, cuivre…), fond, contour.
- Liste minimale pour un lecteur : lecture / pause, précédent / suivant, barre de progression, modes (enchaîner, répéter un, tout répéter, s'arrêter), favoris, playlists, historique, écran de verrouillage.

## 2. Même configuration partout
- Toutes les pages de création utilisent la même disposition : fenêtre du dessin accrochée en haut (sticky), onglets d'outils groupés par familles (comme GIMP) sous la fenêtre, panneaux d'outils limités en hauteur pour que le dessin reste toujours visible, barre rapide Annuler / Rétablir / Supprimer.
- Une nouvelle page de création reprend `libPage`, `compo` ou la barre `viewKit` (ajoutée automatiquement à tout bloc `.pin`). Jamais une disposition différente.
- Ranger en catégories claires : « À personnaliser » (modifiable) et « Prêt à imprimer » (PDF tout faits), dans chaque univers.

## 1 bis. Pages de création simples (Fabrice, 17/12/2026)
- Le choix du modèle se fait toujours dans une fenêtre plein écran (`.catw` : grille, filtres, « ✕ Fermer », Échap, Retour du téléphone) ouverte par un gros bouton « 📖 Choisir » en haut de page ; un toucher prend le modèle et ferme. Jamais de grille de modèles cachée sous la fenêtre du dessin.
- Sur téléphone, les onglets d'outils font au moins 52 px, texte 15 px, 3 par ligne, avec « ‹ Retour » écrit en toutes lettres. Noms courts : Colorier, Couleurs, Zoom, Cadre, Imprimer.
- Pas de boutons qui envoient vers une autre page au milieu des outils (calame, Composer) sauf là où ils ont un sens.
- PDF sur iPhone : feuille de partage (Imprimer) via `saveFile`.
- Modèles retirés car ils montrent des êtres vivants (oiseaux, visages, chiens, insecte, masques) : frises 001, 014, 019, 032, 033, 035, 141, 144. Tout nouveau modèle est regardé en grand avant d'être ajouté.

## 1 ter. Koufi orné partout (Fabrice, 21/12/2026)
- Le koufi palmier (KFO-P) et le koufi carré (SQK) sont proposés dans toutes les pages de création : Créer une œuvre, Composer une œuvre (tracé vectoriel coloriable, `ornePath`), Pochoir mural (plein ou contour), et en modèles à colorier (bib/c, catégorie « Koufi palmier »). Tout nouvel outil de création doit les proposer aussi.

## 1 quater. Tout s'ajoute dans Composer (Fabrice, 22/12/2026)
- « Composer une œuvre » est l'atelier où tout s'assemble : calligraphies, texte (tous les styles, koufi orné compris), koufi carré, calame, frises, carreaux et cadres de la bibliothèque, carreaux et motifs (`MOTIF`, `motifSVG`), ornements (coins, médaillons, arcs, bordures, fleurons, cadres complets : `ornSVG`), symboles décoratifs (`SYM`). Chaque page de création (Créer une œuvre, Motifs, Ornements…) a un bouton « 🖼 Ajouter à une composition » (`sendToCompo`). Tout nouveau décor ou outil doit être ajoutable dans Composer.

## 2 bis. Priorité : parcours intuitif et apprentissage diplômant
- Règle de Fabrice (11/12/2026) pour tout ce qu'on fait : privilégier un parcours simple et intuitif, guidé vers l'apprentissage qui mène aux diplômes.
- Les réglages (fond, police…) restent faciles à trouver : sur PC et tablette bouton 🎨 en haut ; sur téléphone « 🎨 Fond et police » en tête du menu (le bouton 🎨 de l'en-tête noyait le menu, Fabrice 17/12/2026).

## 2 ter. Pages épurées (Fabrice, 17/12/2026, valable pour toutes les pages)
- Ce que la page sert à faire est tout en haut et bien visible (ex. mélodie : choix de la sourate et du récitateur, puis la frise, puis le gros bouton « Réciter avec lui · diplôme »).
- Pas de paragraphes d'explication avant l'outil : ils vont dans un « Comment ça marche » replié en bas.
- Pas d'amas de gadgets : options secondaires repliées, accueil réduit à l'essentiel (le reste s'ajoute avec « Mon accueil »), pas de fenêtre qui surgit par-dessus.
- Tout ce qui se déplie (`details`) se voit comme un menu : flèche dorée dans un rond à droite (même dessin que les listes de choix), qui se retourne quand c'est ouvert ; les options repliées (ex. « Trier les récitateurs ») ont en plus un cadre comme une liste de choix. Même taille de texte, pas plus gros (Fabrice, 17/12/2026).
- On peut toujours fermer ce qu'on lit (Fabrice, 17/12/2026) : toute fenêtre, catalogue ou plein écran a un bouton « ✕ Fermer » bien visible, se ferme aussi avec Échap et le bouton Retour du téléphone. Jamais de PDF ou de page ouverts dans un onglet à part (`target="_blank"`) : dans l'appli installée sur iPhone ils ne se ferment pas, il faut tuer l'appli. Les PDF se téléchargent (`saveFile`). Un catalogue sert à choisir : on coche les modèles, on choisit l'encre, on imprime seulement la sélection (`catPrint`).
- Le bouton Menu est bien visible (doré, avec le mot « Menu » sur téléphone).

## 2 quater. Diplômes, suite et partage (Fabrice, 17/12/2026)
- Tout ce qui délivre un diplôme est regroupé : page `#diplomes` (« Mes diplômes ») et bandeau doré en tête du menu, plus la section « Mes diplômes » de `HMB`. Tout nouveau diplôme y est ajouté.
- Chaque activité finie propose la suite (`nextHtml`, ordre `RPATH` : Al-Fâtiha, puis An-Nâs, Al-Falaq, Al-Ikhlâs…).
- Chaque réussite ouvre une seule fenêtre `winPop` : bravo, lien vers le diplôme, « Partager ma réussite » (lien de l'appli), et la suite. Jamais pendant une activité, jamais sans réussite : l'apprentissage passe avant.
- Diplômes par degré de difficulté (`dTier`, `S.tier`) : 1 Bronze, 2 Argent, 3 Or, 4 Excellence ; le dessin s'enrichit avec le degré (couleurs, cadre intérieur, rayons, étoiles latérales). Plus le diplôme est élevé, plus l'examen est long et les pièges proches (histoire : 10, 20, 20 puis 40 questions, 70 à 85 %).
- Questions d'histoire tirées des fiches elles-mêmes (`hQs`) : quiz de 3 questions par fiche, puis examen par partie. Rien d'inventé.
- Médailles (avatars mérités) : médaille en étoile à 8 branches, métal bronze, argent puis or, symbole dessiné (pas de texte arabe en guise d'icône), noms qui ont du sens comme titre.
- Quand une médaille est gagnée, la fenêtre de réussite propose tout de suite de choisir sa médaille d'avatar parmi toutes celles obtenues, de la plus prestigieuse à la plus simple (`avPickHtml`, `avScore` : l'assiduité compte moins que la récitation, l'arabe ou l'histoire). Fabrice, 17/12/2026.

## 2 quinquies. Équipe de relecture (Fabrice, 17/12/2026, en dur)
Avant toute livraison qui touche l'interface, Claude fait relire par une équipe d'agents qui pensent comme Fabrice. Chaque agent a une seule tâche, regarde les pages en vrai (Playwright, téléphone 390 × 844 d'abord) et rend une liste de problèmes : page, élément, pourquoi c'est un problème, correction proposée, gravité. Les agents ne modifient rien : Claude tranche et corrige.
1. **Logique du parcours** : ce que la page sert à faire est tout en haut ; chaque choix est collé à l'action qu'il change (ex. « avec le texte / par cœur » juste au-dessus de « Réciter avec lui · diplôme ») ; l'ordre suit ce que la personne fait, étape par étape.
2. **Débutant** : quelqu'un qui ne connaît ni l'appli ni les mots religieux ou techniques ; chaque symbole a un mot, chaque terme est compris, on sait toujours quoi faire ensuite.
3. **Épure et beauté** : pas d'amas de gadgets, pas de doublons, pas de texte avant l'outil, tailles et couleurs cohérentes (une couleur par famille), rien qui se chevauche, rien de laid.
4. **Diplômes et partage** : tout ce qui donne un diplôme se voit (🎓), chaque activité finie propose la suite, chaque réussite propose le diplôme et le partage, sans jamais déranger l'apprentissage.
5. **Trois formats** : la même page en téléphone, tablette et PC ; rien de cassé, chaque format garde sa présentation.

## 2 sexies. Récitation sans écouteurs (Fabrice, 17/12/2026)
- Sans écouteurs, le micro du téléphone entend surtout le haut-parleur : réciter en même temps que le récitateur est impossible. Le mode « Sans écouteurs » (par défaut) fonctionne donc à tour de rôle : le récitateur dit un verset, se tait, la personne le récite seule (`ttStart`, `ttMe`, `ttEnd`), sa voix est calée sur le verset du récitateur. L'enregistrement « Ma voix » ne contient que sa voix. Ne jamais revenir à la récitation simultanée sur haut-parleur. Le choix « Sans écouteurs · à tour de rôle » / « Avec écouteurs · en même temps que lui » est juste au-dessus du bouton, avec une phrase qui dit pourquoi on ne peut pas réciter en même temps sans écouteurs ; le bouton dit « Réciter à tour de rôle » ou « Réciter avec lui ».

## 3. Vérifier avant de livrer
- Tester chaque fonction dans un navigateur au format iPhone (390 × 844, tactile) avec Playwright : aucun `pageerror`, captures d'écran regardées, PDF ouverts et rendus vérifiés.
- Chercher soi-même les bugs logiques avant Fabrice (ex. « Origine » qui ne remet pas tout, un élément qui disparaît, un toucher qui colorie plusieurs parties).
- Dire honnêtement ce qui n'a pas pu être vérifié (vrai iPhone, son, réseau).

## 4. Technique du dépôt
- `index.html` contient deux scripts en ligne protégés par la CSP (empreintes sha256) : après toute modification, recalculer les deux empreintes et les remettre dans la balise CSP, sinon l'appli ne démarre plus.
- Incrémenter la version du cache dans `sw.js` (`miftah-vNN`) à chaque livraison.
- Tout doit marcher sans connexion : chaque nouveau fichier de données doit être dans `offline.json` (relancer `python3 tools/offline_manifest.py`), aucune ressource indispensable chargée depuis un autre site. Tester en coupant le réseau (Playwright `set_offline`).
- Vérifier la syntaxe (`node --check`) du script principal avant de pousser.
- C'est Claude qui commite et pousse sur `main` (Fabrice ne pousse pas).

## 5. Contenu religieux et sources
- Ne jamais inventer : chaque hadith avec sa source et son degré (sahîh, hasan, faible) vérifiés ; signaler les versions faibles ; distinguer parole du Prophète ﷺ et parole d'un savant.
- Textes du Coran tirés des données de l'appli ; traduction : Muhammad Hamidullah (QuranEnc), sans modification.
- Sujets discutés (ex. « miracle scientifique ») : présenter les positions sans trancher.
- Dire « Je ne peux pas confirmer ça » quand une information n'est pas vérifiable.

## 6. Droits et images
- Uniquement des images libres (CC0 / domaine public) avec la liste des sources ; jamais copier l'œuvre d'un artiste actuel (s'inspirer d'un style ou d'œuvres anciennes du domaine public, oui).
- Pas de créature vivante sur les fonds d'écran.

## 7. Impression
- Économie d'encre par défaut (contour, puis noir, fond blanc), la signaler ; couleurs et fonds seulement si choisis.
- Honnêteté : une imprimante ordinaire n'imprime pas d'or métallique (proposer dorure à chaud sur laser, feuille d'or, peinture).

## 8. Textes de l'interface
- En français simple, sans tiret long, sans formules d'IA.

## 9. Annoncer une mise à jour à Fabrice (règle du 12/12/2026)
- Ne jamais lui dire de fermer et rouvrir l'appli pour voir une mise à jour.
- La bonne consigne, toujours la même : « En haut de la page, tire vers le bas et tiens 1 seconde, puis relâche : la mise à jour s'installe. » (geste prévu dans `index.html`, bloc « Tirer vers le bas en haut de page, tenir 1 seconde »).
- Si ce geste est modifié ou supprimé dans le code, mettre cette règle à jour dans le même commit.

## 10. Trois formats : téléphone, tablette, PC (règle du 14/12/2026)
- Tout construire pour les trois formats, chacun avec sa présentation propre, en privilégiant le téléphone (la majorité des gens y sont).
- Le format est donné par la classe sur `<html>` : `fmt-tel`, `fmt-tab`, `fmt-pc` (script de démarrage). Le téléphone garde la présentation de base ; tablette et PC sont des ajouts CSS sous ces classes.
- Sur tablette et PC, pas d'émoticônes : elles sont remplacées par les icônes dessinées (`ICO`, trait doré sur tuile en dégradé). Toute nouvelle émoticône utilisée dans l'interface doit recevoir son icône dans `ICO`.
- Tester chaque livraison en 390 × 844 (téléphone), 820 × 1180 (tablette) et 1440 × 900 (PC).
- Séparer les supports (règle du 15/12/2026) : quand Fabrice signale un problème sur un format (ex. téléphone), ne toucher QUE ce format (`html.fmt-tel …`) ; vérifier par capture avant/après que tablette et PC ne bougent pas (seules les nouvelles fonctions communes peuvent apparaître).
- Téléphone, pages de création : pas de boutons flottants Retour / ↑ sur les réglages ; le Retour est rangé au début de la barre d'onglets (`.gbin`).
- PC : le menu de gauche se replie (bouton « », icônes seules, choix gardé), la largeur est la variable CSS `--sbw` : tout élément fixé en bas ou à gauche (lecteur `#bgbar`, `#plbar`, messages) doit en tenir compte.

## 11. Tout suit le compte (règle du 14/12/2026)
- Préférences, favoris, playlists, programme, créations, réglages : tout ce que l'utilisateur fait doit être retrouvé sur tous ses appareils une fois connecté.
- Donc toute nouvelle donnée utilisateur va dans `st` (jamais dans une clé `localStorage` à part), elle part avec `push()` et revient avec `merge()`/`mergeRest()`.
- Seuls restent propres à l'appareil : les clés de `SYNC_KEEP` (session, lecteur ouvert ou replié, autorisation du micro…). Le vrai nom (`st.name`) n'est jamais envoyé.

## 12. Tout se trouve facilement (règle du 15/12/2026)
- Le menu ☰ « Tout Miftâh » (`HMB` dans `index.html`) range les rubriques par but (« Je veux… ») : Mes diplômes, Réciter et mémoriser, Lire et écouter le Coran, Apprendre l'arabe, Comprendre la religion, Pratiquer la religion (prière, qibla, invocations, dhikr, Ramadan), Créer et imprimer, Mes progrès, Compte et réglages. Nouveautés en bas.
- Chaque famille a sa propre couleur, nettement différente des autres (17/12/2026).
- L'ordre suit le choix de départ de chacun (`hmbOrd`, `st.pref`) : ce qu'il veut faire passe en premier, « Mes diplômes » en tête s'il vise la maîtrise ou la récitation.
- Tout ce qui délivre un diplôme porte le badge « 🎓 Diplôme » (`DIPH`). Penser à ceux qui ne savent pas : chaque symbole a un mot (l'étoile dit « Épingler »).
- Chaque rubrique a une ligne « à quoi ça sert » et des mots-clés (synonymes, sans accents) pour la recherche. Les sous-modes utiles ont leur propre entrée (ex. « Mélodie : sourate entière »).
- Tout nouvel outil ou mode doit être ajouté à `HMB` avec sa description et ses mots-clés dans le même commit, sinon personne ne le trouve.
- En haut du menu : « Mes raccourcis » (☆ pour épingler, `st.pins`) et « Ouvert récemment » (`st.rcnt`), qui suivent le compte.

## 13. Messages de l'équipe et RGPD (Fabrice, 26/12/2026)
- Admin, « Envoyer » : modèles prêts (Bienvenue, Tu nous manques, Diplôme, Concours, Nouveauté, Vendredi, Réponse) et modèles enregistrés (`adm_tpl`), {pseudo} remplacé pour chacun, aperçu par support (notification, appli, e-mail, texte SMS / WhatsApp à copier), journal `mf_sendlog`.
- E-mail : mise en page `teamMail` (logo en tête, bouton, signature « L'équipe Miftâh », pied qui dit pourquoi on reçoit l'e-mail), lien « Ne plus recevoir » en un clic sans connexion (`a=unsub`, jeton `utok`) et en-têtes List-Unsubscribe / One-Click.
- RGPD : à tout le monde, e-mail seulement si `news = 1` (case décochée par défaut à l'inscription ou « Nouvelles par e-mail » dans Mon compte, date et origine gardées dans `news_at`, `news_src`) ; à une personne sans accord, seulement un message de service. Tout nouveau canal ou nouvelle donnée de contact suit ces règles et la page de confidentialité est mise à jour dans le même commit.

## 14. Inscription par numéro de mobile et code SMS (Fabrice, 26/12/2026)
- Fabrice veut l'inscription validée par SMS seulement : numéro de mobile + code à 6 chiffres. Les SMS partent de son forfait en 07 par un téléphone Android relais avec l'appli SMS Gate (sms-gate.app, mode Cloud) ; réglages dans l'admin, « Inscription par SMS » (`adm_sms`, `cfg sms`).
- Tant que les SMS ne sont pas actifs, l'inscription par e-mail reste ouverte (sinon plus personne ne pourrait s'inscrire) ; une fois actifs, l'e-mail n'est proposé que si « e-mail en secours » est coché. Numéros acceptés par défaut : mobiles français +336, +337.
- Garde-fous : 3 SMS par numéro et par heure, plafond par jour (`mf_smslog`), limites par adresse IP. Connexion et mot de passe oublié marchent aussi avec le numéro. Le numéro n'est jamais affiché (`phoneMask`), jamais utilisé pour de la publicité, effacé avec le compte ; page de confidentialité à jour.
