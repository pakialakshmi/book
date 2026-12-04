-- ============================================
-- RESET: Clear hardcoded image values
-- This makes PHP dynamically fetch covers by book title automatically
-- Run this in XAMPP Shell or phpMyAdmin SQL tab
-- ============================================

USE bookstore;

UPDATE books SET image = 'default-book.svg';
