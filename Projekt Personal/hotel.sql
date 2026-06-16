CREATE TABLE dhomat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100),
    pershkrimi TEXT,
    cmimi DECIMAL(10,2),
    foto VARCHAR(255),
    statusi ENUM('e lire', 'e zene') DEFAULT 'e lire'
);

-- Tabela e rezervimeve
CREATE TABLE rezervimet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri_mbiemri VARCHAR(150),
    email VARCHAR(150),
    telefoni VARCHAR(50),
    dhoma_id INT,
    data_hyrjes DATE,
    data_daljes DATE,
    krijuar_me TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dhoma_id) REFERENCES dhomat(id)
);

-- Shto dhomat
INSERT INTO dhomat (emri, pershkrimi, cmimi, foto) VALUES
('Dhoma 1', 'Komoditet dhe mikpritje në zemër të qytetit.', 45.00, 'Photo/Room.jpg'),
('Dhoma 2', 'Shërbim premium dhe pamje mahnitëse.', 70.00, 'Photo/Room1.jpg'),
('Dhoma 3', 'Qetësi dhe rehati për pushimet tuaja.', 55.00, 'Photo/Room2.jpg'),
('Dhoma 4', 'Elegancë dhe luks për çdo mysafir.', 80.00, 'Photo/Room3.jpg'),
('Dhoma 5', 'Vendndodhje perfekte për udhëtime biznesi.', 60.00, 'Photo/Room4.jpg'),
('Dhoma 6', 'Pamje të bukura dhe ambient relaksues.', 90.00, 'Photo/Room5.jpg');
