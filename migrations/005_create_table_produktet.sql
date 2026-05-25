CREATE TABLE produktet (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    emri          VARCHAR(200) NOT NULL,
    cmimi         DECIMAL(8,2) NOT NULL,
    foto          VARCHAR(100) NOT NULL,
    kategoria     ENUM('fanella','pantallona','aksesore','xhakete','cante') DEFAULT 'aksesore',
    stoku         INT          DEFAULT 100,
    aktiv         TINYINT(1)   DEFAULT 1,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);