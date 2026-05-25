CREATE TABLE lojtaret (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    emri          VARCHAR(100) NOT NULL,
    mosha         TINYINT      NOT NULL,
    kombesia      VARCHAR(50)  NOT NULL,
    pozita        ENUM('Opposite','Outside Hitter','Middle Blocker','Setter','Libero') NOT NULL,
    numri_fanelles TINYINT     NOT NULL UNIQUE,
    foto          VARCHAR(100) DEFAULT NULL,           -- p.sh. 'Dilon'
    slug          VARCHAR(100) DEFAULT NULL,           -- p.sh. 'Dilon'
    aktiv         TINYINT(1)   DEFAULT 1,
     created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
)