CREATE TABLE tiketa (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    kodi          VARCHAR(30)  NOT NULL UNIQUE,        -- p.sh. KVD-20250120-A1B2
    fan_id        INT          NOT NULL,
    ndeshja_id    INT          DEFAULT NULL,
    paketa        ENUM('single','sezonal','familjar') NOT NULL DEFAULT 'single',
    sasia         TINYINT      NOT NULL DEFAULT 1,
    cmimi_total   DECIMAL(8,2) NOT NULL,
    metoda_pageses ENUM('card','paypal','cash','bank') DEFAULT 'cash',
    statusi       ENUM('rezervuar','paguar','përdorur','anuluar') DEFAULT 'rezervuar',
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fan_id)     REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (ndeshja_id) REFERENCES ndeshjet(id) ON DELETE SET NULL
) 