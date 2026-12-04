-- ============================================
-- FIX: Book Images + Add Many More Sample Books
-- Run this in XAMPP Shell or phpMyAdmin SQL tab
-- ============================================

USE bookstore;

-- Fix existing books to use SVG placeholder
UPDATE books SET image = 'default-book.svg' WHERE image = 'default-book.png' OR image IS NULL OR image = '';

-- ============================================
-- Add More Sample Books (Category-wise)
-- Categories: 1=Engineering, 2=Medical, 3=Arts & Science,
-- 4=School Books, 5=Novels, 6=Self Help, 7=Programming, 8=Business
-- ============================================

INSERT INTO books (title, author, category_id, price, original_price, description, condition_type, image, seller_id) VALUES

-- Engineering (category_id = 1)
('Strength of Materials', 'R.K. Bansal', 1, 180, 550, 'Core mechanical engineering textbook', 'Good', 'default-book.svg', 1),
('Digital Logic Design', 'Morris Mano', 1, 220, 600, 'Standard reference for digital systems', 'Like New', 'default-book.svg', 1),
('Engineering Mathematics Vol 1', 'B.S. Grewal', 1, 150, 450, 'Covers calculus, algebra, differential equations', 'Good', 'default-book.svg', 1),
('Thermodynamics', 'P.K. Nag', 1, 200, 580, 'Mechanical engineering core subject', 'Fair', 'default-book.svg', 1),
('Electrical Circuits', 'Sadiku', 1, 190, 520, 'Fundamentals of electric circuits', 'Good', 'default-book.svg', 1),

-- Medical (category_id = 2)
('Gray''s Anatomy', 'Henry Gray', 2, 350, 900, 'Classic anatomy reference book', 'Good', 'default-book.svg', 1),
('Harrison''s Internal Medicine', 'J. Larry Jameson', 2, 400, 1200, 'Comprehensive medicine textbook', 'Like New', 'default-book.svg', 1),
('Essentials of Pharmacology', 'KD Tripathi', 2, 250, 650, 'Standard pharmacology reference', 'Good', 'default-book.svg', 1),
('Textbook of Pathology', 'Harsh Mohan', 2, 280, 700, 'Pathology for medical students', 'Fair', 'default-book.svg', 1),

-- Arts & Science (category_id = 3)
('A Brief History of Time', 'Stephen Hawking', 3, 130, 350, 'Popular science classic', 'Good', 'default-book.svg', 1),
('Sapiens', 'Yuval Noah Harari', 3, 160, 450, 'A brief history of humankind', 'Like New', 'default-book.svg', 1),
('Cosmos', 'Carl Sagan', 3, 140, 400, 'Exploring the universe', 'Good', 'default-book.svg', 1),
('The Selfish Gene', 'Richard Dawkins', 3, 120, 380, 'Evolutionary biology classic', 'Fair', 'default-book.svg', 1),

-- School Books (category_id = 4)
('NCERT Physics Class 12', 'NCERT', 4, 60, 150, 'CBSE board textbook', 'Good', 'default-book.svg', 1),
('NCERT Chemistry Class 11', 'NCERT', 4, 55, 140, 'CBSE board textbook', 'Like New', 'default-book.svg', 1),
('NCERT Mathematics Class 10', 'NCERT', 4, 50, 130, 'CBSE board textbook', 'Good', 'default-book.svg', 1),
('RS Aggarwal Maths', 'R.S. Aggarwal', 4, 90, 220, 'Practice book for school maths', 'Fair', 'default-book.svg', 1),

-- Novels (category_id = 5)
('The Alchemist', 'Paulo Coelho', 5, 100, 280, 'International bestseller novel', 'Like New', 'default-book.svg', 1),
('Five Point Someone', 'Chetan Bhagat', 5, 70, 200, 'Popular Indian campus novel', 'Good', 'default-book.svg', 1),
('Harry Potter and the Sorcerer''s Stone', 'J.K. Rowling', 5, 150, 400, 'Magical fantasy classic', 'Good', 'default-book.svg', 1),
('The Kite Runner', 'Khaled Hosseini', 5, 110, 320, 'Powerful story of friendship', 'Fair', 'default-book.svg', 1),
('To Kill a Mockingbird', 'Harper Lee', 5, 120, 350, 'Pulitzer Prize winning novel', 'Like New', 'default-book.svg', 1),

-- Self Help (category_id = 6)
('The Power of Now', 'Eckhart Tolle', 6, 100, 300, 'Spiritual self-help guide', 'Good', 'default-book.svg', 1),
('Think and Grow Rich', 'Napoleon Hill', 6, 90, 250, 'Classic success principles', 'Fair', 'default-book.svg', 1),
('The 7 Habits of Highly Effective People', 'Stephen Covey', 6, 140, 380, 'Personal development classic', 'Like New', 'default-book.svg', 1),
('Ikigai', 'Hector Garcia', 6, 130, 320, 'Japanese secret to a long happy life', 'Good', 'default-book.svg', 1),

-- Programming (category_id = 7)
('You Don''t Know JS', 'Kyle Simpson', 7, 180, 450, 'Deep dive into JavaScript', 'Like New', 'default-book.svg', 1),
('Cracking the Coding Interview', 'Gayle McDowell', 7, 280, 700, 'Must-have for interview prep', 'Good', 'default-book.svg', 1),
('Introduction to Algorithms (CLRS)', 'Cormen', 7, 350, 950, 'The bible of algorithms', 'Fair', 'default-book.svg', 1),
('Head First Java', 'Kathy Sierra', 7, 220, 580, 'Beginner friendly Java book', 'Good', 'default-book.svg', 1),
('Eloquent JavaScript', 'Marijn Haverbeke', 7, 160, 420, 'Modern introduction to JS', 'Like New', 'default-book.svg', 1),

-- Business (category_id = 8)
('Rich Dad Poor Dad', 'Robert Kiyosaki', 8, 110, 300, 'Personal finance classic', 'Good', 'default-book.svg', 1),
('Zero to One', 'Peter Thiel', 8, 140, 380, 'Notes on startups and innovation', 'Like New', 'default-book.svg', 1),
('The Lean Startup', 'Eric Ries', 8, 150, 400, 'Building successful startups', 'Good', 'default-book.svg', 1),
('Good to Great', 'Jim Collins', 8, 130, 350, 'Why some companies make the leap', 'Fair', 'default-book.svg', 1);
