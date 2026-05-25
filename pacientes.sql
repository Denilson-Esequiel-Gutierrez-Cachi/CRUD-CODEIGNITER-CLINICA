CREATE TABLE
    pacientes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_completo VARCHAR(255) NOT NULL,
        diagnostico TEXT NOT NULL,
        fecha_ingreso DATE NOT NULL
    );

INSERT INTO
    pacientes (nombre_completo, diagnostico, fecha_ingreso)
VALUES
    ('Juan Perez', 'Gripe fuerte', '2026-05-24'),
    ('Maria Lopez', 'Fractura de brazo', '2026-05-20');