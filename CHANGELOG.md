# Changelog

## v0.4.15 — 2027-01-01

### Iva Vašková Core
- Rezervace: z jednoho e-mailu jde na stejný termín přihlásit víc lidí. Dřív se druhá přihláška se stejným e-mailem zahodila, i když formulář napsal, že je přijatá. Za dvojí odeslání se teď bere jen stejný e-mail i jméno.
- Rezervace: u termínu v administraci je „Přidat účastníka“ pro lidi, kteří se přihlásili jinak. E-mail je nepovinný, neplatí hodinový limit ani uzávěrka, jen kapacita. Potvrzení e-mailem jde vypnout.
- Rezervace: tabulka přihlášených jde na mobilu posouvat do strany.

## v0.4.14 — 2026-12-29

### Šablona „Mluvící bubliny“
- Titulka: hned pod menu baner s nejbližší akcí (název, datum, čas, místo) a tlačítkem „Rezervovat místo“ s předvybraným termínem. Bere se sám z termínů rezervací; bez volného termínu se nezobrazí.
- Rezervace: „Raději se nejdřív zeptat?“ má stejné písmo, barvu a avatar jako zprávy rozhovoru a od objednávky ho odděluje linka.
- Rezervace: má-li nabídka s „Poznámkou k rezervaci“ vypsaný volný termín, jde se na něj přihlásit (dřív poznámka vždy vedla jen na poptávku).

## v0.4.13 — 2026-12-29

### Šablona „Mluvící bubliny“
- Rezervace: nejdřív výběr lekce („Kterou lekci si vybíráš?“), bublina „Raději se nejdřív zeptat?“ až pod ním.

## v0.4.12 — 2026-12-17

Bezpečnostní opravy převzaté z auditu elvisek.cz (17. 12. 2026, elvisek.cz 0.19.0).

### Iva Vašková Core
- **Omezení pokusů o přihlášení** (login-guard 1.3.0): pokus se započítá ještě před ověřením hesla a pod zámkem v databázi, takže ani souběžné pokusy neprojdou víc než nastaveným počtem. Platí i pro kódy dvoufázového ověření (two-factor)
- **Aplikační hesla v REST** se počítají do blokace a do logu přihlášení, ze zablokované IP se neověřují
- **Zapomenuté heslo**: z jedné IP nejvýš 5 žádostí za 15 minut, jednomu uživateli nejvýš 3 e-maily s odkazem za hodinu
- **Skrytá uživatelská jména** (hardening 1.2.0): REST vrací pro neexistující jméno, e-mail i chybné heslo stejnou chybu, zapomenuté heslo pro neexistující účet odpoví jako po odeslání e-mailu, komentáře nemají třídu `comment-author-<login>`
- **Moduly srovnané s kanonem skillu** (bajtově shodné): two-factor 1.2.1, common 1.0.4 (filtr `ekc_settings_defaults`, `ekc_current_url()`), reservations 1.1.0 (razítko formuláře nejvýš 7 dní, limit 3 přihlášky za hodinu na e-mail, jméno bez odkazů, export a výmaz osobních údajů podle e-mailu v Nástrojích, telefon v CSV bez apostrofu), contact-form 1.0.2, testimonials 1.0.1, settings 1.1.1 (sekce Rezervace), uninstall ruší naplánované úlohy ekc_*

## v0.4.11 — 2026-11-30

### Šablona „Mluvící bubliny“
- Tlačítka u knih: odkaz na vlastní web (např. Ukázka) se otevírá ve stejném okně, nové okno jen pro odkazy jinam (i s/bez www).
- Recenze: výška balíčku bublin se přizpůsobí délce přední recenze, krátký text už nemá pod sebou prázdné místo.

## v0.4.10 — 2026-11-30

### Šablona „Mluvící bubliny“
- Rezervace: náhradník u plného termínu – pod přihláškou „Termín je plný? Zapiš se jako náhradník“, při jen plných termínech rovnou poptávka náhradníka s datem termínu.
- Text k individuální poptávce u nabídky (Nastavení stránky): místo, cena a jak se domluvíme – Soma Synergy (Velké Přílepy, 2200 Kč), Energetický obraz („Cena je na Tobě“).
- Bublina „Raději se nejdřív zeptat?“ s textem od Ivy; rezervace bez úvodní věty „Krátký rozhovor…“; Co nabízím na titulce „Tři možnosti transformačních prožitků, kterými Tě mohu provést“.

### Obsah webu (zadání Ivy 30. 11. 2026, mimo repo)
- Stránka Informovaný souhlas, oba souhlasy v přihlášce na ni odkazují; potvrzovací e-mail rezervace podle Ivy.
- Devět recenzí (ukázkové skryté), ukázky z obou knih s tlačítkem Ukázka, ikona webu ze zlatého sluníčka, kapacita termínů 8.

## v0.4.9 — 2026-11-27

### Šablona „Mluvící bubliny“
- Vzor „Jak lekce probíhá“: podtitul „Bezpečně a ve Tvém vlastním tempu“ a fáze v pořadí podle Ivy (vleže, bez úsilí, hudba, vědomý dotek, vlastní energie).
- Poznámka k rezervaci u nabídky (Nastavení stránky): po výběru nabídky ji rozhovor odpoví a místo přihlášky vede na předběžný zájem – Innerdance „od jara 2027“.
- Knihy: tlačítka Koupit a Ukázka (Nastavení stránky knihy) v kartě i na stránce knihy; kniha „připravuji“ jako karta bez odkazů; fotky knih se zaoblenými rohy; v kartě zkrácený popis.

### Obsah webu (zadání Ivy 27. 11. 2026, mimo repo)
- Texty Soma Synergy, Innerdance (s upozorněním a srovnáním se Soma Synergy), Energetický obraz, O mně (s kurzy a certifikacemi), úvod ke knihám a popisy knih; nové fotky úvodu, nabídek, O mně, knih a kontaktu.
- Nová kniha Duše píše verše, místo pro e-book „Hudba budoucnosti“ (připravuji); Dítě jako zrcadlo skryté (koncept).

## v0.4.8 — 2026-11-25

### Šablona „Mluvící bubliny“
- Oprava: slunce za knihami vycházelo až uprostřed, protože se dráha rozběhla, když byla vidět jen horní část pásu. Teď začíná vlevo dole, jakmile je vidět spodek pásu.

## v0.4.7 — 2026-11-25

### Šablona „Mluvící bubliny“
- Rozednívání za knihami je nižší (nezabírá celou obrazovku). Slunce vyjde vlevo dole a s rolováním stoupá po oblouku přes střed na druhou stranu, celou cestu ostré; rozsvěcuje oblohu a hvězdy slábnou. Teprve potom se rozostří a zprůhlední. Při rolování zpět zapadá. Spodek pásu je čistě bílý, bez viditelné hrany nad rezervací i bez linky pod knihami; bez textu „a zase zpátky do dne“.

## v0.4.6 — 2026-11-25

### Šablona „Mluvící bubliny“
- Svět knih na titulce navazuje přímo na vstupní noc: nadpis „Moje dětské knihy“ jen jednou (uprostřed noci) a knihy začínají hned pod ním, bez prázdné noci.
- Konec světa knih jako rozednívání: noc pod knihami v dlouhém přechodu přejde přes ranní barvy do bílé, hvězdy slábnou, uprostřed vyjde zlaté slunce a „a zase zpátky do dne“ (místo teček a bublinky).
- Zkušenosti z lekcí bez ostrého khaki pruhu – měkká záře za balíčkem recenzí.
- Stránky s úvodním textem, ale bez náhledového obrázku (Co nabízím…), mají místo osamocené bubliny zlaté slunce s fotkou Ivy jako O mně.
- Rezervace: rozhovor přes celou šířku panelu, odpovědi u pravého okraje (dřív odskočené doprostřed), formulář uprostřed panelu a tlačítko odeslání uprostřed formuláře.

## v0.4.5 — 2026-11-25

### Šablona „Mluvící bubliny“
- Stránka O mně bez náhledového obrázku má nahoře stejné zlaté slunce s fotkou Ivy a podpisem jako titulka.
- Blog na titulce až na konci, za Zkušenostmi z lekcí.
- Nový konec světa knih na titulce: místo zavírajícího se kruhu přes celou obrazovku má noc zaoblený spodek a pod ní postupně naskočí tečky, malá noční bublinka a „a zase zpátky do dne“.

## v0.4.4 — 2026-11-25

### Šablona „Mluvící bubliny“
- Bez pruhu s nejbližší lekcí nad hlavičkou; pruh se ukáže, jen když se do Přizpůsobit → Titulka → Pruh nad hlavičkou napíše text.
- O mně na titulce bez náhledového obrázku: místo osamocené bubliny mluví bublina ze zlatého slunce s fotkou Ivy (avatar) a podpisem.
- Kratší konec světa knih: bublina se zavírá, zatímco knihy odjíždějí, místo prázdné noci přes celou výšku okna.
- Náhled šablony ve Vzhled → Šablony (`screenshot.png`).

## v0.4.3 — 2026-11-25

### Šablona „Mluvící bubliny“
- Oprava: na titulce překrývala noční plocha za knihami konec světa knih (druhá kniha byla useknutá; chyba z v0.4.1).

## v0.4.2 — 2026-11-25

### Šablona „Mluvící bubliny“
- Rezervace: lekce k výběru pod sebou; bublina „Raději se nejdřív zeptat?“ je nad rozhovorem místo vedle něj, panel se tak nenatahuje.
- Nabídka se štítkem „skupinově“ (Innerdance…) se ptá „Skupinově, nebo individuálně?“ i bez vypsaného termínu; skupinově bez termínu vede na zprávu „dám vědět o dalším termínu“.

## v0.4.1 — 2026-11-25

### Šablona „Mluvící bubliny“
- Kratší a vyplněná mezera před vstupem do světa knih na titulce.
- Termíny v rezervaci s popisky pod sebou: Místo, Cena (u čísla doplní „Kč“), Volná místa ve tvaru 4/12.
- Stránka bez fotky, úryvku a štítků má obyčejný nadpis místo prázdné bubliny; úvodní bublina bez fotky je širší.
- Fotky nabídek a obálky knih jsou proklikávací na stránku lekce nebo knihy.
- Odkazy z menu mimo web (Soma Synergy, Kundalini Activation Training…) se otevírají v novém okně.

## v0.4.0 — 2026-11-25

### Nová šablona „Mluvící bubliny“ (`ivavaskova-bubliny`)
Zatím jen nainstalovat a projít v Živém náhledu – postup přechodu je v README. „Hvězdná noc“ zůstává jako záloha.
- **Nový vzhled webu podle varianty 5**, kterou si Iva vybrala: texty v bublinách s ocáskem k fotkám, oblázkové fotky se zlatým obrysem, khaki úvod se střídajícími se fotkami a rotujícím zlatým sluncem, dětské knihy v nočním světě, do kterého se vstupuje bublinou. Písma Bricolage Grotesque, Karla, Caveat a Playwrite CZ se načítají z webu, ne z Google.
- **Struktura webu praxe**: titulka, O mně, Co nabízím s nabídkami (šablona stránky „Nabídka“), Kontakt a rezervace (šablona „Kontakt a rezervace“), Moje dětské knihy (šablona „Svět knih“, knihy = podstránky), Blog. Titulka potřebuje statickou úvodní stránku (Domů) a stránku příspěvků (Blog).
- **Jak lekce probíhá**: vzor bloku s fázemi na dráze slunce (na mobilu pod sebou) a tlačítkem Objednat se; styly bloků Bublina, Noc s hvězdami a Kniha.
- **Rezervace jako krátký rozhovor**: lekce → skupinově, nebo individuálně → termín s volnými místy a přihláška, nebo poptávka individuální lekce. Bez JavaScriptu jsou oba formuláře pod sebou. Plovoucí tlačítko Rezervovat a pruh s nejbližším termínem.
- **Rotující recenze** jako balíček bublin (na titulce všechny, u nabídky jen k ní).
- Volby v Přizpůsobit → Titulka, Obecné (vlastní logo – zlaté sluníčko, do té doby zástupné) a Patička (kontakt, avatar, odběr novinek). Při přepnutí se převezme GA, sítě a patička; logo „Hvězdné noci“ zůstane jen jí.
- Přístupnost: menu i podmenu z klávesnice (Escape, Tab zůstává v otevřeném mobilním menu), viditelný fokus i na tmavých plochách, skryté tlačítko Rezervovat není v pořadí Tab; tisk stránky knih černě na bílé.

### Šablona „Hvězdná noc“
- **Aktualizace šablon**: nabídka aktualizace přijde i neaktivní šabloně (záloha, šablona pro Živý náhled) a každá šablona dostane svůj ZIP; dřív se aktualizovala jen aktivní šablona.
- Stránky chráněné heslem neprozradí text v popisu pro vyhledávače a sociální sítě.

### Iva Vašková Core
- **Rezervace** (nový modul): termíny skupinových lekcí s kapacitou, přihláška s GDPR a informovaným souhlasem, potvrzení e-mailem s odkazem na zrušení, upozornění správci, přehled přihlášených s CSV, mazání osobních údajů po termínu. Menu Rezervace, volby v Nastavení → Iva Vašková Core → Rezervace.
- **Recenze** (nový modul): Iva je píše v administraci (jméno, text, ke které nabídce), šablona je střídá; bez veřejných adres a sitemapy.
- **Kontaktní formulář** (modul): poptávka individuální lekce, zprávy v administraci (Zprávy z webu).
- **Automatické aktualizace**: žádná šablona vydávaná z tohoto repozitáře se neaktualizuje automaticky (dřív platilo jen pro „Hvězdnou noc“), nabídne se v Nástěnka → Aktualizace.
- **Dvoufázové ověření** zůstává volitelné i pro správce (nová verze modulu ho jinde ve výchozím stavu vyžaduje; tady platí „nevyžadovat“, dokud se volba v nastavení nezmění).
- Odinstalace pluginu smaže i termíny, recenze a zprávy z webu (dřív zůstaly bez údajů).

### Vydání
- Workflow vydání balí všechny šablony v `theme/` (každá vlastní ZIP, verze = tag).

## v0.3.0 — 2026-11-02

### Iva Vašková Core
- **Dvoufázové ověření**: v profilu si každý uživatel může zapnout přihlášení navíc kódem z aplikace v telefonu (Google Authenticator, Microsoft Authenticator, 1Password, Bitwarden…), dostane 10 záložních kódů. Volitelně ho jde vyžadovat u správců (Nastavení → Iva Vašková Core). Chybné kódy se počítají do blokace a zapisují do logu přihlášení.
- **WebP**: nově nahrané JPG a PNG se rovnou uloží jako WebP (menší soubory, fotky otočené podle EXIF). Starší obrázky jde převést v Nástroje → Údržba webu → Převod na WebP; původní soubory jdou do karantény a staré adresy se přesměrují.
- **Počítadlo zobrazení** bez cookies a bez osobních údajů: sloupec Zobrazení v přehledu článků a stránek, dnešní, týdenní a měsíční součty a nejčtenější články ve widgetu Zdraví webu. Nepočítá přihlášené ani roboty.
- **Upozornění na odpověď**: pod formulářem komentáře je zaškrtávátko „Pošlete mi e-mail, až někdo odpoví“; po schválení odpovědi přijde čtenáři e-mail s odkazem na odpověď a odkazem pro odhlášení.

### Šablona
- Vzhled zaškrtávátka upozornění na odpověď ve formuláři komentáře.

## v0.2.0 — 2026-11-02

Převod pluginu i šablony na kanonické moduly skillu `wp-custom-theme` — stejný kód jako na ostatních webech, opravy se pak dostanou na všechny weby najednou. Nastavení, log přihlášení i volby v Přizpůsobit se převedou samy při prvním otevření administrace.

### Šablona
- **Kanonické moduly** pro SEO, Google Analytics s cookie lištou, lightbox, videa, externí odkazy, sociální sítě, přepínač vzhledu, antispam komentářů a aktualizace; vzhled zůstává stejný.
- **Cookie lišta**: nový neutrální text a tlačítka **Odmítnout / Přijmout**, volba platí 12 měsíců, po odmítnutí se smažou cookies Google Analytics, přihlášení se neměří.
- **Lightbox** v nativním okně prohlížeče s počítadlem fotek („2 / 54“).
- **SEO**: odkaz `canonical` na všech stránkách, hledání a kanály se neindexují.
- **Přizpůsobit → Iva Vašková**: volby rozdělené do sekcí Patička, Sociální sítě, SEO a analytika a Články; dosavadní hodnoty zůstávají.
- Vyžaduje PHP 8.1 nebo novější (web běží na 8.5).

### Iva Vašková Core
- **Nastavení → Iva Vašková Core**: nová stránka se všemi volbami pluginu (přihlášení, zabezpečení, SEO, obsah, aktualizace, administrace). Ochrana obsahu se přesunula sem z Nastavení → Obecné.
- **Ochrana přihlášení**: opakované blokace z jedné IP se prodlužují, přihlašovací stránka ukazuje zbývající pokusy, v logu přihlášení jde blokace zrušit. Log zaznamenává i blokace.
- **Zabezpečení navíc**: vypnutý editor souborů v administraci, skrytá verze WordPressu, `readme.html` a `license.txt` nedostupné (blok v `.htaccess`), hromadné REST API jen pro přihlášené, hlavičky HSTS a Cross-Origin-Opener-Policy.
- **Údržba webu**: nové sekce Systém, Pozůstatky pluginů a Karanténa. Tabulky, volby a složky po odebraných pluginech jdou do karantény (nic se nemaže hned), smazat je jde až v sekci Karanténa.
- **Zdraví webu**: navíc přihlášení (neúspěšné pokusy, blokované IP) a čekající aktualizace.
- `/llms.txt`: úvod jde nastavit v Nastavení → Iva Vašková Core (do té doby zůstává dosavadní text).
- Vyžaduje PHP 8.1 nebo novější.

### Vydání
- Workflow vydání podle nové šablony skillu: PHP 8.5 jako na produkci.

## v0.1.2 — 2026-10-20

### Šablona
- **Přepínač vzhledu v patičce** místo ikony v menu: **Systém / Světlý / Tmavý**. „Systém“ se řídí nastavením zařízení, ruční volba se pamatuje.

### Iva Vašková Core
- Beze změny, jen nové číslo verze (plugin a šablona se vydávají společně).

## v0.1.1 — 2026-10-18

### Šablona
- **Podpis v patičce** jako na původním webu, na jednom řádku: „Copyright © 2018–2026 **Ivuš** · Design & code by ElvisEK“ (odkaz na elvisek.cz) · Nastavení cookies · Administrace. Jméno, autora i odkaz jde změnit v Přizpůsobit → Iva Vašková.

### Iva Vašková Core
- Beze změny, jen nové číslo verze (plugin a šablona se vydávají společně).

### Vydání
- Lokální vývoj v Dockeru přepnutý na PHP 8.5 (jako produkce).

## v0.1.0 — 2026-10-18

### Šablona
- **Nový vzhled „Hvězdná noc“** místo šablony Dollah: barvy z ilustrace v logu (tmavě modrá a zlaté hvězdičky), zaoblené karty článků ve třech sloupcích, vzdušnější typografie. Písma Comfortaa a Open Sans se načítají z webu, ne z Google.
- **Světlý a tmavý režim**: řídí se nastavením zařízení, přepíná se ikonou měsíce/slunce v menu a volba se pamatuje.
- **Mobil**: menu se schová pod tlačítko Menu, podmenu Kategorie a Tvořím se rozbalují klepnutím; nic nepřetéká do strany.
- **Hledání** ikonou lupy v menu.
- **Lightbox** na fotky v galeriích a článcích: šipky, klávesnice i přejetí prstem (nahrazuje wp-jquery-lightbox).
- **Externí odkazy** v článcích se otevírají v novém okně (nahrazuje Open External Links).
- **Sociální sítě** jako ikony v patičce; adresy v Přizpůsobit → Iva Vašková (nahrazuje Sticky Side Buttons).
- **Google Analytics 4 s cookie lištou**: měří se až po souhlasu návštěvníka, odkaz „Nastavení cookies“ v patičce; ID měření v Přizpůsobit (nahrazuje MonsterInsights a CookieYes).
- **SEO**: popis stránky, náhled při sdílení na sociálních sítích (Open Graph) a strukturovaná data článků.
- **Antispam komentářů** bez reCAPTCHA: skryté pole a kontrola času vyplnění.
- **YouTube playlisty** vložené odkazem se přehrají, i když první video playlistu zmizí.
- **Stránka 404** s hledáním a nejnovějšími články, **tisk** článků bez menu a patičky.
- Při přepnutí ze šablony Dollah se převezme menu a logo.
- **Aktualizace šablony z GitHubu** přes běžnou obrazovku aktualizací WordPressu.

### Iva Vašková Core
- **Ochrana přihlášení**: po 5 chybných pokusech za 15 minut se IP adresa na 30 minut zablokuje; chybová hláška neprozradí, jestli uživatel existuje (nahrazuje reCAPTCHA na přihlášení).
- **Log přihlášení**: Nástroje → Log přihlášení ukazuje posledních 200 pokusů, v seznamu uživatelů je sloupec Poslední přihlášení (nahrazuje Simple Login Log).
- **Info o serveru**: v patičce administrace verze PHP a databáze, IP serveru a využití paměti (nahrazuje Server IP & Memory Usage).
- **Automatické aktualizace** WordPressu, pluginů, šablon i překladů (nahrazuje Easy Updates Manager).
- **Ochrana obsahu**: návštěvníkům zakáže pravé tlačítko, kopírování, výběr textu a přetahování obrázků; přihlášených se netýká. Vypíná se v Nastavení → Obecné (nahrazuje RCD Right Click Disabler).
- **Sitemap** z WordPressu (`/wp-sitemap.xml`) bez seznamu uživatelů a s datem poslední změny; staré adresy `/sitemap.xml` se po odebrání starého pluginu přesměrují (nahrazuje Google XML Sitemaps).
- **`/llms.txt`**: stručný přehled webu a nejnovějších článků pro AI.
- **Zabezpečení**: vypnuté XML-RPC, skrytý seznam uživatelů v REST API, autorské archivy a `?author=` přesměrované na titulku, bezpečnostní HTTP hlavičky.
- **Údržba webu** (Nástroje → Údržba webu): velikost a optimalizace databáze, smazání tabulek po vypnutých a odebraných pluginech, největší a nepoužité obrázky, rozbité interní odkazy, úklid revizí, koše a transientů.
- **Zdraví webu**: widget na Nástěnce s verzemi a dostupnými aktualizacemi, velikostí databáze a uploads, komentáři ke schválení a časem poslední údržby.
- **Aktualizace pluginu z GitHubu** přes běžnou obrazovku aktualizací WordPressu.

### Vydání
- Založení repozitáře, workflow vydání z tagu `vX.Y.Z` (ZIP pluginu i šablony).
- Lokální vývoj v Dockeru s PHP 7.4 (`dev/`).
