# Fiches « Les mots pour comprendre » : explications simples des mots de grammaire et de lecture.
# Les exemples sont tirés automatiquement des vraies données des sourates (s/NNN.json), jamais inventés.
# Lancer : python3 tools/fiches_src.py  (écrit glo.json)
import json, os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# Chaque fiche : id, groupe, titre, terme arabe, « c'est quoi » (simple), rappel en français,
# comment le reconnaître, questions (niveau, question, réponse), leçon liée, règle d'exemples.
F = []
def fiche(id, g, t, ar, s, f, r, q, lk='', ex=None, n=3, man=None):
    F.append(dict(id=id, g=g, t=t, ar=ar, s=s, f=f, r=r, q=q, lk=lk, ex=ex, n=n, man=man))
TG=lambda t:set(x.split(':')[0] for x in t.split('.'))|set(t.split('.'))

D, I, A = 'Débutant', 'Intermédiaire', 'Avancé'

# ---------------- Les bases
fiche('nom', 'Les bases', 'Le nom', 'ٱلِٱسْم · al-ism',
 "Un nom, c'est un mot qui désigne une personne, une chose, un lieu ou une idée. En arabe, le mot « nom » est plus large qu'en français : les adjectifs, les pronoms et les participes sont aussi des noms.",
 "En français, un nom est un mot devant lequel on peut mettre « le », « la » ou « un » : le livre, la lumière, un homme.",
 "Il peut porter l'article ٱلْ (al) au début, ou le tanwîn (un petit « n » prononcé à la fin : -un, -an, -in). Un verbe ne porte jamais ni l'un ni l'autre.",
 [(D, "Comment savoir si un mot est un nom ?", "Regarde le début et la fin : s'il commence par ٱلْ ou s'il finit par un tanwîn (ٌ ً ٍ), c'est un nom. Dans le livre, touche longtemps le mot : la bulle te le dit."),
  (I, "Pourquoi un adjectif est-il un « nom » en arabe ?", "Parce que l'arabe classe les mots en trois familles seulement : nom, verbe, particule. Tout ce qui n'est ni une action dans le temps ni un petit mot de liaison va dans la famille des noms."),
  (A, "Un nom peut-il avoir à la fois l'article et le tanwîn ?", "Non. L'article rend le nom défini (le), le tanwîn le rend indéfini (un). Les deux s'excluent.")],
 'gr-1', ex=lambda segs: segs[0][1] == 'N' and 'PRON' not in segs[0][2] and 'PN' not in segs[0][2])

fiche('verbe', 'Les bases', 'Le verbe', 'ٱلْفِعْل · al-fi‘l',
 "Un verbe, c'est un mot qui dit une action ou un état, placé dans le temps : il a créé, il crée, crée !",
 "En français, le verbe est le mot qui change avec la personne et le temps : je mange, tu manges, il a mangé.",
 "Il ne prend jamais l'article ٱلْ ni le tanwîn. Il change de forme selon qui fait l'action (je, tu, il…) et selon le temps (accompli, inaccompli, impératif).",
 [(D, "En arabe, le verbe est-il au début de la phrase ?", "Souvent oui : خَلَقَ ٱللَّهُ « a créé Allah » veut dire « Allah a créé ». C'est la phrase verbale."),
  (I, "Pourquoi le dictionnaire donne-t-il « il a fait » et pas « faire » ?", "L'arabe n'a pas d'infinitif comme le français. On cite le verbe à la forme la plus simple : l'accompli, 3e personne du masculin singulier (« il a fait »)."),
  (A, "Combien de temps y a-t-il en arabe ?", "Deux formes de base : l'accompli (action terminée) et l'inaccompli (action en cours ou à venir), plus l'impératif. Le contexte et de petits mots (سَ, قَدْ, كَانَ) précisent le moment.")],
 'gr-1', ex=lambda segs: any(p == 'V' for _, p, _ in segs))

fiche('particule', 'Les bases', 'La particule', 'ٱلْحَرْف · al-harf',
 "Une particule, c'est un petit mot qui ne change jamais et qui sert à relier ou à préciser : « et », « dans », « ne pas », « est-ce que ».",
 "En français, ce sont les petits mots comme « et », « mais », « dans », « sur », « ne… pas ».",
 "Elle est souvent très courte (une à trois lettres) et elle peut se coller au mot suivant : وَ (et), بِ (avec, par), لِ (pour).",
 [(D, "Pourquoi certains mots sont-ils collés ensemble ?", "Les particules d'une seule lettre, comme وَ (et) ou بِ (avec), s'écrivent collées au mot suivant. وَٱلْعَصْرِ se lit « wa-l-‘asr » : « et » + « le temps »."),
  (I, "Une particule change-t-elle le mot qui la suit ?", "Certaines oui : après une préposition (بِ, فِى, مِنْ), le nom passe au cas indirect (finale -i). Après إِنَّ, le nom passe au cas direct (finale -a)."),
  (A, "Combien de particules différentes y a-t-il dans le Coran ?", "Quelques dizaines, mais une poignée revient sans cesse : وَ, فِى, مِنْ, لَا, مَا, إِنَّ, عَلَى. Les connaître, c'est déjà comprendre une grande partie de chaque page.")],
 'gr-1', ex=lambda segs: segs[0][1] == 'P' and len(segs) == 1)

fiche('racine', 'Les bases', 'La racine', 'ٱلْجَذْر · al-jadhr',
 "La racine, ce sont les consonnes de base qui portent le sens, presque toujours trois. Autour d'elles, on construit des dizaines de mots de la même famille.",
 "En français, c'est un peu comme « chant » dans chanter, chanteur, chanson : un même cœur, des mots différents.",
 "Enlève les voyelles, l'article et les lettres ajoutées : il reste souvent trois lettres. ك ت ب donne كِتَاب (livre), كَتَبَ (il a écrit), مَكْتُوب (écrit).",
 [(D, "Pourquoi apprendre les racines ?", "Parce qu'une racine connue t'ouvre une famille entière de mots. En apprenant ع ل م (savoir), tu reconnais عَلِيم (savant), عِلْم (science), يَعْلَمُ (il sait)."),
  (I, "Comment trouver la racine d'un mot ?", "Retire ce qui est ajouté : l'article ٱلْ, les préfixes (يَ, تَ, نَ, مُ), les terminaisons (ونَ, ينَ, ات, ة). Les trois consonnes qui restent forment souvent la racine. La bulle du livre te donne la racine de chaque mot."),
  (A, "Existe-t-il des racines de quatre lettres ?", "Oui, mais elles sont rares dans le Coran, par exemple ز ل ز ل (secouer) dans زُلْزِلَتِ.")],
 'gr-2', man=[(96,4,1,1),(96,5,4,4),(2,32,3,3)])

fiche('scheme', 'Les bases', 'Le schème', 'ٱلْوَزْن · al-wazn',
 "Le schème, c'est le moule dans lequel on coule une racine. Le même moule donne toujours le même type de sens.",
 "En français, la fin « -eur » donne souvent « celui qui fait » : chanteur, danseur. En arabe, c'est le moule entier qui fait ce travail.",
 "On note le moule avec les lettres ف ع ل : فَاعِل veut dire « celui qui fait » (كَاتِب : celui qui écrit), مَفْعُول veut dire « ce qui est fait » (مَكْتُوب : écrit).",
 [(D, "Faut-il apprendre les schèmes par cœur ?", "Pas au début. Retiens d'abord deux moules très fréquents : فَاعِل (celui qui fait) et مَفْعُول (ce qui est fait)."),
  (I, "Pourquoi les grammairiens utilisent-ils ف ع ل ?", "Parce que فَعَلَ veut dire « il a fait ». C'est la racine modèle : on remplace ses trois lettres par celles du mot étudié."),
  (A, "Les schèmes servent-ils aussi pour les pluriels ?", "Oui. Beaucoup de pluriels se font en changeant de moule, sans ajouter de terminaison : كِتَاب, كُتُب (livre, livres). On les appelle pluriels brisés.")],
 'gr-2', man=[(1,4,0,0),(1,7,5,5)])

fiche('voyelles', 'La lecture', 'Les voyelles courtes et longues', 'ٱلْحَرَكَات',
 "L'arabe s'écrit avec les consonnes. Les voyelles courtes sont de petits signes au-dessus ou en dessous de la lettre : a (ـَ), ou (ـُ), i (ـِ). Les voyelles longues s'écrivent avec une lettre : ا (â), و (oû), ي (î).",
 "En français aussi, une voyelle peut être brève ou longue à l'oral, mais on ne l'écrit pas. En arabe, la différence change le sens.",
 "Petit trait au-dessus : a. Petit trait en dessous : i. Petit و au-dessus : ou. Une voyelle courte suivie de ا, و ou ي devient longue.",
 [(D, "Pourquoi certains textes arabes n'ont pas de voyelles ?", "Les Arabes lisent sans voyelles parce qu'ils connaissent les mots. Le Coran, lui, est toujours écrit avec toutes les voyelles pour qu'on ne se trompe jamais."),
  (I, "Une voyelle longue dure combien de temps ?", "Deux temps, c'est-à-dire le double d'une voyelle courte. Certaines peuvent durer 4, 5 ou 6 temps : c'est la règle du madd (prolongation)."),
  (A, "Que signifie le petit alif vertical au-dessus d'une lettre (ـٰ) ?", "C'est un alif court écrit en petit, comme dans ٱلرَّحْمَٰن (ar-rahmân). Il se lit comme un â long.")],
 'tj-2', man=[(1,2,0,0),(1,4,0,0),(1,5,0,0)])

fiche('soukoun', 'La lecture', 'Le soukoun', 'ٱلسُّكُون',
 "Le soukoun (ـْ), un petit rond au-dessus de la lettre, veut dire : pas de voyelle. On prononce la consonne seule, sans « a », « i » ni « ou ».",
 "C'est comme le « p » de « apte » : la consonne s'entend, mais aucune voyelle ne la suit.",
 "Un petit cercle au-dessus d'une lettre. Dans l'écriture de Médine, une lettre sans aucun signe peut aussi se cacher ou se fondre dans la suivante (règles du noûn sâkin).",
 [(D, "Comment lire مِنْ ?", "« min » : le م porte un i, le ن porte un soukoun, donc on dit « mi-n » d'un seul coup."),
  (I, "Pourquoi certains noûn n'ont ni voyelle ni soukoun ?", "Dans le Mushaf de Médine, l'absence de soukoun prévient : ce noûn va être caché (ikhfâ') ou fondu (idghâm) dans la lettre suivante."),
  (A, "Quel lien entre soukoun et qalqala ?", "Les cinq lettres ق ط ب ج د, quand elles portent un soukoun, rebondissent légèrement : c'est la qalqala.")],
 'tj-2', man=[(1,2,0,0),(113,2,0,0),(112,3,1,1)])

fiche('chadda', 'La lecture', 'La chadda', 'ٱلشَّدَّة',
 "La chadda (ـّ), un petit « w » au-dessus de la lettre, veut dire que la lettre est doublée : on la prononce deux fois, appuyée.",
 "En français, on la trouve dans « il l'a dit » prononcé vite, ou dans l'italien « mamma » : on appuie sur la consonne.",
 "Un petit signe en forme de « w » au-dessus de la lettre. رَبِّ se lit « rab-bi ».",
 [(D, "Que se passe-t-il si j'oublie la chadda ?", "Le mot peut changer de sens. Il faut appuyer et tenir la lettre un instant."),
  (I, "Pourquoi y a-t-il une chadda après ٱل dans ٱلرَّحْمَٰن ?", "Le ر est une lettre solaire : le ل de l'article se fond dedans et ne se prononce pas. On dit « ar-rahmân », pas « al-rahmân »."),
  (A, "Pourquoi نّ et مّ se prononcent-ils plus longtemps ?", "Avec une chadda, le noûn et le mîm portent une nasalisation (ghunna) de deux temps : le son passe par le nez.")],
 'tj-2', man=[(1,2,2,2),(1,1,2,2),(108,2,1,1)])

fiche('tanwin', 'La lecture', 'Le tanwîn', 'ٱلتَّنْوِين',
 "Le tanwîn, c'est un « n » que l'on prononce à la fin d'un nom sans l'écrire comme une lettre : -un (ـٌ), -an (ـً), -in (ـٍ). Il veut dire « un », « une ».",
 "C'est l'équivalent de l'article « un » en français : كِتَابٌ (kitâbun) = un livre.",
 "La voyelle de fin est doublée : deux traits au-dessus, deux traits en dessous, ou deux petits و.",
 [(D, "Pourquoi أَحَدٌ se lit-il « ahadoun » ?", "Le double signe sur la dernière lettre est un tanwîn : on ajoute le son « n »."),
  (I, "Le « n » du tanwîn se prononce-t-il toujours ?", "Non. Devant certaines lettres, il se cache ou se fond (mêmes règles que le noûn sâkin). Et quand on s'arrête sur le mot, on ne le dit pas : « ahad »."),
  (A, "Un nom avec tanwîn peut-il être défini ?", "Non : le tanwîn marque l'indéfini. Il disparaît quand le nom prend l'article ou quand il est le premier mot d'une annexion.")],
 'tj-4', ex=lambda segs: 'INDEF' in segs[-1][2] and segs[0][1] == 'N')

fiche('article', 'La lecture', "L'article ٱلْ", 'أَدَاةُ ٱلتَّعْرِيف',
 "ٱلْ (al) veut dire « le, la, les ». Il se colle au début du nom et le rend défini.",
 "C'est notre « le / la / les » : ٱلْكِتَابُ = le livre.",
 "Le mot commence par ٱلْ. Devant certaines lettres (lettres solaires), le ل ne se prononce pas : ٱلشَّمْسُ se dit « ach-chams ».",
 [(D, "Comment savoir si on prononce le ل ?", "Regarde la lettre après le ل : si elle porte une chadda, le ل est muet (lettre solaire). Sinon, on le prononce (lettre lunaire)."),
  (I, "Pourquoi l'alif de ٱلْ porte-t-il un petit signe (ٱ) ?", "C'est une hamza de liaison : on la lit en début de phrase, mais on la saute quand on lie avec le mot d'avant."),
  (A, "Quelles sont les lettres solaires ?", "Quatorze lettres : ت ث د ذ ر ز س ش ص ض ط ظ ل ن. Les autres sont lunaires.")],
 'tj-3', ex=lambda segs: any('DET' in t for _, _, t in segs))

# ---------------- Le nom
fiche('genre', 'Le nom', 'Masculin et féminin', 'ٱلْمُذَكَّر وَٱلْمُؤَنَّث',
 "En arabe, chaque nom est soit masculin soit féminin, comme en français. Les verbes et les adjectifs s'accordent avec lui.",
 "Comme en français : « un grand livre » (masculin), « une grande maison » (féminin).",
 "La plupart des féminins finissent par ة (tâ' marboûta), qui se lit « a » à l'arrêt : رَحْمَة (rahma, miséricorde).",
 [(D, "Comment reconnaître un mot féminin ?", "Le plus souvent, il finit par ة. Certains mots féminins n'ont pas de ة, comme شَمْس (soleil) ou نَار (feu)."),
  (I, "Le verbe change-t-il avec le féminin ?", "Oui : قَالَ (il a dit), قَالَتْ (elle a dit). L'inaccompli féminin commence par تَ : تَقُولُ (elle dit)."),
  (A, "Pourquoi le pluriel des choses s'accorde-t-il au féminin singulier ?", "C'est une règle de l'arabe classique : un pluriel d'objets ou d'animaux s'accorde souvent comme un féminin singulier.")],
 'gr-3', ex=lambda segs: segs[0][1] == 'N' and 'FS' in TG(segs[0][2]) and not TG(segs[0][2]) & {'PRON','REL','DEM'})

fiche('nombre', 'Le nom', 'Singulier, duel et pluriel', 'ٱلْمُفْرَد وَٱلْمُثَنَّى وَٱلْجَمْع',
 "L'arabe compte en trois : un seul (singulier), deux (duel), trois ou plus (pluriel).",
 "Le français n'a que singulier et pluriel. Le duel arabe est une forme spéciale pour « deux ».",
 "Duel : terminaison -âni ou -ayni (ـَانِ, ـَيْنِ). Pluriel masculin : -oûna ou -îna (ـُونَ, ـِينَ). Pluriel féminin : -ât (ـَات). Et beaucoup de pluriels « brisés » qui changent l'intérieur du mot.",
 [(D, "Qu'est-ce que le duel ?", "Une forme pour exactement deux choses ou deux personnes : جَنَّتَانِ (deux jardins)."),
  (I, "Qu'est-ce qu'un pluriel brisé ?", "Un pluriel qui change l'intérieur du mot au lieu d'ajouter une fin : قَلْب (cœur), قُلُوب (cœurs)."),
  (A, "Pourquoi ٱلْعَٰلَمِينَ finit-il par -îna et pas -oûna ?", "C'est le même pluriel, mais au cas indirect (après رَبِّ dans une annexion). Au cas sujet ce serait -oûna.")],
 'gr-3', ex=lambda segs: segs[0][1] == 'N' and bool(TG(segs[0][2]) & {'MD','FD','D','MP','FP'}) and not TG(segs[0][2]) & {'PRON','REL','DEM'})

fiche('cas', 'Le nom', 'Les trois cas', 'ٱلْإِعْرَاب',
 "La fin d'un nom change selon son rôle dans la phrase. Il y a trois « cas » : sujet (finale -u), direct (finale -a), indirect (finale -i).",
 "En français, on dit « il » quand c'est le sujet et « le » quand c'est le complément : il voit / je le vois. L'arabe fait ce travail avec la dernière voyelle de chaque nom.",
 "Regarde la dernière voyelle : -u ou -un (marfoû‘, sujet), -a ou -an (mansoûb, direct), -i ou -in (majroûr, après une préposition ou dans une annexion).",
 [(D, "Pourquoi le même mot finit-il parfois par u, parfois par i ?", "Parce que son rôle change. ٱللَّهُ (Allâhu) est sujet. بِسْمِ ٱللَّهِ (bismi-llâhi) : après « au nom de », il est au cas indirect."),
  (I, "Quand est-on au cas direct (-a) ?", "Le complément d'objet (« il a créé les cieux »), après إِنَّ, et l'attribut de كَانَ."),
  (A, "Les cas se voient-ils toujours ?", "Pas toujours : certains mots ne changent pas (mots invariables, noms finissant en ى), et à l'arrêt en fin de verset, on ne prononce pas la voyelle finale.")],
 'gr-4', ex=lambda segs: segs[0][1] == 'N' and 'PRON' not in segs[0][2] and 'GEN' in segs[0][2])

fiche('defini', 'Le nom', 'Défini et indéfini', 'ٱلْمَعْرِفَة وَٱلنَّكِرَة',
 "Un nom défini désigne quelque chose de précis (le livre). Un nom indéfini désigne quelque chose de général (un livre).",
 "C'est la différence entre « le » et « un » en français.",
 "Défini : il a l'article ٱلْ, ou c'est un nom propre, ou il est suivi d'un pronom attaché (كِتَابُهُ, son livre), ou il est le premier mot d'une annexion. Indéfini : il a le tanwîn.",
 [(D, "Comment dire « un » en arabe ?", "On n'ajoute pas de mot : on met le tanwîn à la fin du nom. نُورٌ = une lumière."),
  (I, "L'adjectif doit-il aussi être défini ?", "Oui, il copie le nom : ٱلصِّرَٰطَ ٱلْمُسْتَقِيمَ (le chemin le droit, c'est-à-dire le droit chemin)."),
  (A, "Pourquoi un nom défini sans article ?", "Le nom propre (مُحَمَّد) et le nom annexé (رَبُّ ٱلْعَٰلَمِينَ) sont définis sans article.")],
 'gr-4', man=[(1,2,0,0),(112,1,3,3)])

fiche('adjectif', 'Le nom', "L'adjectif", 'ٱلنَّعْت · an-na‘t',
 "Un adjectif décrit un nom : grand, droit, miséricordieux. En arabe, il se place après le nom et le copie en tout.",
 "En français : « un chemin droit ». « droit » est l'adjectif.",
 "Il vient juste après le nom, avec le même genre, le même nombre, le même cas et la même définition (article ou non).",
 [(D, "Où se place l'adjectif ?", "Toujours après le nom : ٱلصِّرَٰطَ ٱلْمُسْتَقِيمَ, le chemin droit."),
  (I, "Pourquoi ٱلرَّحْمَٰنِ ٱلرَّحِيمِ ont-ils la même fin que ٱللَّهِ ?", "Parce qu'ils décrivent Allah dans بِسْمِ ٱللَّهِ : ils copient son cas indirect (-i)."),
  (A, "Quelle différence entre adjectif et attribut ?", "L'adjectif colle au nom et le copie (« le chemin droit »). L'attribut fait une phrase (« le chemin est droit ») : en phrase nominale, il n'a pas l'article.")],
 'gr-3', ex=lambda segs: segs[0][1] == 'N' and 'ADJ' in segs[0][2] or (len(segs) > 1 and segs[1][1] == 'N' and 'ADJ' in segs[1][2]))

fiche('nom-propre', 'Le nom', 'Le nom propre', 'ٱلْعَلَم',
 "Le nom propre désigne une personne, un lieu ou un peuple précis : Allah, Moûsâ (Moïse), Makka (La Mecque).",
 "Comme en français : Paris, Marie, Ibrahim.",
 "Il ne prend pas de tanwîn et souvent pas d'article (sauf exceptions comme ٱللَّه). La bulle indique « nom propre ».",
 [(D, "ٱللَّه est-il un nom propre ?", "Oui, c'est le nom propre de Dieu dans le Coran."),
  (I, "Pourquoi certains noms propres finissent-ils par -a au lieu de -i ?", "Beaucoup de noms propres étrangers sont « diptotes » : ils n'ont que deux fins, -u et -a. Après une préposition, ils prennent -a : بِإِبْرَٰهِيمَ."),
  (A, "Les noms des prophètes sont-ils arabes ?", "Plusieurs viennent d'autres langues (hébreu, araméen), comme إِبْرَٰهِيم ou مُوسَىٰ. Ils sont entrés dans l'arabe avec cette forme.")],
 '', ex=lambda segs: segs[-1][1] == 'N' and 'PN' in segs[-1][2])

fiche('pronom', 'Le nom', 'Le pronom isolé', 'ٱلضَّمِير ٱلْمُنْفَصِل',
 "Un pronom remplace un nom : moi, toi, lui, nous. Le pronom isolé est un mot à part.",
 "En français : je, tu, il, nous, vous, ils, moi, toi, lui.",
 "Ce sont des mots courts : أَنَا (moi), أَنتَ (toi), هُوَ (lui), هِىَ (elle), نَحْنُ (nous), هُمْ (eux).",
 [(D, "Comment dit-on « il » en arabe ?", "هُوَ (houwa). Par exemple قُلْ هُوَ ٱللَّهُ أَحَدٌ : « Dis : Lui, Allah, est Un »."),
  (I, "Faut-il un pronom devant chaque verbe ?", "Non. Le verbe contient déjà la personne : قَالُوا veut dire « ils ont dit » sans ajouter هُمْ. Le pronom isolé sert à insister."),
  (A, "Que veut dire إِيَّاكَ ?", "C'est un pronom isolé de complément : « Toi ». Placé en tête dans إِيَّاكَ نَعْبُدُ, il insiste : « C'est Toi (seul) que nous adorons ».")],
 'gr-6', ex=lambda segs: segs[0][1] == 'N' and 'PRON' in segs[0][2] and 'SUFF' not in segs[0][2] and len(segs) == 1)

fiche('pronom-attache', 'Le nom', 'Le pronom attaché', 'ٱلضَّمِير ٱلْمُتَّصِل',
 "Le pronom attaché est un petit bout collé à la fin d'un mot. Il veut dire « mon, ton, son » après un nom, « me, te, le » après un verbe, « moi, toi, lui » après une préposition.",
 "En français, on l'écrit à part : son livre, il le voit, sur eux. En arabe, on le colle : كِتَابُهُ, يَرَاهُ, عَلَيْهِمْ.",
 "Fins fréquentes : ـِى (moi, mon), ـكَ (toi, ton), ـهُ (lui, son), ـهَا (elle, sa), ـنَا (nous, notre), ـكُمْ (vous, votre), ـهُمْ (eux, leur).",
 [(D, "Que veut dire عَلَيْهِمْ ?", "عَلَى (sur) + هِمْ (eux) = « sur eux ». Le ه devient هِ après un i ou un î."),
  (I, "Pourquoi ـهُمْ devient-il parfois ـهِمْ ?", "Pour l'harmonie des sons : après i ou î, le « ou » devient « i ». Le sens ne change pas."),
  (A, "Un pronom attaché peut-il être sujet ?", "Avec un verbe accompli, oui : dans قُلْتُ (j'ai dit), ـتُ est le sujet « je ». Après un nom ou une préposition, il est complément.")],
 'gr-6', ex=lambda segs: any('PRON' in t and 'SUFF' in t for _, _, t in segs) and segs[0][1] == 'N' and 'PRON' not in segs[0][2])

fiche('demonstratif', 'Le nom', 'Le démonstratif', 'ٱسْمُ ٱلْإِشَارَة',
 "Le démonstratif montre quelque chose : celui-ci, celui-là, ceci, cela.",
 "En français : ce, cet, cette, ceci, cela, celui-là.",
 "Proche : هَٰذَا (ceci, masculin), هَٰذِهِۦ (ceci, féminin). Loin : ذَٰلِكَ (cela), تِلْكَ (celle-là), أُو۟لَٰٓئِكَ (ceux-là).",
 [(D, "Que veut dire ذَٰلِكَ ٱلْكِتَٰبُ ?", "« Ce Livre-là » ou « C'est le Livre ». ذَٰلِكَ montre quelque chose d'éloigné, ici pour sa grandeur."),
  (I, "Pourquoi « loin » pour quelque chose de proche ?", "En arabe, le démonstratif de l'éloignement peut marquer l'élévation et l'importance de ce qu'on montre."),
  (A, "Le démonstratif est-il défini ?", "Oui, il est toujours défini. Suivi d'un nom avec article, il forme « ce … » : هَٰذَا ٱلْبَلَدِ, cette cité.")],
 'gr-7', ex=lambda segs: segs[0][1] == 'N' and 'DEM' in segs[0][2])

fiche('relatif', 'Le nom', 'Le pronom relatif', 'ٱلِٱسْم ٱلْمَوْصُول',
 "Le relatif relie un nom à une précision : « ceux qui », « celui qui », « ce que ».",
 "En français : qui, que, celui qui, ceux qui, ce que.",
 "ٱلَّذِى (celui qui), ٱلَّتِى (celle qui), ٱلَّذِينَ (ceux qui), مَا (ce que), مَنْ (celui qui, quiconque).",
 [(D, "Que veut dire ٱلَّذِينَ ءَامَنُوا ?", "« Ceux qui ont cru ». C'est une des expressions les plus fréquentes du Coran."),
  (I, "Comment distinguer مَا relatif et مَا négation ?", "Relatif : « ce que » (يَعْلَمُ مَا تَعْمَلُونَ, il sait ce que vous faites). Négation : « ne… pas » (مَا كَانَ, il n'était pas). Le sens de la phrase tranche, et la bulle du livre te le dit."),
  (A, "Pourquoi ٱلَّذِينَ ne change-t-il pas de cas ?", "C'est un mot invariable : il garde la même forme quel que soit son rôle dans la phrase.")],
 'gr-7', ex=lambda segs: segs[0][1] == 'N' and 'REL' in segs[0][2] and len(segs) == 1)

fiche('participe-actif', 'Le nom', 'Le participe actif', 'ٱسْمُ ٱلْفَاعِل',
 "C'est un nom qui veut dire « celui qui fait l'action » : celui qui écrit, celui qui adore, les croyants.",
 "En français, ça ressemble aux mots en « -ant » ou en « -eur » : croyant, adorateur, vivant.",
 "Moule فَاعِل pour les verbes simples (كَافِر, celui qui renie). Pour les autres formes, il commence par مُـ avec un i avant la dernière lettre (مُؤْمِن, croyant ; مُسْلِم, celui qui se soumet).",
 [(D, "Que veut dire مُسْلِم ?", "« Celui qui se soumet » à Allah. C'est le participe actif du verbe أَسْلَمَ (se soumettre)."),
  (I, "Quelle différence avec مُسْلَم (avec a) ?", "Avec i avant la dernière lettre : celui qui fait. Avec a : celui qui subit (participe passif)."),
  (A, "Le participe actif peut-il avoir un complément ?", "Oui, il peut agir comme un verbe : مَٰلِكِ يَوْمِ ٱلدِّينِ, « Celui qui possède le Jour de la Rétribution ».")],
 'gr-2', ex=lambda segs: any(p == 'N' and 'ACT_PCPL' in t for _, p, t in segs))

fiche('participe-passif', 'Le nom', 'Le participe passif', 'ٱسْمُ ٱلْمَفْعُول',
 "C'est un nom qui veut dire « ce qui subit l'action » : écrit, connu, ceux qui ont encouru la colère.",
 "En français, ça ressemble au participe passé : écrit, aimé, connu.",
 "Moule مَفْعُول pour les verbes simples (مَعْلُوم, connu ; ٱلْمَغْضُوبِ, ceux qui ont encouru la colère). Pour les autres formes : مُـ avec un a avant la dernière lettre.",
 [(D, "Que veut dire ٱلْمَغْضُوبِ عَلَيْهِمْ ?", "« Ceux contre qui il y a de la colère ». مَغْضُوب vient de غَضِبَ (se mettre en colère)."),
  (I, "Comment le distinguer du participe actif ?", "Regarde la voyelle avant la dernière lettre : a pour le passif (مُنزَل, descendu), i pour l'actif (مُنزِل, qui fait descendre)."),
  (A, "Le participe passif a-t-il toujours un sens passif ?", "Presque toujours. Il désigne la personne ou la chose qui reçoit l'action.")],
 'gr-2', ex=lambda segs: any(p == 'N' and 'PASS_PCPL' in t for _, p, t in segs))

fiche('masdar', 'Le nom', "Le nom d'action (masdar)", 'ٱلْمَصْدَر',
 "Le masdar est un nom qui désigne l'action elle-même, sans dire qui la fait ni quand : la louange, l'écriture, la prière.",
 "En français, c'est le nom tiré d'un verbe : louer, la louange ; écrire, l'écriture.",
 "Il n'a pas de moule unique pour les verbes simples (حَمْد, la louange, vient de حَمِدَ, louer). Pour les autres formes, il suit un moule fixe : إِيمَان (la foi) pour la forme IV.",
 [(D, "ٱلْحَمْدُ est-il un nom ou un verbe ?", "Un nom : c'est le masdar de « louer », il veut dire « la louange »."),
  (I, "À quoi sert le masdar ?", "À parler de l'action comme d'une chose : « la patience », « le jeûne », « la prière ». Le Coran l'emploie beaucoup."),
  (A, "Le masdar peut-il avoir un complément ?", "Oui, comme un verbe : ذِكْرُ ٱللَّهِ, « le rappel d'Allah » (le fait de rappeler Allah).")],
 'gr-2', ex=lambda segs: any(p == 'N' and 'VN' in t for _, p, t in segs))

fiche('annexion', 'Le nom', "L'annexion (idâfa)", 'ٱلْإِضَافَة',
 "L'annexion, c'est deux noms collés pour dire « le … de … » : le Seigneur des mondes, le Jour de la Rétribution.",
 "En français, on utilise « de » : la maison de Ali, le livre d'Allah.",
 "Le premier nom n'a ni article ni tanwîn. Le second est au cas indirect (finale -i). رَبِّ ٱلْعَٰلَمِينَ : Seigneur (de) les mondes.",
 [(D, "Comment dire « le livre d'Allah » ?", "كِتَابُ ٱللَّهِ : on met les deux noms côte à côte, sans mot pour « de »."),
  (I, "Pourquoi le premier nom n'a-t-il pas d'article ?", "Parce qu'il est déjà défini par le second. رَبُّ ٱلْعَٰلَمِينَ veut dire « le Seigneur des mondes » sans ٱلْ sur رَبّ."),
  (A, "Une annexion peut-elle avoir plus de deux noms ?", "Oui, on peut enchaîner : مَٰلِكِ يَوْمِ ٱلدِّينِ, « Maître du Jour de la Rétribution ».")],
 'gr-5', man=[(1,2,2,3),(1,4,0,2)])

# ---------------- Le verbe
fiche('accompli', 'Le verbe', "Le verbe accompli (passé)", 'ٱلْفِعْل ٱلْمَاضِى',
 "L'accompli dit une action terminée. On le traduit le plus souvent par un passé : il a créé, ils ont cru.",
 "C'est notre passé composé ou passé simple : il a dit, il dit (autrefois).",
 "La personne se met à la fin du verbe : قَالَ (il a dit), قَالَتْ (elle a dit), قُلْتُ (j'ai dit), قَالُوا (ils ont dit).",
 [(D, "Comment reconnaître un verbe au passé ?", "Il n'a pas de lettre ajoutée au début (pas de يَ, تَ, نَ, أَ). Les marques de personne sont à la fin."),
  (I, "Pourquoi le Coran met-il au passé des choses à venir, comme le Jour dernier ?", "L'accompli peut exprimer une chose si certaine qu'elle est comme déjà faite. C'est une manière forte de dire qu'elle arrivera sans aucun doute."),
  (A, "Que change قَدْ devant l'accompli ?", "Il renforce : « certes, déjà ». قَدْ أَفْلَحَ ٱلْمُؤْمِنُونَ : « Ont réussi, certes, les croyants ».")],
 'gr-9', ex=lambda segs: any(p == 'V' and 'PERF' in t for _, p, t in segs))

fiche('inaccompli', 'Le verbe', "Le verbe inaccompli (présent, futur)", 'ٱلْفِعْل ٱلْمُضَارِع',
 "L'inaccompli dit une action qui n'est pas terminée : elle a lieu maintenant ou elle va arriver. Il sait, ils adorent, nous demanderons.",
 "C'est notre présent et souvent notre futur : il sait, il saura.",
 "Il commence par une de ces lettres : أَ (je), نَ (nous), تَ (tu, elle), يَ (il, ils). نَعْبُدُ = nous adorons.",
 [(D, "Que veut dire le نَ au début de نَعْبُدُ ?", "Il veut dire « nous ». نَعْبُدُ = nous adorons."),
  (I, "Comment parler du futur ?", "Avec سَ ou سَوْفَ devant l'inaccompli : سَيَعْلَمُونَ, ils sauront."),
  (A, "Pourquoi l'inaccompli change-t-il de fin (-u, -a, rien) ?", "Ce sont ses modes : -u normal, -a après an et lan (mansoûb), sans voyelle après lam et l'interdiction (majzoûm).")],
 'gr-10', ex=lambda segs: any(p == 'V' and 'IMPF' in t for _, p, t in segs))

fiche('imperatif', 'Le verbe', "L'impératif", 'فِعْلُ ٱلْأَمْر',
 "L'impératif sert à donner un ordre ou un conseil : Dis ! Lis ! Cherchez refuge !",
 "Comme en français : « Viens ! », « Écoute ! ».",
 "Pas de lettre de personne au début, souvent un ٱ ou un أُ ajouté, et pas de voyelle finale : قُلْ (dis), ٱقْرَأْ (lis).",
 [(D, "Que veut dire قُلْ ?", "« Dis ! ». Le Coran l'emploie plus de 300 fois pour dire au Prophète ﷺ : « Dis ceci… »."),
  (I, "Comment dire « Ne fais pas » ?", "On n'utilise pas l'impératif mais لَا + inaccompli sans voyelle finale : لَا تَحْزَنْ, ne sois pas triste."),
  (A, "Un impératif adressé à Allah est-il un ordre ?", "Non. Dans les invocations (ٱهْدِنَا, guide-nous), c'est une demande humble. La forme est l'impératif, le sens est une prière.")],
 'gr-11', ex=lambda segs: any(p == 'V' and 'IMPV' in t for _, p, t in segs))

fiche('personne', 'Le verbe', 'La personne (qui fait l’action)', 'ٱلضَّمِير فِى ٱلْفِعْل',
 "Chaque verbe arabe contient la personne qui fait l'action : je, tu, il, elle, nous, vous, ils. La bulle l'indique sous la forme « sujet : il / lui ».",
 "En français, on change la fin du verbe : je chante, nous chantons. En arabe aussi, mais on n'est pas obligé d'ajouter « je » ou « nous ».",
 "À l'accompli, la personne est à la fin (قُلْتُ, j'ai dit). À l'inaccompli, elle est au début et parfois aussi à la fin (يَقُولُونَ, ils disent).",
 [(D, "Comment savoir qui fait l'action ?", "Touche longtemps le verbe dans le livre : la bulle écrit « sujet : nous » ou « sujet : ils »."),
  (I, "L'arabe a-t-il un « vous deux » ?", "Oui. Il a des formes pour deux personnes (le duel), au masculin et au féminin."),
  (A, "Pourquoi Allah dit-il parfois « Nous » ?", "C'est le « nous » de majesté, comme un roi qui parle. Il marque la grandeur et ne veut pas dire qu'il y a plusieurs dieux.")],
 'gr-9', ex=lambda segs: any(p == 'V' and '1P' in t for _, p, t in segs))

fiche('passif', 'Le verbe', 'Le passif', 'ٱلْمَبْنِىّ لِلْمَجْهُول',
 "Au passif, on dit ce qui arrive à quelqu'un sans dire qui l'a fait : il a été créé, on a dit.",
 "En français : « le livre est lu » au lieu de « Ali lit le livre ».",
 "Les voyelles changent : ou puis i à l'accompli (خُلِقَ, il a été créé), ou puis a à l'inaccompli (يُقَالُ, on dit).",
 [(D, "Que veut dire خُلِقَ ?", "« Il a été créé ». خَلَقَ (avec a) veut dire « il a créé »."),
  (I, "Pourquoi le Coran utilise-t-il le passif ?", "Quand l'auteur de l'action est évident (Allah) ou quand l'important est ce qui arrive, pas qui le fait."),
  (A, "Le passif a-t-il un sujet ?", "Oui : le nom qui subit l'action devient le « remplaçant du sujet » (nâ'ib al-fâ'il) et se met au cas sujet.")],
 'gr-9', ex=lambda segs: any(p == 'V' and 'PASS' in t for _, p, t in segs))

fiche('modes', 'Le verbe', 'Les modes : mansoûb et majzoûm', 'ٱلنَّصْب وَٱلْجَزْم',
 "L'inaccompli change de fin après certains petits mots. Après an et lan, il finit par -a (mansoûb). Après lam, lâ d'interdiction ou si, il perd sa voyelle (majzoûm).",
 "C'est un peu comme le subjonctif français : « il faut que tu viennes » au lieu de « tu viens ». Un petit mot avant change la forme du verbe.",
 "Normal : يَكْتُبُ. Mansoûb : لَن يَكْتُبَ (il n'écrira pas). Majzoûm : لَمْ يَكْتُبْ (il n'a pas écrit).",
 [(D, "Pourquoi لَمْ يَلِدْ et pas لَمْ يَلِدُ ?", "Après لَمْ, le verbe est majzoûm : il perd sa dernière voyelle. Le sens est « Il n'a pas engendré »."),
  (I, "Quelle différence entre لَمْ et لَنْ ?", "لَمْ + inaccompli majzoûm = négation du passé (n'a pas). لَنْ + inaccompli mansoûb = négation du futur (ne… jamais)."),
  (A, "Que deviennent les verbes en -oûna au majzoûm ?", "Ils perdent leur noûn : يَعْلَمُونَ devient لَمْ يَعْلَمُوا.")],
 'gr-12', ex=lambda segs: any(p == 'V' and ('MOOD:JUS' in t or 'MOOD:SUBJ' in t) for _, p, t in segs))

fiche('formes', 'Le verbe', 'Les formes du verbe (I à X)', 'أَوْزَانُ ٱلْفِعْل',
 "À partir d'une racine, l'arabe fabrique plusieurs verbes avec des sens proches : faire, faire faire, se faire, demander à faire. On les numérote de I à X.",
 "En français, on a des familles comme « venir, revenir, convenir, prévenir ». En arabe, c'est très régulier.",
 "Forme I : فَعَلَ (le sens de base). II : فَعَّلَ (avec chadda, souvent « faire faire »). IV : أَفْعَلَ. X : ٱسْتَفْعَلَ (souvent « demander »). La bulle indique la forme.",
 [(D, "Faut-il connaître les dix formes pour lire le Coran ?", "Non, pas au début. Commence par repérer les plus fréquentes : I, II, IV et VIII."),
  (I, "Que veut dire نَسْتَعِينُ ?", "Forme X de ع و ن (aider) : « nous demandons l'aide ». Le سْتَ annonce souvent « demander »."),
  (A, "Les formes ont-elles toujours le même sens ?", "Elles ont des tendances, pas des lois. Le sens exact se vérifie dans le dictionnaire, mot par mot.")],
 'gr-15', ex=lambda segs: any(p == 'V' and 'VF:' in t and 'VF:1' not in t.split('.') for _, p, t in segs))

# ---------------- Les petits mots et la phrase
fiche('preposition', 'Les petits mots', 'La préposition', 'حَرْفُ ٱلْجَرّ',
 "Une préposition dit où, comment, pour qui : dans, sur, de, à, avec, vers.",
 "En français : dans, sur, sous, avec, pour, de, vers.",
 "فِى (dans), عَلَى (sur), مِنْ (de), إِلَى (vers), بِ (avec, par), لِ (pour, à), عَنْ (au sujet de). Le nom qui suit finit en -i.",
 [(D, "Pourquoi بِسْمِ commence-t-il par بِ ?", "بِ veut dire « par » ou « au » : بِسْمِ ٱللَّهِ, « au nom d'Allah »."),
  (I, "Pourquoi le nom après une préposition finit-il par -i ?", "La préposition met le nom au cas indirect (majroûr)."),
  (A, "Une préposition peut-elle porter un pronom ?", "Oui : لَهُ (à lui), عَلَيْهِمْ (sur eux), مِنْكُمْ (de vous).")],
 'gr-8', ex=lambda segs: segs[0][1] == 'P' and 'P' in segs[0][2].split('.'))

fiche('conjonction', 'Les petits mots', 'La conjonction : et, puis, alors', 'حَرْفُ ٱلْعَطْف',
 "Une conjonction relie deux mots ou deux phrases : et, puis, ou, alors.",
 "En français : et, ou, mais, puis, donc.",
 "وَ (et), فَ (alors, et puis aussitôt), ثُمَّ (puis, ensuite), أَوْ (ou). وَ et فَ sont collés au mot suivant.",
 [(D, "Pourquoi tant de mots commencent-ils par وَ ?", "Le Coran relie beaucoup ses phrases avec وَ (et). C'est la particule la plus fréquente."),
  (I, "Quelle différence entre فَ et ثُمَّ ?", "فَ : aussitôt après, ou comme conséquence. ثُمَّ : ensuite, après un temps."),
  (A, "وَ veut-il toujours dire « et » ?", "Non. Au début d'un serment, وَ veut dire « par » : وَٱلْعَصْرِ, « Par le Temps ! ».")],
 'gr-13', ex=lambda segs: segs[0][1] == 'P' and 'CONJ' in segs[0][2])

fiche('negation', 'Les petits mots', 'La négation', 'ٱلنَّفْى',
 "La négation dit « ne… pas » : il n'a pas engendré, il n'y a pas de doute.",
 "En français : ne… pas, ne… jamais, ne… rien.",
 "لَا (ne pas, présent ou général), مَا (ne pas), لَمْ (n'a pas, passé), لَنْ (ne… jamais, futur), لَيْسَ (n'est pas).",
 [(D, "Que veut dire لَا رَيْبَ فِيهِ ?", "« Il n'y a aucun doute en lui ». لَا nie entièrement l'existence du doute."),
  (I, "Pourquoi لَمْ parle-t-il du passé avec un verbe au présent ?", "لَمْ + inaccompli majzoûm sert à nier le passé : لَمْ يَلِدْ, il n'a pas engendré."),
  (A, "لَا a-t-il d'autres sens ?", "Oui : l'interdiction (لَا تَفْعَلْ, ne fais pas) et la négation totale d'un genre (لَا إِلَٰهَ إِلَّا ٱللَّهُ, aucune divinité sauf Allah).")],
 'gr-12', ex=lambda segs: segs[0][1] == 'P' and 'NEG' in segs[0][2])

fiche('inna', 'Les petits mots', 'Inna et ses sœurs', 'إِنَّ وَأَخَوَاتُهَا',
 "إِنَّ veut dire « certes, oui vraiment ». Elle insiste sur ce qui suit. Elle met le nom qui la suit au cas direct (-a).",
 "C'est comme « En vérité, … » ou « Oui, vraiment… » en début de phrase.",
 "إِنَّ, أَنَّ (que), لَكِنَّ (mais), كَأَنَّ (comme si), لَعَلَّ (peut-être). Le nom juste après finit en -a : إِنَّ ٱللَّهَ.",
 [(D, "Pourquoi ٱللَّهَ et pas ٱللَّهُ après إِنَّ ?", "Parce que إِنَّ met son nom au cas direct : إِنَّ ٱللَّهَ غَفُورٌ, « Allah est certes Pardonneur »."),
  (I, "Quelle différence entre إِنَّ et أَنَّ ?", "إِنَّ commence une phrase (certes). أَنَّ s'utilise au milieu, après un verbe : « sachez que… »."),
  (A, "Que devient l'attribut après إِنَّ ?", "Il reste au cas sujet (-u) : dans إِنَّ ٱللَّهَ غَفُورٌ, غَفُورٌ est au cas sujet.")],
 'gr-14', ex=lambda segs: segs[0][1] == 'P' and 'ACC' in segs[0][2].split('.'))

fiche('kana', 'Les petits mots', 'Kâna : « était »', 'كَانَ وَأَخَوَاتُهَا',
 "كَانَ veut dire « était ». Elle met une phrase au passé ou dit un état permanent.",
 "C'est notre verbe « être » au passé : il était.",
 "كَانَ ٱللَّهُ غَفُورًا : « Allah est (toujours) Pardonneur ». Le nom après est au cas sujet, l'attribut au cas direct (-an).",
 [(D, "Pourquoi « était » pour Allah ?", "Avec Allah, كَانَ indique une qualité permanente : Il est ainsi, depuis toujours et pour toujours."),
  (I, "Pourquoi غَفُورًا finit-il par -an ?", "كَانَ met son attribut au cas direct."),
  (A, "Quelles sont les « sœurs » de كَانَ ?", "Des verbes qui marchent pareil : أَصْبَحَ (devenir), لَيْسَ (ne pas être), مَا زَالَ (ne pas cesser d'être)…")],
 'gr-14', man=[(4,96,4,7)])

fiche('phrase', 'La phrase', 'Phrase nominale et phrase verbale', 'ٱلْجُمْلَة ٱلِٱسْمِيَّة وَٱلْفِعْلِيَّة',
 "Une phrase qui commence par un nom est nominale : « Allah est Un ». Une phrase qui commence par un verbe est verbale : « Allah a créé ».",
 "En français, on met toujours un verbe, même « est ». En arabe, la phrase nominale au présent n'a pas besoin du verbe « être ».",
 "Nominale : ٱللَّهُ أَحَدٌ (Allah Un = Allah est Un). Verbale : خَلَقَ ٱللَّهُ (a créé Allah = Allah a créé).",
 [(D, "Où est le verbe « être » dans قُلْ هُوَ ٱللَّهُ أَحَدٌ ?", "Il n'y en a pas : au présent, on met juste les deux noms côte à côte. Le français ajoute « est »."),
  (I, "Pourquoi le sujet vient-il après le verbe ?", "Dans la phrase verbale, l'ordre normal est verbe puis sujet puis complément."),
  (A, "Comment s'appellent les deux parties de la phrase nominale ?", "Le mubtada' (ce dont on parle, le thème) et le khabar (ce qu'on en dit, le propos). Les deux sont au cas sujet.")],
 'gr-13', man=[(112,1,1,3),(96,2,0,1)])

fiche('sujet-cod', 'La phrase', "Le sujet et le complément d'objet", 'ٱلْفَاعِل وَٱلْمَفْعُول بِهِ',
 "Le sujet fait l'action. Le complément d'objet la subit : Allah (sujet) a créé les cieux (complément).",
 "En français : dans « Ali lit le livre », Ali est le sujet (qui lit ?), le livre est le complément d'objet (il lit quoi ?).",
 "Le sujet est au cas sujet (-u), le complément d'objet au cas direct (-a). C'est la fin du mot qui dit qui fait quoi, pas l'ordre.",
 [(D, "C'est quoi, un complément d'objet ?", "Le mot qui répond à « quoi ? » ou « qui ? » après le verbe : « Il a créé quoi ? Les cieux »."),
  (I, "Pourquoi l'ordre des mots peut-il changer ?", "Parce que les cas montrent déjà les rôles. On peut mettre le complément en tête pour insister : إِيَّاكَ نَعْبُدُ, « C'est Toi que nous adorons »."),
  (A, "Un pronom peut-il être complément ?", "Oui, collé au verbe : خَلَقَهُ, il l'a créé.")],
 'gr-4', man=[(96,2,0,1),(1,5,0,1)])

fiche('interrogation', 'Les petits mots', "L'interrogation", 'ٱلِٱسْتِفْهَام',
 "Pour poser une question : est-ce que, qui, quoi, comment, combien, où.",
 "En français : est-ce que, qui, que, comment, où, combien.",
 "أَ ou هَلْ (est-ce que), مَنْ (qui), مَا ou مَاذَا (quoi), كَيْفَ (comment), أَيْنَ (où), كَمْ (combien).",
 [(D, "Que veut dire هَلْ أَتَىٰكَ ?", "« Est-ce que t'est parvenu… ? ». هَلْ ouvre une question."),
  (I, "Le Coran pose-t-il des questions pour avoir une réponse ?", "Souvent non : ce sont des questions pour faire réfléchir ou pour affirmer (أَلَيْسَ ٱللَّهُ بِكَافٍ, Allah ne suffit-Il pas ?)."),
  (A, "Comment distinguer مَا question et مَا relatif ?", "Par le sens : « quoi ? » pose une question, « ce que » relie. La bulle du livre précise lequel.")],
 '', ex=lambda segs: segs[0][1] == 'P' and 'INTG' in segs[0][2] or (segs[0][1] == 'N' and 'INTG' in segs[0][2]))

fiche('condition', 'Les petits mots', 'La condition : si', 'ٱلشَّرْط',
 "Une phrase conditionnelle dit : si ceci arrive, alors cela.",
 "En français : « Si tu viens, je viendrai. »",
 "إِن (si), إِذَا (quand, lorsque), لَوْ (si, pour l'irréel), مَنْ (quiconque). La suite commence souvent par فَ (alors).",
 [(D, "Que veut dire إِذَا جَآءَ نَصْرُ ٱللَّهِ ?", "« Lorsque viendra le secours d'Allah… »."),
  (I, "Quelle différence entre إِن et لَوْ ?", "إِن : une condition possible. لَوْ : une condition qui ne s'est pas réalisée (si seulement…)."),
  (A, "Pourquoi le verbe après إِن est-il parfois majzoûm ?", "إِن met les deux verbes de la condition au majzoûm quand ils sont à l'inaccompli.")],
 '', ex=lambda segs: any('COND' in t for _, _, t in segs))

fiche('lettres-isolees', 'Les petits mots', 'Les lettres isolées', 'ٱلْحُرُوف ٱلْمُقَطَّعَة',
 "Certaines sourates commencent par des lettres lues une par une : الٓمٓ (alif lâm mîm), يسٓ (yâ sîn), قٓ (qâf).",
 "Il n'y a pas d'équivalent en français.",
 "Elles sont au début de 29 sourates et on les lit par le nom de chaque lettre, avec de longues prolongations.",
 [(D, "Comment lit-on الٓمٓ ?", "Lettre par lettre : « alif, lâm, mîm », en prolongeant lâm et mîm."),
  (I, "Que veulent-elles dire ?", "Le Résumé de l'exégèse (utilisé dans l'appli) explique qu'elles ont été placées là pour une raison connue d'Allah seul, et qu'elles montrent le défi du Coran : il est fait des mêmes lettres que les Arabes utilisaient, et ils n'ont pas pu produire un texte comparable."),
  (A, "Toutes les interprétations sont-elles d'accord ?", "Non, les savants ont proposé plusieurs explications. L'appli ne tranche pas et renvoie au sens expliqué de chaque verset.")],
 '', man=[(2,1,0,0),(36,1,0,0),(50,1,0,0)])

# ---------- exemples tirés des données
PREF = [1, 112, 113, 114, 108, 103, 110, 111, 109, 107, 105, 106, 102, 97, 95, 94, 93, 99, 100, 101, 2, 3, 36, 67, 18]
S = {s: json.load(open(os.path.join(ROOT, 's', f'{s:03d}.json'), encoding='utf-8')) for s in range(1, 115)}
order = PREF + [s for s in range(1, 115) if s not in PREF]
out = []
for f in F:
    ex = []
    if f['ex']:
        seen = set()
        for s in order:
            for a, v in enumerate(S[s]['ay'], 1):
                for w in v:
                    g = w.get('g')
                    if not g:
                        continue
                    segs = []
                    for seg in g.split('|'):
                        p = seg.split('~')
                        if len(p) == 3:
                            segs.append((p[0], p[1], p[2]))
                    if not segs:
                        continue
                    try:
                        ok = f['ex'](segs)
                    except TypeError:
                        ok = False
                    if ok and w['a'] not in seen and w.get('fr'):
                        seen.add(w['a'])
                        ex.append([w['a'], w['fr'], s, a])
                        break
                if len(ex) >= f['n']:
                    break
            if len(ex) >= f['n']:
                break
    for (ms, ma, i, j) in (f['man'] or []):
        v = S[ms]['ay'][ma - 1]
        ws = v[i:j + 1]
        ex.append([' '.join(w['a'] for w in ws), ' · '.join(w.get('fr') or '' for w in ws).strip(' ·') or (S[ms].get('n','') and 'lettres isolées'), ms, ma])
    out.append(dict(id=f['id'], g=f['g'], t=f['t'], ar=f['ar'], s=f['s'], f=f['f'], r=f['r'], q=[list(x) for x in f['q']], lk=f['lk'], ex=ex))
json.dump({'v': 1, 'f': out}, open(os.path.join(ROOT, 'glo.json'), 'w', encoding='utf-8'), ensure_ascii=False, separators=(',', ':'))
print(len(out), 'fiches', sum(len(x['ex']) for x in out), 'exemples')
for x in out:
    print(x['id'], [e[0] + ' ' + str(e[2]) + ':' + str(e[3]) for e in x['ex']])
