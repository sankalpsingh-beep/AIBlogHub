# AI BlogHub – Full Stack Application

AI BlogHub is a full-stack application that displays curated blog articles from **BeyondChats**. The frontend is built using **React**, and it consumes a **Laravel REST API** to fetch articles. Users can view article summaries and click **Read More** to open the original blog post in a new tab.

---

## Key Features

- Fetches articles dynamically from a REST API  
- Displays article title, excerpt, and source URL  
- External blog links open in a new browser tab  
- Custom-designed UI using plain CSS (no UI frameworks)  
- Responsive layout for desktop and mobile devices  
- Laravel backend scrapes blogs and stores them in SQLite  

---

## Tech Stack

- **React** – Component-based UI with hooks  
- **Axios** – API communication  
- **CSS** – Custom styling for precise control  
- **PHP / Laravel** – Backend framework for API and scraping  
- **SQLite** – Lightweight database for storing articles  

---

## API Endpoints

```http
GET http://127.0.0.1:8000/api/articles
GET http://127.0.0.1:8000/api/articles/{id}
POST http://127.0.0.1:8000/api/articles
PUT http://127.0.0.1:8000/api/articles/{id}
DELETE http://127.0.0.1:8000/api/articles/{id}
````

Each article response includes metadata and a direct URL to the full blog post.

---

## Architecture / Data Flow

```
Browser (User Interface)
        │
        ▼
React App (Frontend) – Axios requests
        │
        ▼
Laravel API (Backend) – Controllers
        │
        ▼
SQLite Database – Articles (Title, URL, Excerpt)
```

---

## Design Decisions

* No routing library used since articles are external
* Custom CSS used for flexibility over UI frameworks
* Component-based structure for maintainability
* UX inspired by modern SaaS and content platforms

---

## Backend Setup (Laravel)

1. **Install PHP & Composer**

```bash
brew install php composer
php -v
composer -V
```

2. **Create Laravel Project**

```bash
composer create-project laravel/laravel beyondchats-scraper
cd beyondchats-scraper
code .
```

3. **Configure SQLite Database**

```bash
mkdir database/db
touch database/db/database.sqlite
```

Update `.env`:

```
DB_CONNECTION=sqlite
DB_DATABASE=/database/db/database.sqlite
```


4. **Create Articles Table**

```bash
php artisan make:model Article -m
php artisan migrate
```

Fields: `title`, `url` (unique), `excerpt`.

5. **Scrape Blogs**

```bash
php artisan make:command ScrapeBeyondChats
php artisan scrape:beyondchats
```

6. **Start Backend Server**

```bash
php artisan serve
```

Base URL: `http://127.0.0.1:8000`

7. **Verify Data**

```bash
php artisan tinker
App\Models\Article::all();
```

---

## Frontend Setup (React)

1. **Install Dependencies**

```bash
npm install
npm install axios
```

2. **Start Development Server**

```bash
npm start
```

Frontend runs on `http://localhost:3000`.

> Ensure Laravel backend is running before starting the frontend.

---

## How to Run the Project

1. Start the Laravel backend:

```bash
php artisan serve
```

2. Start the React frontend:

```bash
npm install
npm start
```

3. Open `http://localhost:3000` in your browser.
