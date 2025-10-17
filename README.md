# PHP REST API Boilerplate for a Minimalist Blog Platform

This repository contains a lightweight, dependency-free REST API boilerplate built with vanilla PHP. It is designed to be highly portable, secure, and easy to deploy on shared hosting environments where command-line access is not available.

This API serves as the backend for a multi-blog platform where each blog is identified by a unique subdomain.

## ✨ Core Features

*   **Zero Dependencies:** Runs on any standard PHP & MySQL server without needing Composer or other package managers.
*   **Secure by Design:** The application logic (`src` folder) is kept separate from the public web root (`public` folder) to prevent direct access to sensitive files.
*   **RESTful Routing:** Clean, user-friendly URL structure (e.g., `/julio/posts`) powered by a simple, regex-based router.
*   **Scalable Structure:** Organized into Models, Controllers, and a central configuration, making it easy to maintain and extend.
*   **Easy Configuration:** All database credentials and application settings are centralized in a single configuration file.
*   **Shared Hosting Ready:** Designed specifically to be uploaded via FTP and run immediately.

## 💻 Tech Stack

*   **PHP 8.x** (Compatible with 7.4+)
*   **MySQL / MariaDB**

## 📂 Project Structure

The project uses a clear and secure directory structure to separate public assets from application logic.

```
editora_api_boilerplate/
│
├── public/                 # <-- Your server's web root (e.g., public_html) points here.
│   ├── .htaccess           # Handles URL rewriting for clean URLs.
│   └── index.php           # The single public entry point for all API requests.
│
├── src/                    # <-- This folder MUST live OUTSIDE the public web root.
│   ├── Config/             # All configuration files.
│   ├── Controllers/        # Handles request logic and orchestrates responses.
│   ├── Core/               # The core API engine (Router, Database, Response).
│   ├── Functions/          # Global helper functions.
│   ├── Models/             # Handles all database interactions.
│   └── routes.php          # Defines all API endpoints.
│
├── bootstrap.php           # Initializes the application environment.
├── .htaccess               # Top-level .htaccess for routing into /public.
└── README.md               # This file.
```

## 🚀 Getting Started

Follow these instructions to get the API up and running.

### 1. Database Setup

1.  Create a new database in your MySQL/MariaDB server.
2.  Import the provided SQL schema to create the `blogs` and `pages` tables and insert the sample data.

### 2. Configuration

1.  Open the `src/Config/database.php` file.
2.  Update the `principal` array with your database host, name, username, and password.

    ```php
    // src/Config/database.php
    return [
        'principal' => [
            'host' => 'localhost',
            'dbname' => 'your_database_name', // <-- CHANGE THIS
            'user' => 'your_database_user',    // <-- CHANGE THIS
            'pass' => 'your_database_password',  // <-- CHANGE THIS
            'charset' => 'utf8mb4'
        ],
        // ...
    ];
    ```

### 3. Server Deployment (Shared Hosting)

This is the most critical step for security.

1.  In your hosting file manager, navigate to the root directory (e.g., `/home/username/`).
2.  Create a new directory for the application logic (e.g., `my_api_app`).
3.  Upload the `src` folder, `bootstrap.php`, and the root `.htaccess` file into this new `my_api_app` directory.
4.  Navigate into your public web root directory (`public_html` or `www`).
5.  Upload the **contents** of the `public` folder from the project (`index.php` and `.htaccess`) into `public_html`.
6.  **Edit `public_html/index.php`** and adjust the path in the first line to correctly point to the `bootstrap.php` file.

    ```php
    // public_html/index.php
    
    // Change this line:
    // require_once __DIR__ . '/../bootstrap.php';
    
    // To this (matching the folder name you created in step 2):
    require_once __DIR__ . '/../my_api_app/bootstrap.php';
    ```

### 4. Local Development (Optional)

For local testing, you can use PHP's built-in web server.

1.  Navigate to the project's root directory in your terminal.
2.  Run the following command. This correctly sets the `public` folder as the web root.
    ```sh
    php -S localhost:8000 -t public
    ```
3.  The API will be available at `http://localhost:8000`.

## 📖 API Endpoints

Here are the available API endpoints. Replace `your-api-domain.com` with your actual domain.

---

### Get Blog Information

Retrieves the main details of a specific blog.

*   **Endpoint:** `GET /{subdomain}`
*   **Example Request:**
    ```sh
    curl http://your-api-domain.com/julio
    ```
*   **Example Response (200 OK):**
    ```json
    {
        "id": 1,
        "subdomain": "julio",
        "title": "Julio's Travel Adventures",
        "description": "Exploring the world one country at a time",
        "theme": "default",
        "color_palette": "dark-blue",
        "font_set": "modern",
        "created_at": "2025-10-18 10:00:00"
    }
    ```

---

### Get Homepage Posts for a Blog

Retrieves a list of posts that are marked to be shown on the homepage.

*   **Endpoint:** `GET /{subdomain}/posts`
*   **Example Request:**
    ```sh
    curl http://your-api-domain.com/julio/posts
    ```
*   **Example Response (200 OK):**
    ```json
    [
        {
            "id": 5,
            "slug": "beach-paradise",
            "title": "Finding Paradise in Thailand",
            "excerpt": "Discovering the most beautiful beaches in Thailand and hidden gems.",
            "page_type": "post",
            "created_at": "2025-10-18 10:00:00"
        },
        {
            "id": 4,
            "slug": "first-post",
            "title": "My First Adventure in Japan",
            "excerpt": "My incredible journey through Japan - from Tokyo to Kyoto and beyond.",
            "page_type": "post",
            "created_at": "2025-10-18 10:00:00"
        }
    ]
    ```

---

### Get a Specific Page or Post

Retrieves the full content of a single page or post by its slug.

*   **Endpoint:** `GET /{subdomain}/pages/{slug}`
*   **Example Request (for a post):**
    ```sh
    curl http://your-api-domain.com/julio/pages/first-post
    ```
*   **Example Response (200 OK):**
    ```json
    {
        "id": 4,
        "blog_id": 1,
        "slug": "first-post",
        "title": "My First Adventure in Japan",
        "content": "<p>Japan was absolutely incredible! ...</p>",
        "page_type": "post",
        "show_on_home": 1,
        "excerpt": "My incredible journey through Japan - from Tokyo to Kyoto and beyond.",
        "seo_title": null,
        "seo_description": null,
        "seo_keywords": null,
        "created_at": "2025-10-18 10:00:00",
        "updated_at": "2025-10-18 10:00:00"
    }
    ```

## 🛠️ How to Extend the API

Adding a new resource (e.g., "Comments") is straightforward:

1.  **Create a Model:** Create `src/Models/CommentModel.php`. Add methods like `findAllByPostId()` that contain your SQL queries.
2.  **Create a Controller:** Create `src/Controllers/CommentController.php`. Create methods like `getCommentsForPost($subdomain, $postSlug)`. This controller will use your `CommentModel` to fetch data.
3.  **Define the Route:** Open `src/routes.php` and add the new endpoint. Remember to place more specific routes before more generic ones.
    ```php
    // src/routes.php
    return [
        // ... existing routes
        [HttpMethods::GET, '/{subdomain}/pages/{slug}/comments', 'CommentController', 'getCommentsForPost'],
    ];
