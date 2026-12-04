-- ============================================
-- ADD: Reviews & Ratings Table
-- Run in phpMyAdmin SQL tab
-- ============================================

USE bookstore;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY one_review_per_user_per_book (book_id, user_id)
);

-- Sample reviews for testing (book ids may vary based on your data, adjust if needed)
INSERT INTO reviews (book_id, user_id, rating, comment) VALUES
(41, 1, 5, 'Excellent condition, exactly as described. Great seller!'),
(42, 1, 4, 'Good book, minor highlighting but very readable.'),
(43, 1, 5, 'Perfect for my engineering course. Highly recommend!');
