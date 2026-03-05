-- Sample Data for Bookshop Inventory System

-- Categories
INSERT INTO `categories` (`name`, `description`) VALUES
('Fiction', 'Fictional literature and novels'),
('Technology', 'Computer science and technology'),
('Business', 'Business and management books'),
('Science', 'Scientific and educational books'),
('History', 'Historical books and narratives'),
('Self-Help', 'Personal development and self-improvement'),
('Mystery & Thriller', 'Mystery, thriller, and suspense novels'),
('Fantasy', 'Fantasy and magical adventures'),
('Biography', 'Biographies and memoirs'),
('Education', 'Educational textbooks and guides');

-- Publishers
INSERT INTO `publishers` (`name`, `address`, `contact_number`) VALUES
('Penguin Random House', '123 Penguin St, New York', 'contact@penguin.com'),
('OReilly Media', '456 OReilly Ave, California', 'info@oreilly.com'),
('Addison-Wesley', '789 AW Rd, Boston', 'contact@aw.com'),
('Simon & Schuster', '321 Simon Way, New York', 'info@simonschuster.com'),
('Hachette Book Group', '654 Hachette Blvd, New York', 'contact@hachette.com'),
('HarperCollins', '987 Harper Lane, New York', 'info@harpercollins.com'),
('Scholastic', '147 School Pl, Connecticut', 'contact@scholastic.com'),
('Tor Books', '258 Tor Street, New York', 'info@torbooks.com'),
('MIT Press', '369 MIT Way, Cambridge', 'contact@mitpress.com'),
('Oxford University Press', '741 Oxford Lane, Oxford', 'info@oup.com');

-- Books (expanded list)
INSERT INTO `books` (`title`, `author`, `isbn`, `description`, `price`, `quantity`, `category_id`, `publisher_id`) VALUES
-- Fiction
('The Great Gatsby', 'F. Scott Fitzgerald', '978-0743273565', 'Classic novel about love and the American Dream', 15.99, 25, 1, 1),
('1984', 'George Orwell', '978-0451524935', 'Dystopian fiction exploring totalitarianism', 16.99, 20, 1, 1),
('To Kill a Mockingbird', 'Harper Lee', '978-0061120084', 'Classic American novel', 14.99, 18, 1, 6),
('The Catcher in the Rye', 'J.D. Salinger', '978-0316769174', 'Coming-of-age novel', 15.99, 22, 1, 1),
('Pride and Prejudice', 'Jane Austen', '978-0141439518', 'Classic romance novel', 13.99, 30, 1, 1),
('The Hobbit', 'J.R.R. Tolkien', '978-0547928227', 'Classic fantasy adventure', 17.99, 28, 8, 2),
('Harry Potter and the Philosophers Stone', 'J.K. Rowling', '978-0439708180', 'Magic and wizardry adventure', 19.99, 35, 8, 5),

-- Technology
('Clean Code', 'Robert C. Martin', '978-0132350884', 'Guide to writing clean, maintainable code', 45.99, 15, 2, 3),
('JavaScript: The Good Parts', 'Douglas Crockford', '978-0596517748', 'Essential JavaScript programming guide', 32.99, 8, 2, 2),
('The Pragmatic Programmer', 'David Thomas & Andrew Hunt', '978-0135957059', 'Tips for becoming a better programmer', 49.95, 12, 2, 3),
('Design Patterns', 'Gang of Four', '978-0201633610', 'Elements of reusable object-oriented software', 54.99, 10, 2, 3),
('Python Crash Course', 'Eric Matthes', '978-1593279288', 'Learn Python programming from scratch', 35.99, 20, 2, 7),
('Web Development with Node and Express', 'Ethan Brown', '978-1491949306', 'Building web applications with Node.js', 39.99, 14, 2, 2),
('Cracking the Coding Interview', 'Gayle McDowell', '978-0984782857', 'Interview questions and solutions', 44.99, 16, 2, 4),

-- Business
('Good to Great', 'Jim Collins', '978-0066620992', 'From good to great company transformation', 28.99, 22, 3, 1),
('Thinking, Fast and Slow', 'Daniel Kahneman', '978-0374275625', 'Psychology of decision making', 18.99, 25, 3, 2),
('The Lean Startup', 'Eric Ries', '978-0307887894', 'How to build successful startups', 25.99, 19, 3, 5),
('Zero to One', 'Peter Thiel', '978-0804139298', 'Notes on startups and the future', 29.99, 17, 3, 6),
('Atomic Habits', 'James Clear', '978-0735211292', 'Build good habits and break bad ones', 32.99, 31, 3, 1),
('The 7 Habits of Highly Effective People', 'Stephen Covey', '978-0684802946', 'Powerful lessons in personal change', 26.99, 24, 3, 5),

-- Science
('A Brief History of Time', 'Stephen Hawking', '978-0553380163', 'Understanding the universe and black holes', 26.99, 18, 4, 1),
('Cosmos', 'Carl Sagan', '978-0394502885', 'A journey through space and time', 35.00, 12, 4, 5),
('The Selfish Gene', 'Richard Dawkins', '978-0198788607', 'Revolutionary look at evolution', 18.99, 14, 4, 2),
('Sapiens', 'Yuval Noah Harari', '978-0062316097', 'From animals to gods human history', 28.99, 20, 4, 6),
('The Elegant Universe', 'Brian Greene', '978-0393342437', 'String theory and the fabric of reality', 31.99, 11, 4, 3),

-- History
('The Decline and Fall of the Roman Empire', 'Edward Gibbon', '978-0192830789', 'Comprehensive history of Rome', 45.99, 8, 5, 10),
('A People\'s History of the United States', 'Howard Zinn', '978-0062397348', 'Alternative perspective on American history', 24.99, 16, 5, 6),
('The History of the Ancient World', 'Susan Wise Bauer', '978-0393059761', 'Comprehensive ancient history', 29.99, 13, 5, 2),

-- Self-Help
('Man\'s Search for Meaning', 'Viktor Frankl', '978-0807014295', 'Finding purpose and meaning in life', 16.99, 28, 6, 1),
('How to Win Friends and Influence People', 'Dale Carnegie', '978-0671027032', 'Classic guide to human relations', 18.99, 32, 6, 5),
('The Power of Now', 'Eckhart Tolle', '978-1577314806', 'A guide to spiritual enlightenment', 18.99, 26, 6, 3),

-- Mystery & Thriller
('The Girl with the Dragon Tattoo', 'Stieg Larsson', '978-0307454546', 'Swedish crime thriller', 19.99, 21, 7, 5),
('The Da Vinci Code', 'Dan Brown', '978-0307488725', 'Mystery involving art and history', 18.99, 24, 7, 6),
('Gone Girl', 'Gillian Flynn', '978-0553385335', 'Psychological thriller', 17.99, 19, 7, 1),

-- Fantasy
('The Lord of the Rings', 'J.R.R. Tolkien', '978-0544003415', 'Epic fantasy trilogy', 49.99, 15, 8, 2),
('A Game of Thrones', 'George R.R. Martin', '978-0553818529', 'Medieval fantasy epic', 27.99, 17, 8, 4),
('The Name of the Wind', 'Patrick Rothfuss', '978-0756404079', 'Magical coming-of-age story', 19.99, 13, 8, 2),

-- Biography
('Steve Jobs', 'Walter Isaacson', '978-1451648539', 'The exclusive biography', 24.99, 20, 9, 1),
('Elon Musk', 'Walter Isaacson', '978-0593230411', 'Tesla SpaceX and the quest for a fantastic future', 30.00, 22, 9, 5),
('Becoming', 'Michelle Obama', '978-1524763138', 'A memoir by the former First Lady', 19.99, 25, 9, 6);

-- Users (with different roles)
INSERT INTO `users` (`full_name`, `email`, `username`, `password`, `role`) VALUES
('Admin User', 'admin@bookshop.com', 'admin', '$2y$10$J.qKqVkRxLi7dBsmFqp/OeNqUw4QJ5h0c8CBHQ1nMxB5eI7K.ey7K', 'admin'),
('Sarah Johnson', 'sarah@bookshop.com', 'sarah', '$2y$10$1n7Ng0xnWiDQQRu6ZhREIuzE5jlw7Lg5xQ2WzVW.6VR5WCdAU.k0S', 'librarian'),
('Mike Davis', 'mike@bookshop.com', 'mike', '$2y$10$u8dMJc5cGR5p2n7F9c3TqObC4w2K9xLlSBmWzV7r8R5HXxY6W4Goa', 'staff'),
('John Smith', 'john@email.com', 'john', '$2y$10$4RvZu7BzJ2Np.3.x7kK0suZQT/KqGw/0xN/7HxQ9pYvEjL2W8T4WO', 'user'),
('Jane Doe', 'jane@email.com', 'jane', '$2y$10$5SxWu8CzK3Oq.4.y8lL1tvAURsXh/1yO8O/8IxR0qZwFxM3X9U5Xp', 'user');

-- Suppliers
INSERT INTO `suppliers` (`name`, `contact_person`, `address`, `phone`, `email`) VALUES
('Global Books Distribution', 'Robert Chen', '100 Distribution Way, NY', '555-0101', 'contact@globalbooks.com'),
('Premium Publishing Partners', 'Lisa Martinez', '200 Premier Blvd, CA', '555-0102', 'info@premiumpp.com'),
('International Book Supply', 'Ahmed Hassan', '300 Trade St, TX', '555-0103', 'orders@intbooksupply.com'),
('Local Authors Guild', 'Emily Barnes', '400 Guild Lane, FL', '555-0104', 'contact@authorguild.com'),
('Direct Print Solutions', 'James Wilson', '500 Print Way, OH', '555-0105', 'info@directprint.com');

-- Customers (Members)
INSERT INTO `customers` (`full_name`, `email`, `phone`, `address`, `status`) VALUES
('Alice Johnson', 'alice.j@email.com', '555-1001', '123 Oak Street, Springfield', 'active'),
('Bob Wilson', 'bob.w@email.com', '555-1002', '456 Maple Avenue, Springfield', 'active'),
('Carol Davis', 'carol.d@email.com', '555-1003', '789 Pine Road, Springfield', 'active'),
('David Martinez', 'david.m@email.com', '555-1004', '321 Elm Street, Springfield', 'active'),
('Emma Thompson', 'emma.t@email.com', '555-1005', '654 Birch Lane, Springfield', 'active'),
('Frank Anderson', 'frank.a@email.com', '555-1006', '987 Cedar Drive, Springfield', 'inactive'),
('Grace Lee', 'grace.l@email.com', '555-1007', '147 Spruce Way, Springfield', 'active'),
('Henry Brown', 'henry.b@email.com', '555-1008', '258 Oak Place, Springfield', 'active');
