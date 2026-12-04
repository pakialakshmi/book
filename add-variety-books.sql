-- ============================================
-- ADD: More Variety Books (24 new unique books)
-- 3 books per category across all 8 categories
-- Run in XAMPP Shell or phpMyAdmin SQL tab
-- ============================================

USE bookstore;

INSERT INTO books (title, author, category_id, price, original_price, description, condition_type, image, seller_id) VALUES

-- Engineering (category_id = 1)
('Theory of Machines', 'S.S. Rattan', 1, 200, 550, 'Kinematics and dynamics of machinery', 'Good', 'default-book.svg', 1),
('Fluid Mechanics and Hydraulics', 'Modi & Seth', 1, 210, 580, 'Core fluid mechanics textbook', 'Fair', 'default-book.svg', 1),
('Surveying Vol 1', 'B.C. Punmia', 1, 170, 480, 'Civil engineering surveying basics', 'Good', 'default-book.svg', 1),

-- Medical (category_id = 2)
('Davidson''s Principles and Practice of Medicine', 'Stuart Ralston', 2, 380, 1100, 'Comprehensive internal medicine guide', 'Good', 'default-book.svg', 1),
('Robbins Basic Pathology', 'Vinay Kumar', 2, 320, 850, 'Standard pathology reference', 'Like New', 'default-book.svg', 1),
('Guyton and Hall Physiology', 'John Hall', 2, 350, 950, 'Medical physiology textbook', 'Fair', 'default-book.svg', 1),

-- Arts & Science (category_id = 3)
('Silent Spring', 'Rachel Carson', 3, 110, 300, 'Environmental science classic', 'Good', 'default-book.svg', 1),
('The Origin of Species', 'Charles Darwin', 3, 100, 280, 'Foundational evolutionary biology text', 'Fair', 'default-book.svg', 1),
('Astrophysics for People in a Hurry', 'Neil deGrasse Tyson', 3, 130, 350, 'Accessible astrophysics primer', 'Like New', 'default-book.svg', 1),

-- School Books (category_id = 4)
('NCERT Biology Class 12', 'NCERT', 4, 65, 160, 'CBSE board textbook', 'Good', 'default-book.svg', 1),
('Lakhmir Singh Science Class 9', 'Lakhmir Singh', 4, 75, 190, 'Popular science guide for class 9', 'Fair', 'default-book.svg', 1),
('Together with Social Science Class 10', 'Rachna Sagar', 4, 80, 200, 'Comprehensive guide for social science', 'Good', 'default-book.svg', 1),

-- Novels (category_id = 5)
('The Fault in Our Stars', 'John Green', 5, 100, 280, 'Young adult contemporary classic', 'Like New', 'default-book.svg', 1),
('Norwegian Wood', 'Haruki Murakami', 5, 120, 320, 'Japanese literary fiction', 'Good', 'default-book.svg', 1),
('The God of Small Things', 'Arundhati Roy', 5, 110, 300, 'Booker Prize winning Indian novel', 'Fair', 'default-book.svg', 1),

-- Self Help (category_id = 6)
('Daring Greatly', 'Brene Brown', 6, 120, 320, 'Vulnerability and courage in life', 'Good', 'default-book.svg', 1),
('The Miracle Morning', 'Hal Elrod', 6, 100, 270, 'Morning routine for personal growth', 'Like New', 'default-book.svg', 1),
('Grit', 'Angela Duckworth', 6, 110, 300, 'The power of passion and perseverance', 'Fair', 'default-book.svg', 1),

-- Programming (category_id = 7)
('Python Crash Course', 'Eric Matthes', 7, 200, 520, 'Hands-on, project-based Python guide', 'Good', 'default-book.svg', 1),
('The C Programming Language', 'Kernighan & Ritchie', 7, 180, 450, 'Classic C programming reference', 'Like New', 'default-book.svg', 1),
('Database System Concepts', 'Silberschatz', 7, 260, 680, 'Comprehensive database systems textbook', 'Fair', 'default-book.svg', 1),

-- Business (category_id = 8)
('Built to Last', 'Jim Collins', 8, 140, 380, 'Habits of visionary companies', 'Good', 'default-book.svg', 1),
('The E-Myth Revisited', 'Michael Gerber', 8, 120, 320, 'Why most small businesses fail', 'Like New', 'default-book.svg', 1),
('Start with Why', 'Simon Sinek', 8, 130, 350, 'How great leaders inspire action', 'Fair', 'default-book.svg', 1);
