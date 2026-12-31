# Job Finder

A job board where employees apply for jobs, companies manage their candidates and admins keep the site in order. Built with plain PHP and MySQL, with no framework and no JavaScript.

## The story behind it

This project started as a small demo that I built to show how I worked with PHP at one of the companies I worked for.

Over the years I have kept evolving, learning and refining the way I program, with new techniques, knowledge and improvements. Even so, this project keeps the essence of those first steps.

> **More than a new project, it is a continuation of my beginnings as a programmer.** It brings back that first way of working, reviews it with the experience I have gained over the years, and shows how my way of understanding and building software has evolved.

The code of that first demo is [in its own repository](https://github.com/IanMercadal/job-finder-php-old).

### Then and now

The same page in the first demo and today:

| The first demo | Today |
|---|---|
| ![Job search of the first demo](docs/first-demo.jpg) | ![Job search today, with filters by type, language and level](docs/jobs.jpg) |

And what is behind it:

| | The first demo | Today |
|---|---|---|
| **Pages** | The job search, the login and the sign-up worked. The rest were designs with sample text | All of them work with the database |
| **Users** | One kind of account | Employees, companies and admins, each with their own area |
| **Queries** | A new connection in every method, and filters written into the SQL | One shared connection and prepared statements |
| **Database** | Two technologies per job, and tables without relations | Any number of technologies and languages, joined with foreign keys |
| **Security** | Hashed passwords | Also escaped output, CSRF tokens, limited logins and ownership checks |
| **Tests** | None | Unit tests for the rules of the application |

## Try it

You need PHP 8.1 or later with the GD extension, Composer and MySQL 8.

1. Install the dependencies and create your configuration. Edit `config.php` if your MySQL user is not `root` without a password.

   ```
   composer install
   php -r "copy('config.example.php', 'config.php');"
   ```

2. Create the `job_finder_demo` database and fill it with sample data. You can also import both files, in this order, with phpMyAdmin or HeidiSQL.

   ```
   mysql -u root --default-character-set=utf8mb4 -e "source sql/schema.sql"
   mysql -u root --default-character-set=utf8mb4 -e "source sql/seed.sql"
   ```

3. Start the application and open <http://localhost:8000>.

   ```
   composer start
   ```

   With Apache, for example in Laragon, you can also open the project folder in the browser. It takes you to `public/`.

### Demo users

The password of every demo user is `Demo1234!`

| Email | Use it to |
|---|---|
| `empleado@example.com` | Search, apply and follow applications |
| `empresa@example.com` | Publish jobs and review candidates |
| `admin@example.com` | Manage users, jobs and lists |

## What each role can do

- **Visitors** browse jobs and companies.
- **Employees** search with filters, such as the languages they speak and their level, see if their experience is enough for a job, apply in one click and follow each application.
- **Companies** publish and edit jobs, compare the experience of each candidate with what the job asks for, and move them through the process: processing, advancing, hired or rejected.
- **Admins** block users and jobs, and edit the lists used in forms and filters.

<img src="docs/candidate.jpg" height="380" alt="Profile of a candidate as the company sees it"> <img src="docs/mobile.jpg" height="380" alt="Home page on a phone, with the menu at the bottom">

## Technical decisions

- **No framework and no JavaScript.** The goal was to practise what frameworks usually hide: sessions, routing by file, prepared statements and templates. The browser opens the windows with the `popover` attribute of HTML.
- **Access rules in one place.** `src/Access.php` lists who can open each page, and `bootstrap.php` applies it before the page runs. A page missing from the list is blocked, and a test checks that none is missing.
- **Security in every request.** Prepared statements, escaped output, CSRF tokens in every form that changes data, ownership checks before every change, a limit of failed logins, and headers that tell the browser to run no JavaScript at all.
- **Uploaded images are never published as they arrive.** `src/ImageUpload.php` reads the content of the file, not its name, and makes a new JPG from it. This removes hidden data, such as the location.
- **A `job_details` view in MySQL** gathers what every job card needs and decides the state of each job, so both rules are written once.

## How the code is organised

```
public/         The only folder the browser can reach. One file per page
src/            Access rules, helpers, search filters, form rules and one model per main table
views/          Layout, partials, forms and one view per page
sql/            Database structure and sample data
tests/          Unit tests
bootstrap.php   Session, error handling, access and CSRF checks, shared by every page
```

Each page follows the same steps: read the request, call a model, render a view.

Run the tests with `composer test`. They cover the access rules, the search filters, the form rules, the text sent by the browser, the uploaded images and the months of experience.

## What I would improve

- Integration tests against a real database
- Password recovery and email verification
- A limit on new accounts from the same place

## Credits

Icons by [Tabler Icons](https://tabler.io/icons). Illustrations by [unDraw](https://undraw.co). The profile photo and the standard company banner were generated with AI. All people and companies are fictional.
