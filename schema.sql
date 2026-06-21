CREATE DATABASE IF NOT EXISTS newsweek_projekt
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE newsweek_projekt;

DROP TABLE IF EXISTS korisnik;
DROP TABLE IF EXISTS vijesti;

CREATE TABLE vijesti (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    datum DATE NOT NULL,
    autor VARCHAR(100) NOT NULL,
    naslov VARCHAR(255) NOT NULL,
    sazetak VARCHAR(500) NOT NULL,
    tekst TEXT NOT NULL,
    slika VARCHAR(255) NOT NULL,
    kategorija VARCHAR(64) NOT NULL,
    arhiva TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE korisnik (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(64) NOT NULL,
    prezime VARCHAR(64) NOT NULL,
    korisnicko_ime VARCHAR(50) NOT NULL UNIQUE,
    lozinka VARCHAR(255) NOT NULL,
    razina TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES
('Administrator', 'Newsweek', 'admin', '$2y$12$StJzyNHSAg/x.Qif9NIYW.tq.m1gWX9sJs85WjUfnCJ8zu4QiAT0S', 1);

INSERT INTO vijesti (datum, autor, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES
('2019-05-18', 'Redakcija', 'Bill Maher Tears Into Restrictive New Anti-Abortion Laws',
'Komentator je u večernjoj emisiji otvorio raspravu o novim zakonima i javnoj reakciji.',
'U studiju je rasprava bila usmjerena na posljedice novog zakonodavstva i na način na koji političke odluke utječu na svakodnevni život. Gosti su iznijeli različita mišljenja, a završna poruka bila je da javna debata mora ostati otvorena i argumentirana.\n\nOvaj tekst je demonstracijski sadržaj za projekt. Možeš ga izmijeniti u administraciji ili unijeti vlastiti članak preko forme za unos vijesti.',
'bill-maher.jpg', 'us', 0),

('2019-05-18', 'Redakcija', 'John McAfee Is Running for President and Wants You to Wake the F*** Up',
'Poduzetnik je ponovno privukao pozornost nekonvencionalnim nastupom i porukom biračima.',
'Kampanja je predstavljena kao spoj provokativnog nastupa, tehnoloških tema i kritike političkog sustava. U ovom primjeru vijest služi za prikaz kartica, kategorija i detaljne stranice članka.\n\nSadržaj je namjerno originalan i služi samo kao tekst za vježbu u PHP i MySQL projektu.',
'john-mcafee.jpg', 'us', 0),

('2019-05-17', 'Redakcija', 'A Loud Voice Returns to the Public Stage',
'Izjava s konferencije pokrenula je novu raspravu o privatnosti, tehnologiji i politici.',
'Govornik je u razgovoru naglasio da tehnološke platforme imaju velik utjecaj na javnu raspravu. Analitičari ističu da se takve teme sve češće pojavljuju u predizbornim kampanjama i medijima.\n\nČlanak je dio početnih podataka baze i može se uređivati ili brisati kroz administratorsku stranicu.',
'john-mcafee-alt.jpg', 'us', 0),

('2019-05-18', 'Redakcija', 'Eurovision 2019: Israelis and Palestinians Fight to Be Heard',
'Glazbeni događaj okupio je publiku, umjetnike i prosvjednike s različitim porukama.',
'Uz nastupe na pozornici, pažnju su privukle poruke iz publike i aktivnosti oko dvorane. Organizatori su se suočili s nizom pitanja o vidljivosti, sigurnosti i pravu na javni izraz.\n\nOvaj tekst je demonstracijski sadržaj za kolegijski projekt i nije prijepis izvornog članka.',
'eurovision.jpg', 'world', 0),

('2019-05-17', 'Redakcija', 'Could U.S. Defeat Iran’s Navy? This Exercise Shows War Would Not Be Easy',
'Vojna simulacija pokazala je koliko bi sukob na moru mogao biti složen i nepredvidiv.',
'Pomorske vježbe često pokazuju razliku između tehničke nadmoći i stvarnih uvjeta na terenu. U tijesnim pomorskim prolazima važnu ulogu imaju brzina, informacije, logistika i sposobnost prilagodbe.\n\nPrimjer članka zamišljen je kao sadržaj za prikaz detaljne stranice. Fotografija je izrezana iz slike dostavljene uz zadatak.',
'iran-navy-hero.jpg', 'world', 0),

('2019-05-16', 'Redakcija', 'Maritime Strategy at a Turning Point',
'Nova analiza odnosa snaga na moru otvara pitanja o taktici, savezništvima i tehnologiji.',
'Analitičari podsjećaju da pomorska strategija nije samo pitanje velikih brodova. Ulogu imaju komunikacije, izviđanje, lokalni uvjeti i odluke koje se donose u kratkom vremenu.\n\nOva vijest koristi thumbnail dobiven iz dostavljenog predloška, kako je traženo u zadatku.',
'iran-navy-alt.jpg', 'world', 0),

('2019-05-18', 'Redakcija', 'Kako slike oblikuju poruku u medijima',
'Vizualni detalji često postaju najbrži način na koji publika razumije složenu temu.',
'Fotografija, kadar i boja mogu istaknuti emociju, sukob ili autoritet. Zato dizajn vijesti mora voditi računa o odnosu slike, naslova i teksta.\n\nOvaj članak služi kao dodatna kategorija u projektu i koristi dopušteni thumbnail iz dostavljenih slika.',
'iran-pressure.jpg', 'culture', 0),

('2019-05-15', 'Redakcija', 'Publika, prosvjed i javni prostor',
'Kratki pregled načina na koje događaji uživo stvaraju prostor za različite društvene poruke.',
'Javni događaji stvaraju mnogo paralelnih priča: onu na pozornici, onu u publici i onu koja se prenosi kroz medije. Dizajn stranice ovdje prikazuje kako se takve priče mogu organizirati po kategorijama.\n\nTekst je originalan primjer sadržaja za vježbu.',
'eurovision.jpg', 'culture', 0),

('2019-05-14', 'Redakcija', 'Vizualna retorika televizijskog kadra',
'Kadar, boje i grafike mogu promijeniti osjećaj hitnosti i važnosti neke vijesti.',
'Televizijski kadar kombinira lice voditelja, grafike, boju i pokret. Zajedno stvaraju poruku koja gledatelju daje kontekst prije nego što čuje cijelu priču.\n\nČlanak se nalazi u kategoriji Kultura kao demonstracija treće proizvoljne kategorije.',
'iran-presenter.jpg', 'culture', 0);
