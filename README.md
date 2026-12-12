\# BookStore



Aplikacion web në Laravel për menaxhimin e një katalogu librash. Përdoruesit e

regjistruar mund të shtojnë, editojnë dhe fshijnë librat e tyre, ndërsa çdo

përdorues i kyçur mund të shfletojë katalogun e plotë. Ky është projekti final

për lëndën e Laravel.



\## Veçoritë kryesore



\- Autentikim: regjistrim, hyrje dhe dalje (Laravel Breeze)

\- CRUD i plotë për librat me validim, flash messages dhe ngarkim fotoje

\- Route model binding dhe resource controller (`BookController`)

\- Marrëdhënie one-to-many: një përdorues ka shumë libra

\- Autorizim me `BookPolicy`: vetëm pronari mund ta editojë ose ta fshijë një libër

&#x20; (`authorize()` te controller-i dhe `@can` te view-të)

\- Middleware `auth` dhe `guest` për mbrojtjen e rrugëve

\- Dashboard që shfaq librat e përdoruesit të kyçur

\- Faqja e profilit: ndryshimi i emrit/emailit, i fjalëkalimit dhe fshirja e llogarisë

\- Faqosje (pagination) te lista e librave dhe te dashboard-i

\- Layout component me slots (`<x-layout>`) dhe component i ripërdorshëm me props

&#x20; (`<x-book-card :book="$book" />`)

\- Stilizim me Tailwind CSS dhe Alpine.js (menu mobile, dropdown i përdoruesit,

&#x20; alert që mbyllet)

\- Migrime (përfshirë `add\_user\_id\_to\_books\_table`, që ndryshon një tabelë

&#x20; ekzistuese), factories dhe seeders



\## Kërkesat



\- PHP 8.2 ose më i ri

\- Composer

\- Node.js dhe npm

\- SQLite (parazgjedhje) ose MySQL



\## Instalimi



```bash

composer install

npm install

cp .env.example .env

php artisan key:generate

```



Krijo skedarin e databazës SQLite (Windows PowerShell):



```powershell

New-Item database\\database.sqlite -ItemType File

```



Në Linux/macOS: `touch database/database.sqlite`



Sigurohu që `.env` ka:



```env

DB\_CONNECTION=sqlite

```



Pastaj ekzekuto migrimet dhe seeder-at, dhe lidh folderin e ruajtjes për fotot:



```bash

php artisan migrate --seed

php artisan storage:link

```



\## Nisja e projektit



Hap dy terminale në folderin e projektit:



```bash

npm run dev

```



```bash

php artisan serve

```



Hap `http://127.0.0.1:8000` në shfletues.



\## Llogaria demo



\- Email: `demo@example.com`

\- Fjalëkalimi: `password`



Seeder-i krijon edhe tre përdorues të tjerë, secili me pesë libra të rastësishëm.



\## Skedarët kryesorë



\- `routes/web.php`: rrugët, route groups, middleware

\- `app/Http/Controllers/BookController.php`: resource controller

\- `app/Policies/BookPolicy.php`: rregullat e autorizimit

\- `app/Models/Book.php`, `app/Models/User.php`: modelet dhe marrëdhënia

\- `database/migrations/`: skema, përfshirë migrimin që shton `user\_id`

\- `database/factories/BookFactory.php`, `database/seeders/`: të dhënat e testimit

\- `resources/views/components/`: component-et `layout` dhe `book-card`

\- `resources/views/books/`, `dashboard.blade.php`, `profile/`: faqet

