# BookStore

Aplikacion web në Laravel për menaxhimin e një katalogu librash. Përdoruesit e
regjistruar mund të shtojnë, editojnë dhe fshijnë librat e tyre, ndërsa çdo
përdorues mund të shfletojë katalogun. Ky është projekti final për lëndën e Laravel.

## Veçoritë kryesore

- Autentikim: regjistrim, hyrje dhe dalje (Laravel Breeze)
- CRUD i plotë për librat me validim, flash messages dhe ngarkim fotoje
- Route model binding dhe resource controller (`BookController`)
- Marrëdhënie one-to-many: një përdorues ka shumë libra
- Autorizim me `BookPolicy`: vetëm pronari mund ta editojë ose ta fshijë një libër
  (`authorize()` te controller-i dhe `@can` te view-të)
- Middleware `auth` dhe `guest` për mbrojtjen e rrugëve
- Dashboard që shfaq librat e përdoruesit të kyçur
- Faqja e profilit: ndryshimi i emrit/emailit, i fjalëkalimit dhe fshirja e llogarisë
- Faqosje (pagination) te lista e librave dhe te dashboard-i
- Layout component me slots (`<x-layout>`) dhe component i ripërdorshëm me props
  (`<x-book-card :book="$book" />`)
- Stilizim me Tailwind CSS dhe Alpine.js (menu mobile, dropdown i përdoruesit,
  alert që mbyllet)
- Migrime (përfshirë `add_user_id_to_books_table`, që ndryshon një tabelë
  ekzistuese), factories dhe seeders

## Kërkesat

- PHP 8.2 ose më i ri
- Composer
- Node.js dhe npm
- SQLite (parazgjedhje)

## Instalimi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Sigurohu që `.env` ka `DB_CONNECTION=sqlite`. Pastaj ekzekuto migrimet dhe
seeder-at. Nëse skedari i databazës SQLite nuk ekziston, Laravel pyet nëse
dëshiron ta krijojë; përgjigju `yes`.

```bash
php artisan migrate --seed
php artisan storage:link
```

## Nisja e projektit

Hap dy terminale në folderin e projektit:

```bash
npm run dev
```

```bash
php artisan serve
```

Hap `http://127.0.0.1:8000` në shfletues.

Nëse nuk do të lësh `npm run dev` të hapur, ekzekuto një herë `npm run build`.

Nëse përdor Laravel Herd, vendose projektin te folderi i Herd dhe hape te
`http://bookstore.test`; atëherë nuk të duhet `php artisan serve`.

## Llogaria demo

- Email: `demo@example.com`
- Fjalëkalimi: `password`

Seeder-i krijon edhe pesë përdorues të tjerë me libra nga Open Library (nëse nuk ka
internet, përdoret factory).

## Skedarët kryesorë

- `routes/web.php`: rrugët, route groups, middleware
- `app/Http/Controllers/BookController.php`: resource controller
- `app/Policies/BookPolicy.php`: rregullat e autorizimit
- `app/Models/Book.php`, `app/Models/User.php`: modelet dhe marrëdhënia
- `database/migrations/`: skema, përfshirë migrimin që shton `user_id`
- `database/factories/BookFactory.php`, `database/seeders/`: të dhënat e testimit
- `resources/views/components/`: component-et `layout` dhe `book-card`
- `resources/views/books/`, `dashboard.blade.php`, `profile/`: faqet
