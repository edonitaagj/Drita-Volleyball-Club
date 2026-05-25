CREATE TABLE stafi (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    emri          VARCHAR(100) NOT NULL,
    mosha         TINYINT      NOT NULL,
    kombesia      VARCHAR(50)  NOT NULL,
    roli          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    foto          VARCHAR(100) DEFAULT NULL,
    slug          VARCHAR(100) DEFAULT NULL,
     created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
)