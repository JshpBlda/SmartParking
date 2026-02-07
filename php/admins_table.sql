--
-- Table structure for table `admins`
--


CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_user_id` varchar(30) NOT NULL UNIQUE,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `admin_user_id` (`admin_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Sample admin user (password: admin123)
--
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$wH8Qw8Qw8Qw8Qw8Qw8Qw8OQw8Qw8Qw8Qw8Qw8Qw8Qw8Qw8Qw8Qw8');
-- Replace the above hash with the output of password_hash('admin123', PASSWORD_DEFAULT) in PHP
