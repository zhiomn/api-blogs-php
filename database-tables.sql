-- TropicalVersos Platform Database Setup
-- Phase 1: Minimal viable blog platform

-- Blogs table - each subdomain gets one blog
CREATE TABLE blogs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subdomain VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(100) DEFAULT 'My Blog',
    description TEXT,
    theme VARCHAR(30) DEFAULT 'default',
    color_palette VARCHAR(30) DEFAULT 'dark-blue',
    font_set VARCHAR(30) DEFAULT 'modern',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pages table - home, about, contact, and posts
CREATE TABLE pages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    blog_id INT,
    slug VARCHAR(100),
    title VARCHAR(200),
    content TEXT,
    page_type ENUM('home', 'about', 'contact', 'post'),
    show_on_home BOOLEAN DEFAULT TRUE,
    excerpt TEXT, -- For post excerpts on homepage
    seo_title VARCHAR(200),
    seo_description TEXT,
    seo_keywords TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (blog_id) REFERENCES blogs(id)
);

-- Sample data for testing
INSERT INTO blogs (subdomain, title, description) 
VALUES ('julio', 'Julio''s Travel Adventures', 'Exploring the world one country at a time');

INSERT INTO pages (blog_id, slug, title, content, page_type, show_on_home, excerpt) VALUES
(1, 'home', 'Welcome to My Travel Blog', '<p>Welcome to my travel blog! I share my adventures and experiences from around the world.</p><p>Join me as I explore different cultures, foods, and landscapes.</p>', 'home', FALSE, ''),

(1, 'about', 'About Me', '<p>Hello! I''m Julio, a passionate traveler and photographer.</p><p>I started this blog to document my journeys and share tips with fellow travelers.</p>', 'about', FALSE, ''),

(1, 'contact', 'Get in Touch', '<p>Feel free to reach out if you have questions or just want to connect!</p>', 'contact', FALSE, ''),

(1, 'first-post', 'My First Adventure in Japan', '<p>Japan was absolutely incredible! The culture, the food, the people - everything exceeded my expectations.</p><p>From the bustling streets of Tokyo to the peaceful temples of Kyoto, every moment was magical.</p>', 'post', TRUE, 'My incredible journey through Japan - from Tokyo to Kyoto and beyond.'),

(1, 'beach-paradise', 'Finding Paradise in Thailand', '<p>The beaches in Thailand are like something from a dream. Crystal clear water and white sand beaches.</p>', 'post', TRUE, 'Discovering the most beautiful beaches in Thailand and hidden gems.');

