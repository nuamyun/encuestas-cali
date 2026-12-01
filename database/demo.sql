-- =====================================================================
-- DATOS DE DEMOSTRACIÓN (inventados). Generado por
-- database/tools/generar_demo.php. No usar en producción.
-- =====================================================================
SET NAMES utf8mb4;
USE encuestas_cali;

SET @hash = '$2y$10$yM7h.BKuVGYsecQmO6IXrO2jLPo8OhTC1/HVbq6TnjbU28tK/kIrq';

-- Una ventanilla por cada punto que no tenía (contraseña Cali2026*)
INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)
SELECT '1000000100', 'Ventanilla', 'Comuna 6', 'ventanilla.c6@encuestas.test', @hash,
       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6);
INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)
SELECT '1000000101', 'Ventanilla', 'Comuna 7', 'ventanilla.c7@encuestas.test', @hash,
       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7);
INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)
SELECT '1000000102', 'Ventanilla', 'Comuna 13', 'ventanilla.c13@encuestas.test', @hash,
       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13);
INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)
SELECT '1000000103', 'Ventanilla', 'Comuna 14', 'ventanilla.c14@encuestas.test', @hash,
       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14);
INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)
SELECT '1000000104', 'Ventanilla', 'Comuna 20', 'ventanilla.c20@encuestas.test', @hash,
       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20);
INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)
SELECT '1000000105', 'Ventanilla', 'Comuna 21', 'ventanilla.c21@encuestas.test', @hash,
       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21);

-- 84 solicitudes de los últimos 18 días
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000007', '3100007919', 'Carrera 4 # 8-21',
       (SELECT id FROM barrios WHERE codigo = '0608' LIMIT 1), 3.481000, -76.495300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 1 DAY + INTERVAL 517 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000014', '3100015838', 'Diagonal 7 # 15-32',
       (SELECT id FROM barrios WHERE codigo = '0703' LIMIT 1), 3.467400, -76.477800,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 2 DAY + INTERVAL 554 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000021', '3100023757', 'Transversal 10 # 22-43',
       (SELECT id FROM barrios WHERE codigo = '1322' LIMIT 1), 3.430000, -76.492000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 3 DAY + INTERVAL 591 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 2 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000028', '3100031676', 'Calle 13 # 29-54',
       (SELECT id FROM barrios WHERE codigo = '1409' LIMIT 1), 3.426900, -76.467700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 4 DAY + INTERVAL 628 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 3 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000035', '3100039595', 'Carrera 16 # 36-65',
       (SELECT id FROM barrios WHERE codigo = '1715' LIMIT 1), 3.375400, -76.536100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 5 DAY + INTERVAL 665 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 4 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000042', '3100047514', 'Diagonal 19 # 43-76',
       (SELECT id FROM barrios WHERE codigo = '2010' LIMIT 1), 3.439500, -76.553700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 6 DAY + INTERVAL 702 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 5 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000049', '3100055433', 'Transversal 22 # 50-87',
       (SELECT id FROM barrios WHERE codigo = '6402' LIMIT 1), 3.381000, -76.586000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 7 DAY + INTERVAL 739 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 6 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000056', '3100063352', 'Calle 25 # 57-98',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.456400, -76.566500,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 8 DAY + INTERVAL 776 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 7 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000063', '3100071271', 'Carrera 28 # 64-19',
       (SELECT id FROM barrios WHERE codigo = '0613' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 9 DAY + INTERVAL 813 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 8 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000070', '3100079190', 'Diagonal 31 # 71-30',
       (SELECT id FROM barrios WHERE codigo = '0712' LIMIT 1), 3.473600, -76.484700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 10 DAY + INTERVAL 850 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 9 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000077', '3100087109', 'Transversal 34 # 78-41',
       (SELECT id FROM barrios WHERE codigo = '1312' LIMIT 1), 3.434100, -76.502200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 11 DAY + INTERVAL 887 MINUTE, 'rechazada', 'Solicitud duplicada en otro punto', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 10 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000084', '3100095028', 'Calle 37 # 5-52',
       (SELECT id FROM barrios WHERE codigo = '1405' LIMIT 1), 3.425900, -76.474500,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 12 DAY + INTERVAL 924 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 11 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000091', '3100102947', 'Carrera 40 # 12-63',
       (SELECT id FROM barrios WHERE codigo = '1705' LIMIT 1), 3.377300, -76.537300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 13 DAY + INTERVAL 961 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 12 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000098', '3100110866', 'Diagonal 43 # 19-74',
       (SELECT id FROM barrios WHERE codigo = '6003' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 14 DAY + INTERVAL 998 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 13 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000105', '3100118785', 'Transversal 46 # 26-85',
       (SELECT id FROM barrios WHERE codigo = '2101' LIMIT 1), 3.397600, -76.478600,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 15 DAY + INTERVAL 495 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 14 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000112', '3100126704', 'Calle 49 # 33-96',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.466400, -76.571400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 16 DAY + INTERVAL 532 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 15 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000119', '3100134623', 'Carrera 52 # 40-17',
       (SELECT id FROM barrios WHERE codigo = '0601' LIMIT 1), 3.494000, -76.496000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 17 DAY + INTERVAL 569 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 16 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000126', '3100142542', 'Diagonal 55 # 47-28',
       (SELECT id FROM barrios WHERE codigo = '0708' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 0 DAY + INTERVAL 606 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000133', '3100150461', 'Transversal 58 # 54-39',
       (SELECT id FROM barrios WHERE codigo = '1302' LIMIT 1), 3.434700, -76.490000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 1 DAY + INTERVAL 643 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000140', '3100158380', 'Calle 61 # 61-50',
       (SELECT id FROM barrios WHERE codigo = '1401' LIMIT 1), 3.432200, -76.487200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 2 DAY + INTERVAL 680 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000147', '3100166299', 'Carrera 64 # 68-61',
       (SELECT id FROM barrios WHERE codigo = '5607' LIMIT 1), 3.380000, -76.604000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 3 DAY + INTERVAL 717 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 2 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000154', '3100174218', 'Diagonal 67 # 75-72',
       (SELECT id FROM barrios WHERE codigo = '2001' LIMIT 1), 3.428900, -76.550700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 4 DAY + INTERVAL 754 MINUTE, 'rechazada', 'El solicitante desistió de la encuesta', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 3 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000161', '3100182137', 'Transversal 70 # 2-83',
       (SELECT id FROM barrios WHERE codigo = '2112' LIMIT 1), 3.417800, -76.469100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 5 DAY + INTERVAL 791 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 4 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000168', '3100190056', 'Calle 73 # 9-94',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.463200, -76.566600,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 6 DAY + INTERVAL 828 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 5 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000175', '3100197975', 'Carrera 76 # 16-15',
       (SELECT id FROM barrios WHERE codigo = '0606' LIMIT 1), 3.499600, -76.514000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 7 DAY + INTERVAL 865 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 6 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000182', '3100205894', 'Diagonal 79 # 23-26',
       (SELECT id FROM barrios WHERE codigo = '0703' LIMIT 1), 3.477300, -76.495700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 8 DAY + INTERVAL 902 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 7 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000189', '3100213813', 'Transversal 82 # 30-37',
       (SELECT id FROM barrios WHERE codigo = '1314' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 9 DAY + INTERVAL 939 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 8 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000196', '3100221732', 'Calle 85 # 37-48',
       (SELECT id FROM barrios WHERE codigo = '5402' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 10 DAY + INTERVAL 976 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 9 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000203', '3100229651', 'Carrera 88 # 44-59',
       (SELECT id FROM barrios WHERE codigo = '1707' LIMIT 1), 3.374900, -76.528500,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 11 DAY + INTERVAL 1013 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 10 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000210', '3100237570', 'Diagonal 1 # 51-70',
       (SELECT id FROM barrios WHERE codigo = '2002' LIMIT 1), 3.433700, -76.545700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 12 DAY + INTERVAL 510 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 11 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000217', '3100245489', 'Transversal 4 # 58-81',
       (SELECT id FROM barrios WHERE codigo = '2108' LIMIT 1), 3.402600, -76.462700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 13 DAY + INTERVAL 547 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 12 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000224', '3100253408', 'Calle 7 # 65-92',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.452700, -76.560400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 14 DAY + INTERVAL 584 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 13 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000231', '3100261327', 'Carrera 10 # 72-13',
       (SELECT id FROM barrios WHERE codigo = '0611' LIMIT 1), 3.477900, -76.514100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 15 DAY + INTERVAL 621 MINUTE, 'rechazada', 'Dirección inexistente según la llamada de verificación', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 14 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000238', '3100269246', 'Diagonal 13 # 79-24',
       (SELECT id FROM barrios WHERE codigo = '0712' LIMIT 1), 3.471500, -76.492900,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 16 DAY + INTERVAL 658 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 15 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000245', '3100277165', 'Transversal 16 # 6-35',
       (SELECT id FROM barrios WHERE codigo = '5296' LIMIT 1), 3.432000, -76.651000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 17 DAY + INTERVAL 695 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 16 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000252', '3100285084', 'Calle 19 # 13-46',
       (SELECT id FROM barrios WHERE codigo = '1403' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 0 DAY + INTERVAL 732 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000259', '3100293003', 'Carrera 22 # 20-57',
       (SELECT id FROM barrios WHERE codigo = '1719' LIMIT 1), 3.374600, -76.539000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 1 DAY + INTERVAL 769 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000266', '3100300922', 'Diagonal 25 # 27-68',
       (SELECT id FROM barrios WHERE codigo = '2003' LIMIT 1), 3.420600, -76.546600,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 2 DAY + INTERVAL 806 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000273', '3100308841', 'Transversal 28 # 34-79',
       (SELECT id FROM barrios WHERE codigo = '2104' LIMIT 1), 3.404200, -76.469300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 3 DAY + INTERVAL 843 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 2 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000280', '3100316760', 'Calle 31 # 41-90',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.449400, -76.563900,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 4 DAY + INTERVAL 880 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 3 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000287', '3100324679', 'Carrera 34 # 48-11',
       (SELECT id FROM barrios WHERE codigo = '0616' LIMIT 1), 3.490000, -76.497300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 5 DAY + INTERVAL 917 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 4 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000294', '3100332598', 'Diagonal 37 # 55-22',
       (SELECT id FROM barrios WHERE codigo = '6208' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 6 DAY + INTERVAL 954 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 5 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000301', '3100340517', 'Transversal 40 # 62-33',
       (SELECT id FROM barrios WHERE codigo = '1316' LIMIT 1), 3.419200, -76.499200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 7 DAY + INTERVAL 991 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 6 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000308', '3100348436', 'Calle 43 # 69-44',
       (SELECT id FROM barrios WHERE codigo = '1409' LIMIT 1), 3.424500, -76.467400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 8 DAY + INTERVAL 488 MINUTE, 'rechazada', 'Solicitud duplicada en otro punto', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 7 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000315', '3100356355', 'Carrera 46 # 76-55',
       (SELECT id FROM barrios WHERE codigo = '1709' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 9 DAY + INTERVAL 525 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 8 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000322', '3100364274', 'Diagonal 49 # 3-66',
       (SELECT id FROM barrios WHERE codigo = '2004' LIMIT 1), 3.433700, -76.561300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 10 DAY + INTERVAL 562 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 9 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000329', '3100372193', 'Transversal 52 # 10-77',
       (SELECT id FROM barrios WHERE codigo = '2115' LIMIT 1), 3.399900, -76.467300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 11 DAY + INTERVAL 599 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 10 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000336', '3100380112', 'Calle 55 # 17-88',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.469700, -76.575700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 12 DAY + INTERVAL 636 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 11 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000343', '3100388031', 'Carrera 58 # 24-99',
       (SELECT id FROM barrios WHERE codigo = '5903' LIMIT 1), 3.481000, -76.576000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 13 DAY + INTERVAL 673 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 12 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000350', '3100395950', 'Diagonal 61 # 31-20',
       (SELECT id FROM barrios WHERE codigo = '0703' LIMIT 1), 3.473900, -76.482100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 14 DAY + INTERVAL 710 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 13 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000357', '3100403869', 'Transversal 64 # 38-31',
       (SELECT id FROM barrios WHERE codigo = '1306' LIMIT 1), 3.439600, -76.488600,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 15 DAY + INTERVAL 747 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 14 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000364', '3100411788', 'Calle 67 # 45-42',
       (SELECT id FROM barrios WHERE codigo = '1405' LIMIT 1), 3.428200, -76.472100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 16 DAY + INTERVAL 784 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 15 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000371', '3100419707', 'Carrera 70 # 52-53',
       (SELECT id FROM barrios WHERE codigo = '1721' LIMIT 1), 3.373700, -76.541400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 17 DAY + INTERVAL 821 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 16 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000378', '3100427626', 'Diagonal 73 # 59-64',
       (SELECT id FROM barrios WHERE codigo = '2005' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 0 DAY + INTERVAL 858 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000385', '3100435545', 'Transversal 76 # 66-75',
       (SELECT id FROM barrios WHERE codigo = '2111' LIMIT 1), 3.399800, -76.477700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 1 DAY + INTERVAL 895 MINUTE, 'rechazada', 'El solicitante desistió de la encuesta', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 0 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000392', '3100443464', 'Calle 79 # 73-86',
       (SELECT id FROM barrios WHERE codigo = '5602' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 2 DAY + INTERVAL 932 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000399', '3100451383', 'Carrera 82 # 80-97',
       (SELECT id FROM barrios WHERE codigo = '0609' LIMIT 1), 3.487700, -76.512000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 3 DAY + INTERVAL 969 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 2 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000406', '3100459302', 'Diagonal 85 # 7-18',
       (SELECT id FROM barrios WHERE codigo = '0712' LIMIT 1), 3.471200, -76.479600,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 4 DAY + INTERVAL 1006 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 3 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000413', '3100467221', 'Transversal 88 # 14-29',
       (SELECT id FROM barrios WHERE codigo = '1318' LIMIT 1), 3.423800, -76.501900,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 5 DAY + INTERVAL 503 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 4 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000420', '3100475140', 'Calle 1 # 21-40',
       (SELECT id FROM barrios WHERE codigo = '1401' LIMIT 1), 3.433800, -76.466600,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 6 DAY + INTERVAL 540 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 5 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000427', '3100483059', 'Carrera 4 # 28-51',
       (SELECT id FROM barrios WHERE codigo = '1711' LIMIT 1), 3.396200, -76.529200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 7 DAY + INTERVAL 577 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 6 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000434', '3100490978', 'Diagonal 7 # 35-62',
       (SELECT id FROM barrios WHERE codigo = '2006' LIMIT 1), 3.430000, -76.556700,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 8 DAY + INTERVAL 614 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 7 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000441', '3100498897', 'Transversal 10 # 42-73',
       (SELECT id FROM barrios WHERE codigo = '5306' LIMIT 1), 3.357000, -76.651000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 9 DAY + INTERVAL 651 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 8 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000448', '3100506816', 'Calle 13 # 49-84',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.449000, -76.566000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 10 DAY + INTERVAL 688 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 9 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000455', '3100514735', 'Carrera 16 # 56-95',
       (SELECT id FROM barrios WHERE codigo = '0614' LIMIT 1), 3.484300, -76.504300,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 11 DAY + INTERVAL 725 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 10 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000462', '3100522654', 'Diagonal 19 # 63-16',
       (SELECT id FROM barrios WHERE codigo = '0708' LIMIT 1), 3.478300, -76.488400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 12 DAY + INTERVAL 762 MINUTE, 'rechazada', 'Dirección inexistente según la llamada de verificación', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 11 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000469', '3100530573', 'Transversal 22 # 70-27',
       (SELECT id FROM barrios WHERE codigo = '1308' LIMIT 1), 3.435900, -76.503200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 13 DAY + INTERVAL 799 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 12 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000476', '3100538492', 'Calle 25 # 77-38',
       (SELECT id FROM barrios WHERE codigo = '1407' LIMIT 1), 3.415600, -76.465800,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 14 DAY + INTERVAL 836 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 13 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000483', '3100546411', 'Carrera 28 # 4-49',
       (SELECT id FROM barrios WHERE codigo = '1723' LIMIT 1), 3.396900, -76.522100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 15 DAY + INTERVAL 873 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 14 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000490', '3100554330', 'Diagonal 31 # 11-60',
       (SELECT id FROM barrios WHERE codigo = '5291' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 16 DAY + INTERVAL 910 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 15 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000497', '3100562249', 'Transversal 34 # 18-71',
       (SELECT id FROM barrios WHERE codigo = '2103' LIMIT 1), 3.412100, -76.471900,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 17 DAY + INTERVAL 947 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 16 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000504', '3100570168', 'Calle 37 # 25-82',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 0 DAY + INTERVAL 984 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Carlos', 'Arboleda', '30000511', '3100578087', 'Carrera 40 # 32-93',
       (SELECT id FROM barrios WHERE codigo = '0602' LIMIT 1), 3.499500, -76.499400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 1 DAY + INTERVAL 481 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Yolanda', 'Angulo', '30000518', '3100586006', 'Diagonal 43 # 39-14',
       (SELECT id FROM barrios WHERE codigo = '0703' LIMIT 1), 3.477700, -76.489000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 2 DAY + INTERVAL 518 MINUTE, 'pendiente', NULL, NULL, NULL;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Andrés', 'Mosquera', '30000525', '3100593925', 'Transversal 46 # 46-25',
       (SELECT id FROM barrios WHERE codigo = '1320' LIMIT 1), 3.440000, -76.499200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 3 DAY + INTERVAL 555 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 2 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'María Fernanda', 'Riascos', '30000532', '3100601844', 'Calle 49 # 53-36',
       (SELECT id FROM barrios WHERE codigo = '1403' LIMIT 1), 3.412300, -76.472400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 4 DAY + INTERVAL 592 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 3 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Jhon Fredy', 'Rentería', '30000539', '3100609763', 'Carrera 52 # 60-47',
       (SELECT id FROM barrios WHERE codigo = '6203' LIMIT 1), 3.473000, -76.568000,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 17),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       CURDATE() - INTERVAL 5 DAY + INTERVAL 629 MINUTE, 'rechazada', 'Solicitud duplicada en otro punto', (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 4 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Ana Lucía', 'Muñoz', '30000546', '3100617682', 'Diagonal 55 # 67-58',
       (SELECT id FROM barrios WHERE codigo = '2008' LIMIT 1), 3.420500, -76.548800,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 20),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c20@encuestas.test'),
       CURDATE() - INTERVAL 6 DAY + INTERVAL 666 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 5 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Wilson', 'Peña', '30000553', '3100625601', 'Transversal 58 # 74-69',
       (SELECT id FROM barrios WHERE codigo = '2114' LIMIT 1), 3.416100, -76.478200,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 21),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c21@encuestas.test'),
       CURDATE() - INTERVAL 7 DAY + INTERVAL 703 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 6 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Leidy', 'Castillo', '30000560', '3100633520', 'Calle 61 # 1-80',
       (SELECT id FROM barrios WHERE codigo = '0101' LIMIT 1), 3.452500, -76.563400,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 1),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       CURDATE() - INTERVAL 8 DAY + INTERVAL 740 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 7 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Héctor', 'Londoño', '30000567', '3100641439', 'Carrera 64 # 8-91',
       (SELECT id FROM barrios WHERE codigo = '0607' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 6),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c6@encuestas.test'),
       CURDATE() - INTERVAL 9 DAY + INTERVAL 777 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 8 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Paola', 'Gómez Valencia', '30000574', '3100649358', 'Diagonal 67 # 15-12',
       (SELECT id FROM barrios WHERE codigo = '0712' LIMIT 1), 3.478900, -76.495100,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 7),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c7@encuestas.test'),
       CURDATE() - INTERVAL 10 DAY + INTERVAL 814 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 9 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Julián', 'Caicedo', '30000581', '3100657277', 'Transversal 70 # 22-23',
       (SELECT id FROM barrios WHERE codigo = '1310' LIMIT 1), 3.418500, -76.501900,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 13),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c13@encuestas.test'),
       CURDATE() - INTERVAL 11 DAY + INTERVAL 851 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 10 DAY + INTERVAL 840 MINUTE;
INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)
SELECT 'Luz Mery', 'Ocampo', '30000588', '3100665196', 'Calle 73 # 29-34',
       (SELECT id FROM barrios WHERE codigo = '5803' LIMIT 1), NULL, NULL,
       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = 14),
       (SELECT id FROM usuarios WHERE correo = 'ventanilla.c14@encuestas.test'),
       CURDATE() - INTERVAL 12 DAY + INTERVAL 888 MINUTE, 'lista', NULL, (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'), CURDATE() - INTERVAL 11 DAY + INTERVAL 840 MINUTE;

-- 2 hojas de ruta ya entregadas (R6, R7)
INSERT INTO hojas_ruta (codigo, encuestador_id, enrutador_id, punto_entrega_id, zona, fecha_generacion, fecha_entrega, estado, entregada_por, entregada_en)
SELECT CONCAT('HR-', DATE_FORMAT(CURDATE() - INTERVAL 3 DAY, '%Y%m%d'), '-01'),
       (SELECT id FROM usuarios WHERE correo = 'encuestador@encuestas.test'),
       (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'),
       (SELECT punto_atencion_id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'),
       'urbana', CURDATE() - INTERVAL 4 DAY + INTERVAL 960 MINUTE, CURDATE() - INTERVAL 3 DAY,
       'entregada', (SELECT id FROM usuarios WHERE correo = 'ventanilla@encuestas.test'), CURDATE() - INTERVAL 3 DAY + INTERVAL 450 MINUTE;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000112'), 1;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000224'), 2;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000336'), 3;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000119'), 4;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000350'), 5;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000238'), 6;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000357'), 7;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000469'), 8;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000364'), 9;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000084'), 10;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000476'), 11;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000091'), 12;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000203'), 13;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000371'), 14;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000483'), 15;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000210'), 16;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000105'), 17;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000497'), 18;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000217'), 19;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000329'), 20;
INSERT INTO hojas_ruta (codigo, encuestador_id, enrutador_id, punto_entrega_id, zona, fecha_generacion, fecha_entrega, estado, entregada_por, entregada_en)
SELECT CONCAT('HR-', DATE_FORMAT(CURDATE() - INTERVAL 1 DAY, '%Y%m%d'), '-01'),
       (SELECT id FROM usuarios WHERE correo = 'encuestador.rural@encuestas.test'),
       (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'),
       (SELECT punto_atencion_id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'),
       'rural', CURDATE() - INTERVAL 2 DAY + INTERVAL 960 MINUTE, CURDATE() - INTERVAL 1 DAY,
       'entregada', (SELECT id FROM usuarios WHERE correo = 'ventanilla.c1@encuestas.test'), CURDATE() - INTERVAL 1 DAY + INTERVAL 450 MINUTE;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000490'), 1;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000245'), 2;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000441'), 3;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000196'), 4;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000588'), 5;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000343'), 6;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000098'), 7;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000294'), 8;
INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = '30000049'), 9;
