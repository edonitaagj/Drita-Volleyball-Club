CREATE TABLE blerjet (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    fan_id        INT          NOT NULL,
    produkt_id    INT          NOT NULL,
    sasia         INT          NOT NULL DEFAULT 1,
    cmimi_total   DECIMAL(8,2) NOT NULL,
    statusi       ENUM('porositur','paguar','derguar','anuluar') DEFAULT 'porositur',
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fan_id)      REFERENCES users(id)     ON DELETE CASCADE,
    FOREIGN KEY (produkt_id)  REFERENCES produktet(id) ON DELETE CASCADE
)