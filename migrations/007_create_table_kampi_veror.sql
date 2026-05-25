CREATE TABLE kampi_veror (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    emri            VARCHAR(100) NOT NULL,
    mosha           TINYINT      NOT NULL,
    dob             DATE         DEFAULT NULL,
    gjinia          ENUM('meshkull','femer') DEFAULT 'meshkull',
    parent_name     VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    telefon         VARCHAR(20)  NOT NULL,
    emergency       VARCHAR(100) NOT NULL,
    skill_level     ENUM('fillestar','mesatar','avancuar') NOT NULL,
    medical         TEXT         DEFAULT NULL,
    statusi         ENUM('ne_pritje','aprovuar','refuzuar') DEFAULT 'ne_pritje',
    'created_at'    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP 
)
