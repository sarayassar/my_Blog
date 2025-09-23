My Blog

This is a web application for a personal blog, designed with different user roles and permissions. It allows an administrator to manage blog posts, while regular users can view and read the content.

Features

-   Admin Dashboard: A secure, password-protected area for the administrator to manage the blog.
-   Post Management (for Admin):
    -   **Create:** Publish new blog posts with a title and content.
    -   **Edit:** Modify existing posts.
    -   **Delete:** Remove posts from the blog permanently.
-   User-facing Blog: A public page where anyone can view and read the published blog posts.
-   Role-Based Access: The system ensures that only the administrator has permission to create, edit, or delete content.

 Technologies Used

Backend:PHP
Database:MySQL
Frontend: HTML, CSS

Installation and Setup

To run this project on your local machine, you will need a local server environment like XAMPP.

1.  Clone the repository or download the project files.
2.  Create a new databasein MySQL using phpMyAdmin.
3.  Import the provided database file (`.sql`) into your new database.
4.  Update the database connection file (e.g., `db_config.php`) with your local database credentials.
5.  Place the project folder** inside your local server's root directory (`htdocs` for XAMPP).
6.  Open your web browser** and navigate to `http://localhost/myblog` to get started.

 How to Use

As an Admin: Log in to the admin panel using the credentials set in your database. From there, you can add, edit, or delete posts.
As a Regular User: Simply open the main website URL to view and read the blog posts.


