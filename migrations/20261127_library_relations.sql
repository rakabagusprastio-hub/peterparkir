ALTER TABLE buku
    CHANGE COLUMN judul title VARCHAR(100)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
    ADD COLUMN author VARCHAR(100) DEFAULT NULL AFTER title;

ALTER TABLE data_petugas
    ADD COLUMN user_id BIGINT NULL AFTER id_petugas,
    ADD KEY idx_data_petugas_user_id (user_id),
    ADD CONSTRAINT fk_data_petugas_user
        FOREIGN KEY (user_id) REFERENCES user (id)
        ON UPDATE CASCADE ON DELETE SET NULL;

CREATE TABLE loans (
    id BIGINT NOT NULL AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    book_id INT NOT NULL,
    borrowed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    returned_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_loans_user_id (user_id),
    KEY idx_loans_book_id (book_id),
    CONSTRAINT fk_loans_user
        FOREIGN KEY (user_id) REFERENCES user (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_book
        FOREIGN KEY (book_id) REFERENCES buku (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
