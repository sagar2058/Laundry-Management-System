CREATE DATABASE laundry_db;

DROP TABLE IF EXISTS admin_form;

CREATE TABLE admin_form (
    id VARCHAR(50),
    password VARCHAR(100)
);

INSERT INTO admin_form (id, password) VALUES
('admin', 'test');

DROP TABLE IF EXISTS book_form;

CREATE TABLE book_form (
    date DATE,
    topwear INT,
    bottomwear INT,
    woolen INT,
    others INT,
    servicetype VARCHAR(50),
    name VARCHAR(100),
    email VARCHAR(150),
    phone VARCHAR(20),
    address VARCHAR(200),
    description VARCHAR(500),
    status VARCHAR(50),
    admin_notes VARCHAR(200)
);

INSERT INTO book_form (date, topwear, bottomwear, woolen, others, servicetype, name, email, phone, address, description, status, admin_notes) VALUES
('2025-02-02', 0, 5, 0, 0, 'cleaning', 'Dibash Giri', 'dibashgiri@gmail.com', '9867646789', 'Unit-1, Ramkot', 'as soon as possible', 'Ready for Pickup', 'ddd');

DROP TABLE IF EXISTS signup_form;

CREATE TABLE signup_form (
    name VARCHAR(100),
    email VARCHAR(150),
    password VARCHAR(255),
    phone VARCHAR(20),
    address VARCHAR(200),
    securityquestion VARCHAR(100),
    securityanswer VARCHAR(100)
);

INSERT INTO signup_form (name, email, password, phone, address, securityquestion, securityanswer) VALUES
('Bishal Paudel', 'bishal@gmail.com', '$2y$10$hYEO2rB7ng3xjLR9lwpnIeNyn6p8OyRL6ZndTEMD4y8jnqiAfBmZu', '9861489382', 'Annapurna Tole', 'color', 'red'),
('Dibash Giri', 'dibashgiri@gmail.com', 'Dibash@123', '9861489382', 'Nagarjun-06, Kathmandu', 'petspecies', 'cat');

CREATE TABLE `book_form` (
  `date` DATE,
  `topwear` INT,
  `bottomwear` INT,
  `woolen` INT,
  `others` VARCHAR(50),
  `servicetype` VARCHAR(50),
  `name` VARCHAR(100),
  `email` VARCHAR(100),
  `phone` VARCHAR(20),
  `address` VARCHAR(255),
  `description` TEXT,
  `status` VARCHAR(50),
  `admin_notes` TEXT
);

INSERT INTO `book_form`
('2025-02-24', 10, 1, 2, 'no', 'dryClean', 'Utsab', 'utsabnepal@gmail.com', '9813885104', 'Pokhara', 'rarmari hai', 'Ready for Pickup', NULL);