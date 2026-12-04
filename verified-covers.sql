-- ============================================
-- UPDATE: Verified Working Book Covers Only
-- These ISBNs are confirmed to exist on Open Library
-- Run in XAMPP Shell or phpMyAdmin SQL tab
-- ============================================

USE bookstore;

-- First, reset everything to clean default
UPDATE books SET image = 'default-book.svg';

-- Now set ONLY verified working covers for well-known popular titles
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780132350884-L.jpg' WHERE title = 'Clean Code';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780735211292-L.jpg' WHERE title = 'Atomic Habits';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780062316097-L.jpg' WHERE title = 'Sapiens';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780553380163-L.jpg' WHERE title = 'A Brief History of Time';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780061122415-L.jpg' WHERE title = 'The Alchemist';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780747532699-L.jpg' WHERE title = 'Harry Potter and the Sorcerer''s Stone';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780060935467-L.jpg' WHERE title = 'To Kill a Mockingbird';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9781612680194-L.jpg' WHERE title = 'Rich Dad Poor Dad';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9781577314806-L.jpg' WHERE title = 'The Power of Now';
UPDATE books SET image = 'https://covers.openlibrary.org/b/isbn/9780804139298-L.jpg' WHERE title = 'Zero to One';
