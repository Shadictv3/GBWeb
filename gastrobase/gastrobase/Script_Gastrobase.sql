DROP DATABASE IF EXISTS GastroBase;
CREATE DATABASE GastroBase;
USE GastroBase;

CREATE TABLE Administrativos (
    ID_Admin INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(20) NOT NULL,
    Apellido VARCHAR(20) NOT NULL,
    Cargo VARCHAR(20) NOT NULL,
    Usuario VARCHAR(20) NOT NULL UNIQUE,
    Credenciales VARCHAR(20) NOT NULL
) AUTO_INCREMENT = 500;

CREATE TABLE Alumnos (
    ID_Alumno INT PRIMARY KEY,
    Nombre VARCHAR(20) NOT NULL,
    Apellido_Paterno VARCHAR(20) NOT NULL,
    Apellido_Materno VARCHAR(20) NOT NULL,
    Semestre TINYINT NOT NULL,
    Grupo CHAR(1) NOT NULL,
    Usuario VARCHAR(20) NOT NULL UNIQUE,
    Credenciales VARCHAR(20) NOT NULL,
    CONSTRAINT CK_Alumno_Semestre CHECK (Semestre BETWEEN 1 AND 12),
    CONSTRAINT CK_Alumno_Grupo CHECK (Grupo BETWEEN 'A' AND 'Z'),
    CONSTRAINT CK_Grupo_Formato CHECK (Grupo REGEXP '^[A-Z]$')
);

CREATE TABLE Utensilios (
    ID_Utensilio INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(20) NOT NULL UNIQUE,
    Cantidad_Total SMALLINT NOT NULL,
    Cantidad_Dispo SMALLINT NOT NULL,
    CONSTRAINT CK_Cantidad_Total CHECK (Cantidad_Total >= 0),
    CONSTRAINT CK_Cantidad_Dispo CHECK (Cantidad_Dispo >= 0),
    CONSTRAINT CK_Dispo_Menor_Total CHECK (Cantidad_Dispo <= Cantidad_Total)
);

CREATE TABLE Prestamos (
    ID_Prestamo INT AUTO_INCREMENT PRIMARY KEY,
    Fecha_Prestamo DATE NOT NULL DEFAULT (CURDATE()),
    Fecha_Devolucion DATE NOT NULL,
    Estado VARCHAR(20) NOT NULL DEFAULT 'Pendiente',
    id_Alumno INT NOT NULL,
    id_Admin INT NULL,
    CONSTRAINT FK_Admin_Registro FOREIGN KEY (id_Admin) REFERENCES Administrativos(ID_Admin),
    CONSTRAINT FK_Alumno FOREIGN KEY (id_Alumno) REFERENCES Alumnos(ID_Alumno),
    CONSTRAINT CK_Fechas_Logicas CHECK (Fecha_Devolucion >= Fecha_Prestamo),
    CONSTRAINT CK_Estado_Valido CHECK (Estado IN ('Pendiente','Aceptado','Rechazado','Devuelto'))
) AUTO_INCREMENT = 100;

CREATE TABLE Detalles_Prestamo (
    id_Prestamo INT NOT NULL,
    id_Utensilio INT NOT NULL,
    Cantidad TINYINT NOT NULL,
    CONSTRAINT PK_DetallesPrestamo PRIMARY KEY (id_Prestamo, id_Utensilio),
    CONSTRAINT FK_Prestamo FOREIGN KEY (id_Prestamo) REFERENCES Prestamos(ID_Prestamo) ON DELETE CASCADE,
    CONSTRAINT FK_Utensilio FOREIGN KEY (id_Utensilio) REFERENCES Utensilios(ID_Utensilio),
    CONSTRAINT CK_Cantidad CHECK (Cantidad > 0)
);

-- =========================================
-- INSERCIÓN DE DATOS FICTICIOS
-- =========================================

-- 1 Administrador
INSERT INTO Administrativos (Nombre, Apellido, Cargo, Usuario, Credenciales) 
VALUES ('Oliver', 'Hernández López', 'Jefe', 'admin', '12345');

-- 1 Alumno
INSERT INTO Alumnos (ID_Alumno, Nombre, Apellido_Paterno, Apellido_Materno, Semestre, Grupo, Usuario, Credenciales) 
VALUES (23100053, 'Cruz', 'Tellez', 'García', 5, 'A', 'cruzts', '12345');

-- 5 Utensilios
INSERT INTO Utensilios (Nombre, Cantidad_Total, Cantidad_Dispo) VALUES 
('Cuchillo de Chef', 15, 13),
('Ollas Express', 5, 5),
('Platos Extendidos', 30, 30),
('Sartén de Teflón', 20, 20),
('Vasos de Cristal', 40, 40);

-- 1 Préstamo (con su detalle)
INSERT INTO Prestamos (Fecha_Prestamo, Fecha_Devolucion, Estado, id_Alumno, id_Admin) 
VALUES ('2026-02-17', '2026-02-27', 'Pendiente', 23100053, 500);

INSERT INTO Detalles_Prestamo (id_Prestamo, id_Utensilio, Cantidad) 
VALUES (100, 1, 2); -- Prestó 2 cuchillos

select * from Alumnos;

ALTER TABLE Prestamos ADD COLUMN Visto TINYINT(1) NOT NULL DEFAULT 0;

-- Eliminar la restricción anterior para actualizarla
ALTER TABLE Prestamos DROP CONSTRAINT CK_Estado_Valido;

-- Agregar la nueva restricción con 'No devuelto'
ALTER TABLE Prestamos ADD CONSTRAINT CK_Estado_Valido 
CHECK (Estado IN ('Pendiente','Aceptado','Rechazado','Devuelto','No devuelto'));