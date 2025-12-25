-- Exécuter : mysql -u root -p < mysql-setup.sql

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'portfolio_user'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY 'PortfolioPass123';
CREATE USER IF NOT EXISTS 'portfolio_user'@'localhost' IDENTIFIED WITH mysql_native_password BY 'PortfolioPass123';

GRANT ALL PRIVILEGES ON portfolio_db.* TO 'portfolio_user'@'127.0.0.1';
GRANT ALL PRIVILEGES ON portfolio_db.* TO 'portfolio_user'@'localhost';

FLUSH PRIVILEGES;
