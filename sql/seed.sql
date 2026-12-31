-- Fictional demo data. Dates are relative, so the demo always looks recent.
-- The demo password of every user is in the README. Never use this file in production.

USE job_finder_demo;

INSERT INTO sectors (id, name) VALUES
(1, 'Technology'), (2, 'Tourism'), (3, 'Finance'), (4, 'Health'), (5, 'Education'), (6, 'Retail');

INSERT INTO professions (id, name) VALUES
(1, 'Full Stack Developer'), (2, 'Back End Developer'), (3, 'Front End Developer'), (4, 'Cloud Engineer');

INSERT INTO technologies (id, name) VALUES
(1, 'PHP'), (2, 'Java'), (3, 'JavaScript'), (4, 'Python'), (5, 'Azure'),
(6, 'Laravel'), (7, 'Spring Boot'), (8, 'Vue 3'), (9, 'Flask'), (10, 'MySQL');

INSERT INTO job_types (id, name) VALUES (1, 'On-site'), (2, 'Hybrid'), (3, 'Remote');

INSERT INTO languages (id, name) VALUES
(1, 'English'), (2, 'Spanish'), (3, 'German'), (4, 'Dutch'), (5, 'French'), (6, 'Czech');

INSERT INTO users (id, name, surname, email, password, role, profession_id, is_working, is_looking, description) VALUES
(1, 'Adam', 'Rivers', 'empleado@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'employee', 1, 1, 1, 'Full stack developer with a soft spot for clean back ends. I enjoy small teams, code reviews and products that people use every day.'),
(2, 'Marco', 'Novak', 'empresa@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(3, 'Lena', 'Fischer', 'lena@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(4, 'Pablo', 'Santos', 'pablo@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(5, 'Sophie', 'Laurent', 'sophie@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(6, 'Daan', 'Visser', 'daan@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(7, 'Emma', 'Clark', 'emma@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(8, 'Tom', 'Baker', 'tom@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'employee', 3, 0, 1, 'Junior front end developer looking for a first long-term project.'),
(9, 'Oscar', 'Reed', 'admin@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'admin', NULL, 1, 0, NULL),
(10, 'Inês', 'Duarte', 'ines@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(11, 'Carmen', 'Vidal', 'carmen@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL),
(12, 'Jonas', 'Meyer', 'jonas@example.com', '$2y$10$zWHmeDsHgOT8trWw21UPT.5u2GlqVhEPBCArP92wc4Rf4xvZS.LEa', 'company', NULL, 1, 0, NULL);

UPDATE users SET photo = 'images/profile.png' WHERE id IN (1, 2);

INSERT INTO experiences (user_id, profession_id, company_name, date_start, date_end, description) VALUES
(1, 3, 'Pixel Bakery', '2020-02-01', '2021-08-31', 'Landing pages and design system components for small retail brands.'),
(1, 2, 'Cargo Lane', '2021-09-15', '2023-12-31', 'PHP services for shipment tracking and the internal reporting tool.'),
(1, 1, 'Brightdesk', '2024-01-15', NULL, 'Features from database to interface in a customer support product.'),
(8, 3, 'Studio North', '2024-03-01', '2024-09-30', 'Internship focused on accessibility fixes and Vue components.');

INSERT INTO companies (id, user_id, sector_id, name, founded, location, employees, description) VALUES
(1, 2, 2, 'Wanderly', '2014-05-12', 'Prague', 35, 'Wanderly helps small hotels sell their rooms directly, without giving away a third of every booking. The product team is small, ships every week and talks to customers often.'),
(2, 3, 3, 'Klarfin', '2011-09-01', 'Berlin', 120, 'Klarfin builds accounting tools for freelancers in Germany and Austria. Reliability matters here: thousands of people file their taxes with the software.'),
(3, 4, 5, 'Aula Viva', '2017-01-20', 'Valencia', 48, 'Aula Viva is an online classroom used by language schools across Spain and Latin America.'),
(4, 5, 4, 'Medisoin', '2009-03-03', 'Lyon', 210, 'Medisoin connects clinics, labs and patients. Its appointment platform is used by more than 400 medical centres.'),
(5, 6, 1, 'Polder Cloud', '2015-11-09', 'Rotterdam', 75, 'Polder Cloud designs and runs cloud infrastructure for logistics companies around the port.'),
(6, 7, 6, 'Corner & Co', '2019-06-25', 'London', 22, 'Corner & Co gives neighbourhood shops an online store that they can manage from a phone.'),
(7, 10, 2, 'Tiny Harbour', '2016-04-18', 'Lisbon', 18, 'Tiny Harbour helps families plan boat trips along the Portuguese coast, with prices they can compare in one place.'),
(8, 11, 4, 'Verdemar Salud', '2012-10-02', 'Cádiz', 64, 'Verdemar Salud runs a video consultation service for villages that are far from the nearest clinic.'),
(9, 12, 6, 'Zebra & Pine', '2020-02-14', 'Amsterdam', 31, 'Zebra & Pine sells second-hand furniture online and repairs it in its own workshop.');

INSERT INTO jobs (id, company_id, profession_id, type_id, salary, experience, description, is_active, created_at) VALUES
(1, 1, 1, 3, 42000, 3, 'You will work on the booking engine and the hotel dashboard, from the database schema to the last pixel. You will share decisions with one designer and three developers.', 1, NOW() - INTERVAL 1 DAY),
(2, 1, 2, 2, 38000, 2, 'Help us connect with more booking channels. Most of the work is designing integrations that fail gracefully and are easy to debug.', 1, NOW() - INTERVAL 3 DAY),
(3, 1, 3, 3, 34000, 0, 'A first job for someone who enjoys building interfaces. You will get a mentor, weekly reviews and small features from day one.', 1, NOW() - INTERVAL 6 DAY),
(4, 1, 4, 3, 52000, 5, 'Own the infrastructure behind the booking engine: deployments, monitoring and a predictable monthly bill.', 1, NOW() - INTERVAL 12 DAY),
(5, 1, 2, 1, 36000, 1, 'Maintain the invoicing service that hotels use at the end of each month and help us retire its oldest parts.', 0, NOW() - INTERVAL 60 DAY),
(6, 2, 2, 2, 58000, 5, 'Design the services that calculate tax returns. Careful testing and clear documentation are a big part of the role.', 1, NOW() - INTERVAL 2 DAY),
(7, 2, 1, 2, 54000, 4, 'Build new features for freelancers, such as recurring invoices and bank connections, together with the support team.', 1, NOW() - INTERVAL 5 DAY),
(8, 2, 3, 3, 47000, 3, 'Turn complicated tax forms into screens that people understand the first time they see them.', 1, NOW() - INTERVAL 9 DAY),
(9, 2, 4, 2, 65000, 7, 'Lead the move of our core platform to Azure and set the standards that the other teams will follow.', 1, NOW() - INTERVAL 15 DAY),
(10, 3, 1, 3, 32000, 2, 'Work on the virtual classroom: lessons, homework and progress reports for thousands of students.', 1, NOW() - INTERVAL 4 DAY),
(11, 3, 3, 2, 28000, 1, 'Improve the student area, with special attention to mobile devices and slow connections.', 1, NOW() - INTERVAL 7 DAY),
(12, 3, 2, 3, 33000, 3, 'Develop the API that serves the web and the mobile app, and keep its response times low.', 1, NOW() - INTERVAL 11 DAY),
(13, 3, 1, 1, 26000, 0, 'Trainee position with a permanent contract after six months. We value curiosity more than experience.', 0, NOW() - INTERVAL 75 DAY),
(14, 4, 2, 2, 46000, 4, 'Work on the appointment platform. You will deal with calendars, time zones and strict privacy rules.', 1, NOW() - INTERVAL 2 DAY),
(15, 4, 3, 2, 41000, 2, 'Create accessible interfaces for patients of all ages, tested regularly with real users.', 1, NOW() - INTERVAL 8 DAY),
(16, 4, 4, 1, 56000, 6, 'Keep the platform available for hospitals at any hour, and prepare it for growth in two new countries.', 1, NOW() - INTERVAL 14 DAY),
(17, 4, 1, 3, 44000, 3, 'Join the team that exchanges results with medical labs, a mix of old systems and modern APIs.', 1, NOW() - INTERVAL 20 DAY),
(18, 5, 4, 2, 60000, 5, 'Design cloud environments for logistics clients and automate everything that is repeated twice.', 1, NOW() - INTERVAL 1 DAY),
(19, 5, 4, 3, 43000, 1, 'Learn cloud engineering with a senior team. You will start with monitoring and backups.', 1, NOW() - INTERVAL 10 DAY),
(20, 5, 2, 2, 51000, 3, 'Write the internal tools that our engineers use to create and audit client environments.', 1, NOW() - INTERVAL 16 DAY),
(21, 5, 1, 1, 48000, 4, 'Build the client portal, where companies follow their usage, costs and incidents.', 1, NOW() - INTERVAL 22 DAY),
(22, 6, 1, 3, 45000, 2, 'Take care of the shop editor, the feature that our customers use the most.', 1, NOW() - INTERVAL 3 DAY),
(23, 6, 3, 3, 39000, 1, 'Design and build shop themes that load fast and look good with any product photo.', 1, NOW() - INTERVAL 13 DAY),
(24, 6, 2, 2, 50000, 5, 'Own payments and orders, the part of the product where mistakes cost real money.', 1, NOW() - INTERVAL 18 DAY),
(25, 6, 3, 1, 31000, 0, 'Junior role in our London office, next to the support team, fixing what customers report.', 1, NOW() - INTERVAL 25 DAY);

INSERT INTO job_technology (job_id, technology_id) VALUES
(1, 1), (1, 6), (1, 8), (1, 10), (2, 1), (2, 10), (3, 3), (3, 8), (4, 5), (5, 1),
(6, 2), (6, 7), (6, 10), (7, 2), (7, 7), (7, 3), (8, 3), (8, 8), (9, 5), (9, 4),
(10, 1), (10, 6), (10, 3), (11, 3), (12, 4), (12, 9), (13, 1), (13, 3),
(14, 2), (14, 7), (15, 3), (15, 8), (16, 5), (16, 4), (17, 4), (17, 9), (17, 3),
(18, 5), (18, 4), (19, 5), (20, 4), (20, 9), (20, 10), (21, 1), (21, 6), (21, 8),
(22, 1), (22, 6), (22, 3), (23, 3), (24, 1), (24, 6), (24, 10), (25, 3);

INSERT INTO job_language (job_id, language_id, level) VALUES
(1, 1, 'B2'), (2, 1, 'B2'), (2, 6, 'B1'), (3, 1, 'B1'), (4, 1, 'C1'), (5, 6, 'C1'), (5, 1, 'B1'),
(6, 3, 'B2'), (6, 1, 'B2'), (7, 3, 'C1'), (7, 1, 'B1'), (8, 1, 'B2'), (9, 3, 'B2'), (9, 1, 'C1'),
(10, 2, 'C1'), (11, 2, 'B2'), (11, 1, 'A2'), (12, 2, 'B2'), (12, 1, 'B1'), (13, 2, 'C1'),
(14, 5, 'B2'), (14, 1, 'B1'), (15, 5, 'C1'), (16, 5, 'B2'), (16, 1, 'B2'), (17, 1, 'B2'), (17, 5, 'A2'),
(18, 4, 'B2'), (18, 1, 'B2'), (19, 1, 'B2'), (20, 1, 'B2'), (20, 4, 'A2'), (21, 4, 'B2'), (21, 1, 'B1'),
(22, 1, 'C1'), (23, 1, 'B2'), (24, 1, 'C1'), (25, 1, 'C1');

INSERT INTO applications (job_id, user_id, state, created_at) VALUES
(7, 1, 'advancing', NOW() - INTERVAL 4 DAY),
(10, 1, 'hired', NOW() - INTERVAL 3 DAY),
(2, 1, 'processing', NOW() - INTERVAL 2 DAY),
(22, 1, 'processing', NOW() - INTERVAL 1 DAY),
(17, 1, 'rejected', NOW() - INTERVAL 15 DAY),
(3, 8, 'processing', NOW() - INTERVAL 5 DAY),
(23, 8, 'rejected', NOW() - INTERVAL 10 DAY),
(2, 8, 'advancing', NOW() - INTERVAL 1 DAY);
