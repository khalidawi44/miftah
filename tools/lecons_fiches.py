# Transforme chaque leçon (courses.json) en fiche : but, essentiel, rappel en français, pièges, questions par niveau.
# Le texte d'explication d'origine (b), les exemples (ex) et le quiz (q) sont gardés tels quels.
# Lancer : python3 tools/lecons_fiches.py
import json, os
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
D, I, A = 'Débutant', 'Intermédiaire', 'Avancé'

L = {
# ---------------- Lecture (tajwîd)
'tj-1': dict(
 but="Prononcer les sons arabes qui n'existent pas en français, sans les confondre.",
 ess="Une dizaine de lettres arabes demandent un effort : elles se font plus au fond de la gorge ou avec la langue placée autrement qu'en français.",
 fr="En français, le « h » est souvent muet (« un homme »). En arabe, il se prononce toujours. Et le « r » est roulé, comme en espagnol, pas raclé comme à Paris.",
 pg=["Confondre ح (souffle fort, gorge serrée) et ه (souffle léger).", "Sauter le ع : c'est une vraie lettre, elle change le sens du mot.", "Prononcer ق comme un « k » : il vient du fond de la gorge."],
 fq=[(D, "Faut-il bien prononcer pour commencer à lire ?", "Non, commence à lire tout de suite et corrige-toi peu à peu. Écouter le récitateur dans le livre, mot par mot, est la meilleure façon d'entendre le bon son."),
     (I, "Comment travailler un son difficile ?", "Écoute un mot qui le contient, répète-le lentement plusieurs fois, puis enregistre-toi dans « Réciter » et compare."),
     (A, "Que sont les « points de sortie » des lettres ?", "Les savants du tajwîd classent chaque lettre selon l'endroit d'où elle sort (gorge, langue, lèvres, nez) et selon sa manière (épaisse, fine, avec souffle…). Cette leçon en donne l'essentiel.")]),
'tj-2': dict(
 but="Lire toutes les voyelles, savoir quand une lettre n'a pas de voyelle et quand elle est doublée.",
 ess="Les petits signes au-dessus et en dessous des lettres sont les voyelles : sans eux, on ne peut pas lire le Coran correctement.",
 fr="En français, « a » et « â » ne changent pas le sens d'un mot. En arabe, une voyelle courte (1 temps) et une voyelle longue (2 temps) font deux mots différents.",
 pg=["Raccourcir une voyelle longue : elle dure 2 temps, pas 1.", "Oublier d'appuyer la lettre qui porte une chadda.", "Ajouter une voyelle sur une lettre qui porte un soukoun."],
 fq=[(D, "Qu'est-ce qu'un « temps » ?", "La durée d'une voyelle courte, à peu près le temps de plier un doigt. Une voyelle longue dure deux temps."),
     (I, "Pourquoi le tanwîn n'est-il pas écrit avec un ن ?", "C'est un « n » de fin de mot qui disparaît à l'arrêt et devant l'article. On le note par une voyelle doublée."),
     (A, "Le petit alif vertical ( ٰ ) est-il une vraie voyelle longue ?", "Oui, il se lit « â » sur 2 temps. C'est une écriture ancienne du Mushaf, gardée telle quelle.")]),
'tj-3': dict(
 but="Savoir quand on prononce le lâm de l'article et quand il disparaît.",
 ess="Devant 14 lettres, le lâm de ٱل se prononce (lettres lunaires) ; devant les 14 autres, il disparaît et la lettre suivante est doublée (lettres solaires).",
 fr="L'article ٱل, c'est notre « le, la, les ». En français, on fait parfois la même chose : « le » devient « l' » devant une voyelle.",
 pg=["Dire « al-chams » au lieu de « ach-chams ».", "Prononcer l'alif de liaison au milieu d'une phrase : « bismi allâhi » au lieu de « bismi llâhi »."],
 fq=[(D, "Comment savoir sans retenir la liste ?", "Regarde la lettre après le lâm : si elle porte une chadda, le lâm ne se prononce pas. Si le lâm porte un soukoun, il se prononce."),
     (I, "Pourquoi « solaire » et « lunaire » ?", "Parce que les mots ٱلشَّمْس (le soleil) et ٱلْقَمَر (la lune) servent d'exemples : le premier fait disparaître le lâm, le second le garde."),
     (A, "Le lâm du nom Allah suit-il cette règle ?", "Le mot ٱللَّه a son propre lâm doublé, épais ou fin selon la voyelle d'avant. C'est expliqué dans la leçon 11.")]),
'tj-4': dict(
 but="Prononcer un noûn sans voyelle (ou un tanwîn) clairement ou fondu, selon la lettre qui suit.",
 ess="Devant les lettres de la gorge, le « n » est net (izhâr). Devant ي ن م و, il se fond avec nasalisation, et devant ل ر, il se fond sans nasalisation (idghâm).",
 fr="Le « n » français se prononce souvent par le nez dans « matin ». Ici, attention : un « n » arabe n'est jamais ce son nasal français, sauf quand la règle demande une nasalisation.",
 pg=["Nasaliser devant une lettre de la gorge (ء ه ع ح غ خ) : le n doit rester net.", "Faire l'idghâm à l'intérieur d'un mot, comme دُنْيَا : il se fait seulement entre deux mots."],
 fq=[(D, "Comment repérer l'idghâm dans le Coran ?", "Le noûn n'a pas de soukoun et, devant ل ر م ن, la lettre suivante porte une chadda."),
     (I, "Pourquoi les lettres de la gorge empêchent-elles la fusion ?", "Elles se prononcent loin du nez et de la langue : le n et elles n'ont rien en commun, donc on les garde séparés."),
     (A, "Combien de temps dure la nasalisation de l'idghâm ?", "Environ 2 temps, comme toute ghunna complète.")]),
'tj-5': dict(
 but="Reconnaître l'iqlâb et l'ikhfâ', et connaître les 4 règles du noûn sâkin d'un coup d'œil.",
 ess="Devant ب, le « n » devient « m » (iqlâb). Devant 15 lettres, il se cache avec une nasalisation (ikhfâ').",
 fr="L'ikhfâ' ressemble un peu au son de « an » ou « on » en français, mais sans changer la voyelle d'avant : seul le « n » passe par le nez.",
 pg=["Changer la voyelle d'avant : « min » ne doit pas devenir « mèn ».", "Oublier le petit mîm ( ۢ ) qui annonce l'iqlâb."],
 fq=[(D, "Comment retenir les 4 règles ?", "Gorge : net. يَنْمُو et ل ر : fusion. ب : m. Tout le reste : caché."),
     (I, "Comment placer la bouche pour l'ikhfâ' ?", "Prépare déjà la lettre qui suit, sans la toucher, et laisse le son passer par le nez pendant 2 temps."),
     (A, "Pourquoi 15 lettres pour l'ikhfâ' ?", "Ce sont toutes les lettres qui restent une fois retirées les 6 de la gorge, les 6 de l'idghâm (ي ن م و ل ر) et le ب de l'iqlâb : 28 − 13 = 15.")]),
'tj-6': dict(
 but="Prononcer un mîm sans voyelle correctement selon la lettre qui suit.",
 ess="Un mîm sans voyelle se cache devant ب, fusionne devant م, et reste net devant toutes les autres lettres.",
 fr="Le « m » français est toujours net. En arabe, il change seulement devant ب et devant م.",
 pg=["Cacher le mîm devant و ou ف : il doit rester net.", "Oublier la nasalisation quand deux mîm se suivent."],
 fq=[(D, "Que veut dire « sâkin » ?", "Sans voyelle : la lettre porte un soukoun."),
     (I, "Pourquoi faire attention devant و et ف ?", "Ces lettres se font aussi avec les lèvres : on a tendance à fondre le mîm, alors qu'il doit rester clair."),
     (A, "Les savants sont-ils tous d'accord sur l'ikhfâ' du mîm ?", "La lecture courante de Hafs fait l'ikhfâ' avec les lèvres qui se touchent légèrement. Certains enseignants préfèrent un léger écart des lèvres. Suis la manière de ton professeur.")]),
'tj-7': dict(
 but="Tenir la nasalisation des lettres ن et م avec chadda.",
 ess="Un ن ou un م avec chadda se prononce en passant par le nez pendant 2 temps.",
 fr="Tu fais déjà ce son quand tu dis « mmm » la bouche fermée : c'est la ghunna.",
 pg=["Aller trop vite sur إِنَّ ou ثُمَّ : il faut tenir 2 temps."],
 fq=[(D, "Comment savoir si je nasalise bien ?", "Pince-toi le nez : le son doit se couper."),
     (I, "La ghunna existe-t-elle ailleurs ?", "Oui, dans l'idghâm avec nasalisation, l'iqlâb et l'ikhfâ' (leçons 4 à 6)."),
     (A, "La ghunna est-elle épaisse ou fine ?", "Dans l'ikhfâ', elle prend la couleur de la lettre qui suit : plus épaisse devant une lettre épaisse, plus fine devant une lettre fine.")]),
'tj-8': dict(
 but="Faire rebondir les 5 lettres ق ط ب ج د quand elles n'ont pas de voyelle.",
 ess="Quand ق ط ب ج د portent un soukoun, on les fait rebondir avec un petit écho, sans ajouter de voyelle.",
 fr="C'est comme le petit bruit que fait un « b » à la fin de « club » quand on le dit fort.",
 pg=["Ajouter une vraie voyelle : « yadja‘aloûna » au lieu de « yadj-‘aloûna ».", "Oublier le rebond en fin de verset, là où il est le plus fort."],
 fq=[(D, "Comment retenir les 5 lettres ?", "Avec قُطْبُ جَدٍّ, « qoutbou djaddin »."),
     (I, "Pourquoi ces lettres rebondissent-elles ?", "Elles se ferment fort : sans rebond, le son serait étouffé et on ne les entendrait plus."),
     (A, "Y a-t-il plusieurs degrés de qalqala ?", "Oui : plus fort à l'arrêt en fin de verset, plus léger au milieu d'un mot.")]),
'tj-9': dict(
 but="Allonger correctement toutes les voyelles longues de 2 temps.",
 ess="Toute voyelle longue (â, î, oû) dure 2 temps : c'est la prolongation de base, partout dans le Coran.",
 fr="En français, on n'allonge pas les voyelles pour changer le sens. En arabe, la longueur fait partie du mot.",
 pg=["Raccourcir le « hou » du pronom signalé par un petit و ( ۥ ).", "Allonger ce « hou » à l'arrêt : on dit « yarah »."],
 fq=[(D, "Comment repérer une voyelle longue ?", "Une voyelle courte suivie de ا, و ou ي sans voyelle, ou un petit alif vertical ( ٰ )."),
     (I, "Pourquoi أَحَدًا devient-il « ahadâ » à l'arrêt ?", "Le tanwîn « an » se transforme en « â » long quand on s'arrête sur le mot."),
     (A, "Que se passe-t-il quand une hamza suit le « hou » ?", "La prolongation passe à 4 ou 5 temps, comme une prolongation séparée (leçon suivante).")]),
'tj-10': dict(
 but="Reconnaître les prolongations de 4, 5 et 6 temps grâce au signe ( ٓ ).",
 ess="Le signe ( ٓ ) annonce une prolongation plus longue : 4 ou 5 temps devant une hamza, 6 temps devant une chadda ou un soukoun fixe.",
 fr="Pense à une note de musique tenue : on garde la voix sur la même voyelle sans la changer.",
 pg=["Changer de durée au milieu de la lecture : garde la même du début à la fin.", "Oublier les 6 temps sur ٱلضَّآلِّينَ."],
 fq=[(D, "Que veut dire le petit signe ( ٓ ) ?", "Qu'il faut allonger plus que 2 temps."),
     (I, "Quelle différence entre attachée et séparée ?", "Attachée : la hamza est dans le même mot (جَآءَ). Séparée : elle commence le mot suivant (إِنَّآ أَعْطَيْنَٰكَ)."),
     (A, "Pourquoi « 4 ou 5 temps » ?", "Dans la lecture de Hafs par la voie de la Shâtibiyya, les deux sont permis. D'autres voies de Hafs font la séparée en 2 temps. L'important est de rester régulier.")]),
'tj-11': dict(
 but="Savoir quelles lettres sont épaisses, et quand le râ' et le lâm d'Allah sont épais ou fins.",
 ess="7 lettres sont toujours épaisses. Le râ' et le lâm d'Allah changent : épais après a ou ou, fins après i.",
 fr="« Épais » veut dire un son grave, la bouche creusée, comme dans « hôte ». « Fin » veut dire un son clair, comme dans « été ».",
 pg=["Dire « bismi llâhi » avec un lâm épais : après i, il est fin.", "Rendre fines les lettres خ ص ض غ ط ق ظ."],
 fq=[(D, "Comment retenir les 7 lettres épaisses ?", "Avec خُصَّ ضَغْطٍ قِظْ."),
     (I, "Comment savoir si le râ' est fin à l'arrêt ?", "Regarde la lettre d'avant : kasra ou ي long, il est fin (قَدِيرٌ). Sinon, il est épais (ٱلْعَصْرِ)."),
     (A, "Pourquoi قِرْطَاسٍ a-t-il un râ' épais malgré la kasra ?", "Une lettre épaisse (ط) le suit dans le même mot : elle l'emporte.")]),
'tj-12': dict(
 but="Bien commencer, bien s'arrêter et bien reprendre une lecture.",
 ess="On commence par demander refuge et par la basmala, on s'arrête de préférence en fin de verset en enlevant la dernière voyelle, et on reprend sur un mot qui donne un sens complet.",
 fr="C'est comme la ponctuation en français : une virgule ou un point au mauvais endroit peut changer le sens d'une phrase.",
 pg=["S'arrêter au milieu d'une idée et reprendre au mauvais endroit.", "Oublier que ة se prononce « h » à l'arrêt."],
 fq=[(D, "Pourquoi pas de basmala au début de la sourate 9 ?", "C'est ainsi qu'elle est écrite dans le Mushaf : At-Tawba ne commence pas par la basmala."),
     (I, "Que veut dire le petit لا au-dessus d'un mot ?", "Il vaut mieux ne pas s'arrêter là : la phrase continue."),
     (A, "Et les deux groupes de trois points ( ∴ ) ?", "On s'arrête sur l'un des deux, pas sur les deux.")]),
'tj-13': dict(
 but="Enchaîner les mots sans buter, comme dans une vraie récitation.",
 ess="Quand on lie deux mots, certaines voyelles se raccourcissent, une voyelle d'appui apparaît, ou deux lettres voisines se fondent.",
 fr="En français, on fait la liaison : « les‿amis ». En arabe aussi, mais avec des règles précises.",
 pg=["Garder une voyelle longue devant l'alif de liaison : on dit « fi l-ard ».", "Oublier la voyelle d'appui « ou » après le mîm du pluriel."],
 fq=[(D, "Pourquoi لِلَّهِ ne se lit-il pas « li allâhi » ?", "L'alif de liaison disparaît au milieu d'une phrase, et la voyelle d'avant passe directement au lâm."),
     (I, "Comment savoir que deux lettres fusionnent ?", "L'écriture du Mushaf le montre : la seconde porte une chadda et la première n'a pas de soukoun."),
     (A, "Que sont les pauses (sakta) de Hafs ?", "À quatre endroits du Coran, on marque une très courte pause sans reprendre son souffle. Le Mushaf les signale par un petit س.")]),
# ---------------- Grammaire
'gr-1': dict(
 but="Classer n'importe quel mot du Coran en nom, verbe ou particule.",
 ess="Tout mot arabe est un nom, un verbe ou une particule. C'est la première question à se poser devant un mot.",
 fr="En français, il y a beaucoup de classes (nom, adjectif, adverbe…). L'arabe en a seulement trois, plus simples à retenir.",
 pg=["Croire qu'un adjectif ou un pronom n'est pas un nom : en arabe, ce sont des noms."],
 fq=[(D, "Quel est le premier indice d'un nom ?", "L'article ٱل au début ou le tanwîn à la fin."),
     (I, "Comment reconnaître un verbe ?", "Il change selon la personne (je, tu, il…) et le temps. Il ne prend ni article ni tanwîn."),
     (A, "Une particule peut-elle changer le mot qui la suit ?", "Oui : une préposition met le nom au cas indirect, إِنَّ le met au cas direct, لَمْ change la fin du verbe.")]),
'gr-2': dict(
 but="Trouver la racine d'un mot et deviner son sens grâce à son moule.",
 ess="La plupart des mots viennent d'une racine de 3 lettres qui porte l'idée, coulée dans un moule (schème) qui donne la nuance.",
 fr="En français : chant, chanter, chanteur, chanson. Un même cœur, des mots différents. En arabe, c'est encore plus régulier.",
 pg=["Prendre une lettre ajoutée (ٱل, مُ, تَ, ـونَ) pour une lettre de la racine."],
 fq=[(D, "Pourquoi apprendre les racines ?", "Une racine connue ouvre toute une famille de mots. Connaître 300 racines donne accès à des milliers de mots du Coran."),
     (I, "Que veut dire فَعِيل ?", "Un moule de qualité durable : عَلِيم (très savant), رَحِيم (très miséricordieux)."),
     (A, "Les moules donnent-ils toujours le même sens ?", "Ce sont des tendances, pas des lois. Le sens exact se vérifie mot par mot, et la bulle du livre te le donne.")]),
'gr-3': dict(
 but="Reconnaître le féminin, le duel et les pluriels d'un nom.",
 ess="Le ة marque souvent le féminin, ـَانِ / ـَيْنِ le duel, ـُونَ / ـِينَ et ـَات les pluriels réguliers. Les autres pluriels changent de l'intérieur.",
 fr="Le français a le singulier et le pluriel. L'arabe ajoute le duel, une forme spéciale pour exactement deux.",
 pg=["Croire que tout pluriel finit par ـُونَ : beaucoup sont des pluriels brisés (قُلُوب, cœurs)."],
 fq=[(D, "Qu'est-ce que le duel ?", "Une forme pour deux : جَنَّتَانِ, deux jardins."),
     (I, "Pourquoi ٱلْعَٰلَمِينَ et pas ٱلْعَٰلَمُونَ ?", "C'est le même pluriel, mais au cas indirect : ـِينَ au lieu de ـُونَ."),
     (A, "Comment apprendre les pluriels brisés ?", "Au fil de la lecture : le livre en mot à mot te les montre avec leur sens.")]),
'gr-4': dict(
 but="Comprendre le rôle d'un nom grâce à sa dernière voyelle.",
 ess="La dernière voyelle d'un nom dit son rôle : -u pour le sujet, -a pour le complément direct, -i après une préposition ou un autre nom.",
 fr="En français, on change « il » en « le » selon le rôle : il voit, je le vois. L'arabe fait ce travail avec la voyelle de fin de chaque nom.",
 pg=["Croire que l'ordre des mots dit qui fait quoi : c'est la fin du mot qui le dit.", "Prononcer la voyelle de fin quand on s'arrête : à l'arrêt, on l'enlève."],
 fq=[(D, "Pourquoi ٱللَّهُ, ٱللَّهَ et ٱللَّهِ ?", "C'est le même mot dans trois rôles : sujet, complément direct, après une préposition."),
     (I, "Quand utilise-t-on le cas direct ?", "Pour le complément d'objet, après إِنَّ, et pour l'attribut de كَانَ."),
     (A, "Tous les noms prennent-ils les trois voyelles ?", "Non : certains noms (diptotes) n'ont que -u et -a, et les mots finissant en ى ne changent pas.")]),
'gr-5': dict(
 but="Comprendre et traduire les expressions « le X de Y ».",
 ess="Pour dire « le X de Y », on colle deux noms : le premier sans article ni tanwîn, le second au cas indirect.",
 fr="En français, on dit « de » : le livre d'Allah. En arabe, on n'écrit pas de mot pour « de ».",
 pg=["Mettre l'article sur le premier nom : on dit رَبُّ ٱلْعَٰلَمِينَ, pas ٱلرَّبُّ ٱلْعَٰلَمِينَ."],
 fq=[(D, "Comment traduire رَبِّ ٱلْعَٰلَمِينَ ?", "« Seigneur des mondes » : رَبّ (Seigneur) + ٱلْعَٰلَمِين (les mondes)."),
     (I, "Combien de noms peut-on enchaîner ?", "Plusieurs : مَٰلِكِ يَوْمِ ٱلدِّينِ, « Maître du Jour de la Rétribution »."),
     (A, "Le premier nom est-il défini ?", "Oui, par le second : il n'a pas besoin d'article.")]),
'gr-6': dict(
 but="Reconnaître les pronoms isolés et les pronoms collés à la fin des mots.",
 ess="Les pronoms existent seuls (أَنَا, هُوَ…) ou collés à la fin d'un mot (ـنَا, ـكُمْ, ـهُمْ…) pour dire « notre », « vous », « eux ».",
 fr="En français, on dit « notre Seigneur », « il vous a créés » en mots séparés. En arabe, ces petits mots se collent : رَبُّنَا, خَلَقَكُمْ.",
 pg=["Confondre ـكُمْ (vous) et ـهُمْ (eux).", "Croire que ـهِمْ et ـهُمْ sont différents : c'est le même « eux », la voyelle change seulement après i."],
 fq=[(D, "Que veut dire ـنَا à la fin d'un mot ?", "« nous » ou « notre » : رَبُّنَا, notre Seigneur ; ٱهْدِنَا, guide-nous."),
     (I, "Pourquoi إِيَّاكَ est-il mis en avant ?", "Pour insister : « C'est Toi (et personne d'autre) que nous adorons »."),
     (A, "Le verbe a-t-il besoin d'un pronom isolé comme sujet ?", "Non, le verbe contient déjà la personne. Le pronom isolé ajoute de l'insistance.")]),
'gr-7': dict(
 but="Reconnaître « ce, celui-là » et « qui, que » dans le Coran.",
 ess="هَٰذَا montre quelque chose de proche, ذَٰلِكَ quelque chose de loin ; ٱلَّذِى, ٱلَّتِى, ٱلَّذِينَ veulent dire « celui qui, celle qui, ceux qui ».",
 fr="En français : ce, celui-ci, celui-là, qui, que.",
 pg=["Confondre مَا « ce que » et مَا négation : regarde le sens de la phrase."],
 fq=[(D, "Que veut dire ٱلَّذِينَ ءَامَنُوا ?", "« Ceux qui ont cru », une des expressions les plus fréquentes du Coran."),
     (I, "Pourquoi ذَٰلِكَ ٱلْكِتَٰبُ pour un Livre présent ?", "Le démonstratif du loin peut marquer la grandeur de ce qu'on montre."),
     (A, "مَن et مَا sont-ils des relatifs ?", "Oui : مَن pour les personnes (celui qui), مَا pour les choses (ce que). Ils servent aussi aux questions.")]),
'gr-8': dict(
 but="Reconnaître les prépositions et leur effet sur le nom qui suit.",
 ess="Après une préposition (فِى, مِنْ, عَلَىٰ, بِ, لِ…), le nom passe au cas indirect, en général avec un -i.",
 fr="En français : dans, de, sur, par, pour, vers. Ce sont les mêmes idées.",
 pg=["Chercher بِ, لِ et كَ comme des mots séparés : ils sont collés au mot suivant."],
 fq=[(D, "Que veut dire بِسْمِ ?", "بِ (par, au) + ٱسْم (nom) : « au nom de »."),
     (I, "Une préposition peut-elle porter un pronom ?", "Oui : عَلَيْهِمْ (sur eux), لَهُ (à lui), مِنْكُمْ (de vous)."),
     (A, "Pourquoi بِأَحْسَنَ finit-il par -a ?", "Certains noms (diptotes) n'acceptent pas le -i : ils prennent -a au cas indirect.")]),
'gr-9': dict(
 but="Reconnaître et traduire un verbe au passé, et savoir qui fait l'action.",
 ess="L'accompli dit une action terminée ; la personne qui agit se lit à la fin du verbe.",
 fr="C'est notre passé : il a fait, j'ai fait. Comme en français, la fin du verbe change selon la personne.",
 pg=["Confondre فَعَلْتَ (tu as fait) et فَعَلْتُ (j'ai fait) : seule la dernière voyelle change."],
 fq=[(D, "Comment reconnaître un verbe au passé ?", "Il n'a pas de lettre ajoutée au début (pas de يَ, تَ, نَ, أَ)."),
     (I, "Que veut dire ـنَا à la fin d'un verbe ?", "« nous » comme sujet : رَزَقْنَا, nous avons attribué."),
     (A, "L'accompli parle-t-il toujours du passé ?", "Pas toujours : dans le Coran, il peut décrire une chose à venir si certaine qu'elle est comme déjà faite. Voir aussi la fiche « Le verbe accompli ».")]),
'gr-10': dict(
 but="Reconnaître un verbe au présent ou au futur et ses modes.",
 ess="L'inaccompli dit une action en cours, habituelle ou à venir ; la personne se lit surtout au début du verbe (يَ, تَ, أَ, نَ).",
 fr="C'est notre présent, et avec سَ ou سَوْفَ, notre futur : il dit, il dira.",
 pg=["Oublier que يَفْعَلُونَ perd son ن après لَمْ ou لَنْ."],
 fq=[(D, "Que veut dire le نَ au début de نَعْبُدُ ?", "« nous » : nous adorons."),
     (I, "Comment parler du futur ?", "Avec سَ ou سَوْفَ devant l'inaccompli : سَيَقُولُ, il dira."),
     (A, "Pourquoi la fin du verbe change-t-elle après أَن, لَن, لَمْ ?", "Ce sont les modes. Voir la fiche « Les modes : mansoûb et majzoûm ».")]),
'gr-11': dict(
 but="Reconnaître un ordre et une interdiction.",
 ess="L'impératif donne un ordre (قُلْ, dis) ; لَا + inaccompli sans voyelle finale donne une interdiction (لَا تَحْزَنْ, ne t'attriste pas).",
 fr="Comme en français : « Dis ! », « Ne sois pas triste ! ».",
 pg=["Croire qu'un impératif adressé à Allah est un ordre : dans une invocation (ٱهْدِنَا), c'est une demande humble."],
 fq=[(D, "Que veut dire قُلْ ?", "« Dis ! ». Le Coran l'emploie très souvent pour dire au Prophète ﷺ ce qu'il doit annoncer."),
     (I, "Pourquoi ٱهْدِنَا commence-t-il par ٱ ?", "On ajoute un alif de liaison quand l'impératif commencerait par une lettre sans voyelle."),
     (A, "Comment fait-on un ordre à la 3e personne ?", "Avec لِ + inaccompli sans voyelle finale : لِيَعْبُدُوا, « qu'ils adorent »."),
    ]),
'gr-12': dict(
 but="Reconnaître les différentes négations et ce qu'elles nient.",
 ess="لَا nie en général, مَا nie souvent le passé, لَمْ nie le passé avec un verbe au présent, لَنْ nie fortement le futur, لَيْسَ veut dire « n'est pas ».",
 fr="En français : ne… pas, ne… jamais, n'est pas. L'arabe a un mot différent pour chaque cas.",
 pg=["Prendre مَا pour une négation alors qu'il veut dire « ce que »."],
 fq=[(D, "Que veut dire لَا إِلَٰهَ إِلَّا ٱللَّهُ ?", "« Aucune divinité sauf Allah » : لَا nie entièrement, إِلَّا fait l'exception."),
     (I, "Pourquoi لَمْ يَلِدْ parle-t-il du passé ?", "لَمْ + inaccompli sans voyelle finale sert à nier le passé : « Il n'a pas engendré »."),
     (A, "Quelle différence entre لَا et لَنْ pour le futur ?", "لَنْ est plus fort : « jamais ». لَا peut aussi nier le futur, plus doucement.")]),
'gr-13': dict(
 but="Distinguer une phrase qui commence par un nom et une phrase qui commence par un verbe.",
 ess="La phrase nominale commence par un nom et n'a pas de verbe « être » au présent ; la phrase verbale commence par un verbe, suivi du sujet.",
 fr="En français, on met toujours un verbe : « Allah est Un ». En arabe, on dit simplement « Allah Un ».",
 pg=["Chercher le verbe « être » dans une phrase nominale : il n'est pas écrit au présent."],
 fq=[(D, "Comment traduire ٱللَّهُ أَحَدٌ ?", "« Allah est Un » : on ajoute « est » en français."),
     (I, "Pourquoi قَالَ ٱللَّهُ et pas ٱللَّهُ قَالَ ?", "Les deux existent. L'ordre normal est verbe puis sujet ; mettre le nom d'abord insiste sur lui."),
     (A, "Comment s'appellent les deux parties de la phrase nominale ?", "Le mubtada' (ce dont on parle) et le khabar (ce qu'on en dit). Les deux sont au cas sujet.")]),
'gr-14': dict(
 but="Comprendre ce que changent كَانَ et إِنَّ dans une phrase.",
 ess="كَانَ met l'attribut au cas direct (-an) ; إِنَّ met le sujet au cas direct (-a). La voyelle de fin montre ce qui a changé.",
 fr="كَانَ, c'est « était » ; إِنَّ, c'est « certes, oui vraiment » en début de phrase.",
 pg=["Inverser les deux : avec إِنَّ c'est le sujet qui prend -a, avec كَانَ c'est l'attribut."],
 fq=[(D, "Pourquoi ٱللَّهَ après إِنَّ ?", "إِنَّ met le nom qui la suit au cas direct."),
     (I, "Que veut dire كَانَ avec Allah ?", "Une qualité permanente : Il est ainsi, depuis toujours."),
     (A, "Quelles sont leurs « sœurs » ?", "Pour إِنَّ : أَنَّ, لَكِنَّ, كَأَنَّ, لَعَلَّ. Pour كَانَ : أَصْبَحَ, لَيْسَ, مَا زَالَ… Elles marchent de la même façon.")]),
'gr-15': dict(
 but="Reconnaître la forme d'un verbe et deviner sa nuance.",
 ess="Une même racine donne jusqu'à 10 formes de verbe ; chaque forme ajoute une nuance : faire faire, faire avec, se faire, demander.",
 fr="En français, on a des familles comme venir, revenir, prévenir. En arabe, c'est beaucoup plus régulier.",
 pg=["Vouloir tout retenir d'un coup : commence par les formes I, II, IV, VIII et X, les plus fréquentes."],
 fq=[(D, "Comment savoir la forme d'un verbe ?", "Touche le verbe longtemps dans le livre : la bulle t'indique sa forme."),
     (I, "Que veut dire le سْتَ de نَسْتَعِينُ ?", "Il annonce souvent la forme X, « demander » : nous demandons l'aide."),
     (A, "Les formes ont-elles toujours le même sens ?", "Ce sont des tendances. Le sens exact se vérifie dans le dictionnaire, mot par mot.")]),
}

p = os.path.join(ROOT, 'courses.json')
C = json.load(open(p, encoding='utf-8'))
n = 0
for k in ('tj', 'gr'):
    for l in C[k]:
        x = L.get(f"{k}-{l['id']}")
        if not x:
            continue
        l['but'] = x['but']; l['ess'] = x['ess']; l['fr'] = x['fr']; l['pg'] = x['pg']; l['fq'] = [list(q) for q in x['fq']]
        n += 1
json.dump(C, open(p, 'w', encoding='utf-8'), ensure_ascii=False, separators=(',', ':'))
print(n, 'leçons enrichies')
