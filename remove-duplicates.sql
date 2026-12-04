-- ============================================
-- REMOVE DUPLICATE BOOKS
-- Keeps the first occurrence (lowest id) of each
-- duplicate title+author combination, deletes the rest
-- Run in XAMPP Shell or phpMyAdmin SQL tab
-- ============================================

USE bookstore;

-- First, let's see how many duplicates exist (optional check)
-- SELECT title, author, COUNT(*) as count FROM books GROUP BY title, author HAVING count > 1;

-- Delete duplicates, keeping only the lowest id for each title+author pair
DELETE b1 FROM books b1
INNER JOIN books b2 
WHERE 
    b1.id > b2.id 
    AND b1.title = b2.title 
    AND b1.author = b2.author;

-- Check final count
SELECT COUNT(*) as total_books_after_cleanup FROM books;
