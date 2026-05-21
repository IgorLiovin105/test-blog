CREATE DATABASE IF NOT EXISTS blog_db;

USE blog_db;

CREATE TABLE
	categories (
		id INT AUTO_INCREMENT PRIMARY KEY,
		name VARCHAR(100) NOT NULL,
		description TEXT,
		created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
	);

CREATE TABLE
	posts (
		id INT AUTO_INCREMENT PRIMARY KEY,
		title VARCHAR(200) NOT NULL,
		description TEXT,
		content TEXT NOT NULL,
		image VARCHAR(255),
		views INT DEFAULT 0,
		created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
		updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
	);

CREATE TABLE
	post_categories (
		post_id INT,
		category_id INT,
		PRIMARY KEY (post_id, category_id),
		FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
		FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
	);

INSERT INTO
	categories (name, description)
VALUES
	('Technology', 'Latest tech news and articles'),
	('Health', 'Health and wellness tips'),
	('Travel', 'Amazing travel destinations');

INSERT INTO
	posts (title, description, content, image, views)
VALUES
	(
		'PHP 8.1 Features',
		'Explore new PHP 8.1 features',
		'Full content about PHP 8.1...',
		'php81.jpg',
		150
	),
	(
		'Healthy Eating',
		'Guide to healthy eating',
		'Content about healthy eating...',
		'health.jpg',
		89
	),
	(
		'Paris Travel Guide',
		'Best places in Paris',
		'Travel guide content...',
		'paris.jpg',
		234
	);

INSERT INTO
	post_categories (post_id, category_id)
VALUES
	(1, 1),
	(2, 2),
	(3, 3);