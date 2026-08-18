USE gimnasio;

ALTER TABLE usuarios
ADD COLUMN id_membresia INT NULL,
ADD CONSTRAINT fk_usuario_membresia
FOREIGN KEY (id_membresia)
REFERENCES membresias(id_membresia);