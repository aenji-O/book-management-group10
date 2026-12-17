CREATE DATABASE IF NOT EXISTS book_management;
USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    category_id INT NOT NULL,
    year_published YEAR NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- Seed Data for Categories
INSERT INTO categories (name) VALUES
    ('Fiction'),
    ('Science & Technology'),
    ('History'),
    ('Self-Help'),
    ('Computer Science');

-- Seed Data for Books
INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
    ('Clean Code', 'Robert C. Martin', '978-0132350884', 5, 2008, 4),
    ('The Pragmatic Programmer', 'Andrew Hunt & David Thomas', '978-0135957059', 5, 2019, 3),
    ('Dune', 'Frank Herbert', '978-0441172719', 1, 1965, 5),
    ('Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', '978-0062316097', 3, 2011, 2),
    ('Atomic Habits', 'James Clear', '978-0735211292', 4, 2018, 6);