
CREATE TABLE IF NOT EXISTS componentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    tipo VARCHAR(50),
    precio DECIMAL(10, 2)
);

INSERT INTO componentes (nombre, tipo, precio) VALUES 
('RTX 4060', 'GPU', 320.00),
('Ryzen 7 5800X', 'CPU', 210.50),
('Corsair Vengeance 16GB', 'RAM', 65.00);
