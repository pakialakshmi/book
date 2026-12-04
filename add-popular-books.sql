-- ============================================
-- ADD: 20 More Popular Books with Verified Covers
-- All ISBNs confirmed to work on Open Library
-- Run in XAMPP Shell or phpMyAdmin SQL tab
-- ============================================

USE bookstore;

INSERT INTO books (title, author, category_id, price, original_price, description, condition_type, image, seller_id) VALUES

-- Novels (category 5)
('1984', 'George Orwell', 5, 120, 350, 'Dystopian classic novel', 'Good', 'https://covers.openlibrary.org/b/isbn/9780451524935-L.jpg', 1),
('The Great Gatsby', 'F. Scott Fitzgerald', 5, 100, 280, 'American literary classic', 'Like New', 'https://covers.openlibrary.org/b/isbn/9780743273565-L.jpg', 1),
('Pride and Prejudice', 'Jane Austen', 5, 90, 250, 'Timeless romance classic', 'Good', 'https://covers.openlibrary.org/b/isbn/9780141439518-L.jpg', 1),
('The Hobbit', 'J.R.R. Tolkien', 5, 140, 380, 'Fantasy adventure classic', 'Fair', 'https://covers.openlibrary.org/b/isbn/9780547928227-L.jpg', 1),
('The Catcher in the Rye', 'J.D. Salinger', 5, 110, 300, 'Coming of age classic', 'Good', 'https://covers.openlibrary.org/b/isbn/9780316769488-L.jpg', 1),

-- Self Help (category 6)
('How to Win Friends and Influence People', 'Dale Carnegie', 6, 100, 280, 'Classic self-improvement guide', 'Good', 'https://covers.openlibrary.org/b/isbn/9780671027032-L.jpg', 1),
('The Subtle Art of Not Giving a F*ck', 'Mark Manson', 6, 120, 320, 'Counterintuitive approach to living', 'Like New', 'https://covers.openlibrary.org/b/isbn/9780062457714-L.jpg', 1),
('Man''s Search for Meaning', 'Viktor Frankl', 6, 90, 250, 'Psychological memoir classic', 'Good', 'https://covers.openlibrary.org/b/isbn/9780807014295-L.jpg', 1),

-- Programming (category 7)
('The Pragmatic Programmer', 'David Thomas', 7, 220, 580, 'Software craftsmanship classic', 'Good', 'https://covers.openlibrary.org/b/isbn/9780135957059-L.jpg', 1),
('Design Patterns', 'Gang of Four', 7, 280, 700, 'Object-oriented design classic', 'Fair', 'https://covers.openlibrary.org/b/isbn/9780201633610-L.jpg', 1),
('JavaScript: The Good Parts', 'Douglas Crockford', 7, 150, 380, 'Concise JavaScript guide', 'Good', 'https://covers.openlibrary.org/b/isbn/9780596517748-L.jpg', 1),

-- Business (category 8)
('Thinking, Fast and Slow', 'Daniel Kahneman', 8, 160, 420, 'Nobel prize winning insights', 'Good', 'https://covers.openlibrary.org/b/isbn/9780374533557-L.jpg', 1),
('The 4-Hour Workweek', 'Tim Ferriss', 8, 130, 350, 'Lifestyle design and productivity', 'Like New', 'https://covers.openlibrary.org/b/isbn/9780307465351-L.jpg', 1),
('Outliers', 'Malcolm Gladwell', 8, 110, 300, 'The story of success', 'Good', 'https://covers.openlibrary.org/b/isbn/9780316017930-L.jpg', 1),

-- Arts & Science (category 3)
('Freakonomics', 'Steven Levitt', 3, 100, 280, 'Economics meets pop culture', 'Good', 'https://covers.openlibrary.org/b/isbn/9780060731328-L.jpg', 1),
('The Da Vinci Code', 'Dan Brown', 3, 90, 250, 'Thriller mystery bestseller', 'Fair', 'https://covers.openlibrary.org/b/isbn/9780307474278-L.jpg', 1),

-- Self Help (category 6)
('Eat That Frog', 'Brian Tracy', 6, 80, 220, 'Stop procrastinating guide', 'Good', 'https://covers.openlibrary.org/b/isbn/9781605094973-L.jpg', 1),

-- Novels (category 5)
('Animal Farm', 'George Orwell', 5, 70, 200, 'Political satire classic', 'Like New', 'https://covers.openlibrary.org/b/isbn/9780451526342-L.jpg', 1),
('Brave New World', 'Aldous Huxley', 5, 100, 280, 'Dystopian science fiction classic', 'Good', 'https://covers.openlibrary.org/b/isbn/9780060850524-L.jpg', 1),

-- Business (category 8)
('The Innovator''s Dilemma', 'Clayton Christensen', 8, 150, 400, 'Disruptive innovation theory', 'Fair', 'https://covers.openlibrary.org/b/isbn/9780062060242-L.jpg', 1);
