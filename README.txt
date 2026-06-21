NEWSWEEK


A) Završna PHP/MySQL aplikacija – datoteke u glavnoj mapi
- index.php              naslovnica koja čita vijesti iz baze
- kategorija.php         prikaz svih aktivnih vijesti iz kategorije
- clanak.php             detaljan prikaz jednog članka
- unos.html              HTML forma iz II. faze
- unos.php               PHP verzija forme za unos vijesti
- skripta.php            obrada forme, upload slike i spremanje u bazu
- administrator.php      prijava, izmjena, brisanje i arhiviranje vijesti
- registracija.php       registracija uz password_hash()
- odjava.php             prekid sesije
- connect.php            podatci za MySQL spajanje
- functions.php          pomoćne funkcije
- header.php/footer.php  zajedničko zaglavlje, navigacija i podnožje
- style.css              JEDINSTVENI VANJSKI CSS za završnu aplikaciju
- script.js              JS validacija registracije i potvrda brisanja
- schema.sql             baza, tablice, administrator i početne vijesti
- img/                   slike za početne članke i uploadane slike

B) I-faza-html/
Ovdje je zasebna, statična HTML/CSS verzija prve faze:
- index.html
- us.html
- world.html
- administracija.html
- zasebne HTML stranice za svaki članak
- style.css i img/



I. faza
- statični index.html i stranice pojedinih članaka
- semantički header, nav, main/section/article i footer
- vanjska CSS datoteka, responsivni prikaz

II. faza
- unos.html forma: naslov, sažetak, sadržaj, kategorija, slika, arhiva i gumbi
- POST metoda, action="skripta.php", enctype za upload slike
- skripta.php obrađuje unesene podatke i prikazuje članak

III. faza
- MySQL baza s tablicama vijesti i korisnik
- index.php, kategorija.php, clanak.php, administrator.php
- upload slika u img/
- arhivirane vijesti ne prikazuju se na naslovnici i u kategorijama

V. faza
- registracija, hashiranje lozinki s password_hash()
- prijava s password_verify()
- PHP session
- prepared statements za pristup bazi i zaštitu od SQL injectiona
- administrator može uređivati, brisati i arhivirati vijesti

3. LOKALNO POKRETANJE U XAMPP-U

1. Raspakiraj ovu mapu u:
   C:\xampp\htdocs\newsweek-kompletni-projekt\

2. Pokreni XAMPP Control Panel i klikni Start uz:
   - Apache
   - MySQL

3. U pregledniku otvori:
   http://localhost/phpmyadmin

4. Klikni Import, odaberi datoteku schema.sql iz glavne mape projekta
   i klikni Import/Go.

5. Otvori završnu aplikaciju:
   http://localhost/newsweek-kompletni-projekt/index.php


POČETNI ADMIN:
- korisničko ime: admin
- lozinka: Admin123!






