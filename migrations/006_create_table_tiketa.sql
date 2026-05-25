
CREATE TABLE `tiketa` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `kodi` VARCHAR(30) NOT NULL UNIQUE,
  `fan_id` INT NOT NULL,
  `ndeshja_id` INT DEFAULT NULL,
  `paketa` VARCHAR(255) NOT NULL,
  `sasia` TINYINT NOT NULL DEFAULT 1,
  `cmimi_total` DECIMAL(8,2) NOT NULL,
  `metoda_pageses` VARCHAR(50) NOT NULL,
  `statusi` ENUM('rezervuar','paguar','përdorur','anuluar') 
    DEFAULT 'rezervuar',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fan_id)     REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (ndeshja_id) REFERENCES ndeshjet(id) ON DELETE SET NULL
)
