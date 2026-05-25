CREATE DATABASE kvdrita ;
USE kvdrita;

-- ============================================================
-- 1. TABELA: users  
-- ============================================================
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(30)  NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,               -- password_hash()
    emri          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    telefon       VARCHAR(20)  DEFAULT NULL,
    role          ENUM('admin','fan') NOT NULL DEFAULT 'fan',
    nivel         VARCHAR(50)  DEFAULT 'Fan i Ri',     -- Fan i Ri, Fan Aktiv, Super Fan, Fan VIP, Fan Legjendar
    xp            INT          DEFAULT 0,
    yjet          TINYINT      DEFAULT 0,
     created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
)