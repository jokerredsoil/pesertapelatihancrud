CREATE TABLE peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    website VARCHAR(100) NOT NULL,
    comment TEXT,
    gender VARCHAR(20) NOT NULL,
    hobi VARCHAR(255)
);

