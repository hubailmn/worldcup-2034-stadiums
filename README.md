# World Cup 2034 Stadiums

A web development group project about the stadiums planned for the 2034 FIFA World Cup in Saudi Arabia.

## Features

- **Stadium Explorer:** Browse all 15 stadiums with search and filtering by stadium name or host city.
- **Tournament Rounds:** View tournament stages and the proposed host cities list.
- **User Bookings:** Register, log in, book stadium visits, and manage or cancel reservations.
- **Admin Dashboard:** Full CRUD management (add, edit, delete) for stadium records using prepared SQL statements.

## Run locally

Use PHP 8.3 or newer with `mysqli` and `mbstring`, plus MySQL. Start MySQL and run these commands from the project folder:

```bash
mysql -u root < database.sql
php -S 127.0.0.1:8000 -t public
```

Open <http://127.0.0.1:8000>. Add `-p` to the MySQL command if your account has a password.
The PHP connection defaults to the Lab 10 setup (local MySQL, user `root`, no password).
Set `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` in the server environment for other setups.

`database.sql` sets up 15 stadiums, accounts, and bookings. It also refreshes the updated fields of any
original starter stadiums that still use the original values.

## Demonstration

- Open the home page, search by stadium or city, click **Quick details**, then open a stadium page.
- Open **Rounds** for both required tables and the list of proposed host cities.
- Create an account, log in, and save a demo booking from a stadium page. Saved bookings can be canceled from **My bookings**.
- To demonstrate stadium insert, update, and delete, create a regular account, then promote that account in MySQL.
  Use the email you registered with:

  ```sql
  UPDATE stadiums2034.users SET is_admin = 1 WHERE email = 'your-email@example.com';
  ```

  Sign out and back in, then use **Dashboard**. Add, edit, and delete a sample stadium to keep the 15 supplied records for grading.

The main pages are `index.php`, `stadium.php?id=…`, `rounds.php`, `about.php`, `login.php`,
`register.php`, `bookings.php`, and `dashboard.php`. PHP uses shared header and footer files.
The dashboard uses the same prepared MySQL queries and HTML forms used in Lab 10. JavaScript uses DOM events
and form validation from Lecture 6. CSS uses Flexbox, Grid, media queries, and hover effects from Labs 7 and 7 Part 2.

For the Blackboard code ZIP, include `public/`, `src/`, `database.sql`, and this README.

## Production deployment

The project deployment URL is <https://worldcup-2034.hubailmn.cc>.

Nginx must serve **only `public/`**, with these settings inside the site's server
block (alongside its HTTPS configuration):

```nginx
root /apps/worldcup-2034-stadiums/public;
index index.php index.html;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ /\. {
    deny all;
}

location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/worldcup-2034.sock;
}
```

The current VPS uses Nginx and PHP 8.3-FPM with a dedicated `worldcup-2034` pool.
Both services start on boot and automatically restart if they exit unexpectedly.
The live Nginx configuration is at
`/etc/nginx/sites-available/worldcup-2034.hubailmn.cc`.

Import `database.sql` and configure the database environment in PHP-FPM before serving the application.

For ordinary PHP and asset updates:

```bash
git -C /apps/worldcup-2034-stadiums pull --ff-only
```

No service restart is needed for ordinary PHP or asset changes.
