CREATE DATABASE  IF NOT EXISTS `kathskitchen_bd` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `kathskitchen_bd`;
--
-- Host: 127.0.0.1    Database: kathskitchen_bd
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `terror`
--

DROP TABLE IF EXISTS `terror`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `terror` (
  `Consecutivo` int(11) NOT NULL AUTO_INCREMENT,
  `MensajeError` varchar(8000) DEFAULT NULL,
  `Accion` varchar(255) DEFAULT NULL,
  `ConsecutivoUsuario` int(11) DEFAULT NULL,
  `FechaHora` datetime DEFAULT NULL,
  PRIMARY KEY (`Consecutivo`),
  KEY `FK_TERROR_ConsecutivoUsuario` (`ConsecutivoUsuario`),
  CONSTRAINT `FK_TERROR_ConsecutivoUsuario` FOREIGN KEY (`ConsecutivoUsuario`) REFERENCES `tusuario` (`Consecutivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `terror`
--

-- Sin registros del proyecto original.

--
-- Table structure for table `trol`
--

DROP TABLE IF EXISTS `trol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trol` (
  `Consecutivo` int(11) NOT NULL AUTO_INCREMENT,
  `NombreRol` varchar(100) NOT NULL,
  PRIMARY KEY (`Consecutivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trol`
--

LOCK TABLES `trol` WRITE;
/*!40000 ALTER TABLE `trol` DISABLE KEYS */;
INSERT INTO `trol` VALUES (1,'Usuario'),(2,'Administrador');
/*!40000 ALTER TABLE `trol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tusuario`
--

DROP TABLE IF EXISTS `tusuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tusuario` (
  `Consecutivo` int(11) NOT NULL AUTO_INCREMENT,
  `Identificacion` varchar(20) NOT NULL,
  `Nombre` varchar(250) NOT NULL,
  `CorreoElectronico` varchar(100) NOT NULL,
  `Contrasenna` varchar(255) NOT NULL,
  `Estado` bit(1) NOT NULL,
  `ConsecutivoRol` int(11) NOT NULL,
  PRIMARY KEY (`Consecutivo`),
  UNIQUE KEY `UK_tusuario_Identificacion` (`Identificacion`),
  UNIQUE KEY `UK_tusuario_CorreoElectronico` (`CorreoElectronico`),
  KEY `FK_TUSUARIO_ConsecutivoRol` (`ConsecutivoRol`),
  CONSTRAINT `FK_TUSUARIO_ConsecutivoRol` FOREIGN KEY (`ConsecutivoRol`) REFERENCES `trol` (`Consecutivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tusuario`
--

-- Sin registros del proyecto original.

--
-- Dumping routines for database 'kathskitchen_bd'
--
/*!50003 DROP PROCEDURE IF EXISTS `spActualizarContrasenna` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE PROCEDURE `spActualizarContrasenna`(
	pConsecutivo 		int,
	pContrasenna		varchar(255)
)
BEGIN

	-- La contrasena actual se verifica en PHP (password_verify) antes de llamar este procedimiento.
	UPDATE 	tusuario
    SET 	Contrasenna = pContrasenna
    WHERE	Consecutivo	= pConsecutivo;

	SELECT ROW_COUNT() > 0 AS 'Actualizado';

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarIdentificacion` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE PROCEDURE `spConsultarIdentificacion`(
	pIdentificacion 	varchar(20)
)
BEGIN

	SELECT 	Consecutivo,Identificacion,Nombre,CorreoElectronico,Estado
	FROM	tusuario
	WHERE 	Identificacion = pIdentificacion
        AND Estado = 1;
    
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spIniciarSesionUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE PROCEDURE `spIniciarSesionUsuario`(
	pIdentificacion 	varchar(20)
)
BEGIN

	-- La contrasena (hash) se devuelve para verificarla en PHP con password_verify.
	SELECT 	U.Consecutivo,Identificacion,Nombre,CorreoElectronico,Contrasenna,Estado,ConsecutivoRol,R.NombreRol
	FROM	tusuario U
    INNER JOIN trol R ON U.ConsecutivoRol = R.Consecutivo
	WHERE 	Identificacion = pIdentificacion
        AND Estado = 1;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spRegistrarError` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE PROCEDURE `spRegistrarError`(
	pMensajeError		varchar(8000),
	pAccion				varchar(255),
	pConsecutivoUsuario	int
)
BEGIN

	INSERT INTO terror(MensajeError,Accion,ConsecutivoUsuario,FechaHora)
	VALUES (pMensajeError,pAccion,pConsecutivoUsuario,NOW());

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spRegistrarUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE PROCEDURE `spRegistrarUsuario`(
	pIdentificacion 	varchar(20),
	pNombre				varchar(250),
	pCorreoElectronico	varchar(100),
	pContrasenna		varchar(255)
)
BEGIN

	INSERT INTO tusuario(Identificacion,Nombre,CorreoElectronico,Contrasenna,Estado,ConsecutivoRol)
	VALUES (pIdentificacion,pNombre,pCorreoElectronico,pContrasenna,1,1);

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-28 20:41:30



-- ===================================================================
-- Kath's Kitchen - Procedimientos para "Datos Personales"
-- ===================================================================
USE kathskitchen_bd;

DROP PROCEDURE IF EXISTS spConsultarUsuario;
DROP PROCEDURE IF EXISTS spActualizarDatosCuenta;

DELIMITER ;;

CREATE PROCEDURE spConsultarUsuario(
	pConsecutivo 	int
)
BEGIN

	SELECT 	U.Consecutivo, Identificacion, Nombre, CorreoElectronico, Estado, ConsecutivoRol, R.NombreRol
	FROM	tusuario U
	INNER JOIN trol R ON U.ConsecutivoRol = R.Consecutivo
	WHERE 	U.Consecutivo = pConsecutivo;

END ;;

CREATE PROCEDURE spActualizarDatosCuenta(
	pConsecutivo 		int,
	pIdentificacion		varchar(20),
	pNombre				varchar(250),
	pCorreoElectronico	varchar(100)
)
BEGIN

	UPDATE 	tusuario
	SET 	Identificacion    = pIdentificacion,
			Nombre            = pNombre,
			CorreoElectronico = pCorreoElectronico
	WHERE	Consecutivo = pConsecutivo;

	SELECT ROW_COUNT() > 0 AS 'Actualizado';

END ;;

DELIMITER ;

-- ===================================================================
-- Kath's Kitchen - Menu de catering
-- Para actualizar una BD existente, ejecutar solo desde este encabezado.
-- Este bloque no elimina usuarios ni registros del menu.
-- Precio: total en colones para la cantidad de porciones indicada.
-- ===================================================================
USE kathskitchen_bd;

CREATE TABLE IF NOT EXISTS tmenu (
    Consecutivo INT NOT NULL AUTO_INCREMENT,
    Nombre VARCHAR(150) NOT NULL,
    Porciones INT NOT NULL,
    Inventario INT NOT NULL DEFAULT 0,
    Precio DECIMAL(10,2) NOT NULL,
    Descripcion VARCHAR(500) NOT NULL,
    Disponible BIT(1) NOT NULL DEFAULT b'1',
    Imagen VARCHAR(500) NOT NULL DEFAULT '',
    PRIMARY KEY (Consecutivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Conserva los platos existentes al agregar inventario.
SET @sqlInventario = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tmenu' AND COLUMN_NAME = 'Inventario'),
    'SELECT 1',
    'ALTER TABLE tmenu ADD COLUMN Inventario INT NOT NULL DEFAULT 0 AFTER Porciones'
);
PREPARE stmtInventario FROM @sqlInventario;
EXECUTE stmtInventario;
DEALLOCATE PREPARE stmtInventario;

DROP PROCEDURE IF EXISTS spConsultarMenuAdmin;
DROP PROCEDURE IF EXISTS spConsultarPlato;
DROP PROCEDURE IF EXISTS spInactivarPlato;
DROP PROCEDURE IF EXISTS spRegistrarPlato;
DROP PROCEDURE IF EXISTS spActualizarPlato;

DELIMITER ;;

CREATE PROCEDURE spConsultarMenuAdmin(pAdmin BOOLEAN)
BEGIN
    SELECT Consecutivo, Nombre, Porciones, Precio, Descripcion, Disponible, Imagen, Inventario
    FROM tmenu
    WHERE pAdmin = true OR (Disponible = true AND Inventario > 0)
    ORDER BY Consecutivo DESC;
END ;;

CREATE PROCEDURE spConsultarPlato(pConsecutivo INT)
BEGIN
    SELECT Consecutivo, Nombre, Porciones, Precio, Descripcion, Disponible, Imagen, Inventario
    FROM tmenu
    WHERE Consecutivo = pConsecutivo;
END ;;

CREATE PROCEDURE spInactivarPlato(pConsecutivo INT)
BEGIN
    UPDATE tmenu
    SET Disponible = CASE WHEN Disponible = true THEN false ELSE true END
    WHERE Consecutivo = pConsecutivo;
    SELECT ROW_COUNT() > 0 AS Actualizado;
END ;;

CREATE PROCEDURE spRegistrarPlato(
    pNombre VARCHAR(150),
    pPorciones INT,
    pPrecio DECIMAL(10,2),
    pDescripcion VARCHAR(500),
    pImagen VARCHAR(500),
    pInventario INT
)
BEGIN
    INSERT INTO tmenu(Nombre, Porciones, Precio, Descripcion, Disponible, Imagen, Inventario)
    VALUES(pNombre, pPorciones, pPrecio, pDescripcion, true, pImagen, pInventario);
END ;;

CREATE PROCEDURE spActualizarPlato(
    pConsecutivo INT,
    pNombre VARCHAR(150),
    pPorciones INT,
    pPrecio DECIMAL(10,2),
    pDescripcion VARCHAR(500),
    pImagen VARCHAR(500),
    pInventario INT
)
BEGIN
    UPDATE tmenu
    SET Nombre = pNombre,
        Porciones = pPorciones,
        Precio = pPrecio,
        Descripcion = pDescripcion,
        Imagen = pImagen,
        Inventario = pInventario
    WHERE Consecutivo = pConsecutivo;
    -- Guardar sin cambios tambien es una operacion valida.
    SELECT EXISTS(SELECT 1 FROM tmenu WHERE Consecutivo = pConsecutivo) AS Actualizado;
END ;;

DELIMITER ;

-- ===================================================================
-- Kath's Kitchen - Carrito de platos persistente
-- Ejecutar este bloque para agregar el carrito sin borrar datos.
-- Requiere el bloque Menu de catering anterior.
-- ===================================================================
USE kathskitchen_bd;

CREATE TABLE IF NOT EXISTS tcarrito (
    Consecutivo INT NOT NULL AUTO_INCREMENT,
    ConsecutivoUsuario INT NOT NULL,
    ConsecutivoPlato INT NOT NULL,
    FechaCarrito DATETIME NOT NULL,
    Cantidad INT NOT NULL,
    PRIMARY KEY (Consecutivo),
    UNIQUE KEY uq_carrito_usuario_plato (ConsecutivoUsuario, ConsecutivoPlato),
    CONSTRAINT fk_carrito_usuario FOREIGN KEY (ConsecutivoUsuario) REFERENCES tusuario(Consecutivo),
    CONSTRAINT fk_carrito_plato FOREIGN KEY (ConsecutivoPlato) REFERENCES tmenu(Consecutivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP PROCEDURE IF EXISTS spGuardarPlatoCarrito;
DROP PROCEDURE IF EXISTS spRegistrarPlatoCarrito;
DROP PROCEDURE IF EXISTS spActualizarCantidadCarrito;
DROP PROCEDURE IF EXISTS spConsultarPlatoCarrito;
DROP PROCEDURE IF EXISTS spConsultarResumenCarrito;
DROP PROCEDURE IF EXISTS spEliminarPlatoCarrito;
DROP PROCEDURE IF EXISTS spEliminarPlatoCarritoCompleto;

DELIMITER ;;

CREATE PROCEDURE spGuardarPlatoCarrito(pUsuario INT, pPlato INT, pCantidad INT, pSumar BOOLEAN)
BEGIN
    DECLARE vInventario INT DEFAULT NULL;
    DECLARE vDisponible BOOLEAN DEFAULT false;
    DECLARE vCantidad BIGINT DEFAULT 0;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    -- Serializa los cambios del mismo plato para no superar su inventario.
    SELECT Inventario, Disponible INTO vInventario, vDisponible
    FROM tmenu WHERE Consecutivo = pPlato FOR UPDATE;

    SET vCantidad = IFNULL((SELECT Cantidad FROM tcarrito
        WHERE ConsecutivoUsuario = pUsuario AND ConsecutivoPlato = pPlato), 0);
    SET vCantidad = IF(pSumar, vCantidad + pCantidad, pCantidad);
    IF pCantidad IS NULL OR pCantidad < 1 OR vInventario IS NULL
        OR vDisponible = false OR vCantidad > vInventario THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Plato no disponible o cantidad fuera del inventario';
    END IF;

    INSERT INTO tcarrito(ConsecutivoUsuario, ConsecutivoPlato, FechaCarrito, Cantidad)
    VALUES(pUsuario, pPlato, NOW(), vCantidad)
    ON DUPLICATE KEY UPDATE Cantidad = vCantidad;
    COMMIT;
    SELECT true AS Actualizado;
END ;;

CREATE PROCEDURE spRegistrarPlatoCarrito(pUsuario INT, pPlato INT, pCantidad INT)
BEGIN
    CALL spGuardarPlatoCarrito(pUsuario, pPlato, pCantidad, true);
END ;;

CREATE PROCEDURE spActualizarCantidadCarrito(pUsuario INT, pPlato INT, pCantidad INT)
BEGIN
    CALL spGuardarPlatoCarrito(pUsuario, pPlato, pCantidad, false);
END ;;

CREATE PROCEDURE spConsultarPlatoCarrito(pUsuario INT)
BEGIN
    SELECT C.Consecutivo, C.ConsecutivoPlato, C.Cantidad, P.Nombre, P.Porciones,
        P.Precio, P.Descripcion, P.Imagen, P.Disponible, P.Inventario,
        C.Cantidad * P.Precio AS Total
    FROM tcarrito C INNER JOIN tmenu P ON P.Consecutivo = C.ConsecutivoPlato
    WHERE C.ConsecutivoUsuario = pUsuario ORDER BY C.Consecutivo;
END ;;

CREATE PROCEDURE spConsultarResumenCarrito(pUsuario INT)
BEGIN
    SELECT IFNULL(SUM(C.Cantidad), 0) AS CantidadTotal,
        IFNULL(SUM(C.Cantidad * P.Precio), 0) AS PrecioTotal
    FROM tcarrito C INNER JOIN tmenu P ON P.Consecutivo = C.ConsecutivoPlato
    WHERE C.ConsecutivoUsuario = pUsuario;
END ;;

CREATE PROCEDURE spEliminarPlatoCarrito(pUsuario INT, pPlato INT)
BEGIN
    DELETE FROM tcarrito WHERE ConsecutivoUsuario = pUsuario AND ConsecutivoPlato = pPlato;
    SELECT true AS Actualizado;
END ;;

CREATE PROCEDURE spEliminarPlatoCarritoCompleto(pUsuario INT)
BEGIN
    DELETE FROM tcarrito WHERE ConsecutivoUsuario = pUsuario;
    SELECT true AS Actualizado;
END ;;

DELIMITER ;

-- ===================================================================
-- Kath's Kitchen - Bitacora de errores relacionada con usuarios
-- Ejecutar este bloque en una BD existente; no elimina registros.
-- ===================================================================
USE kathskitchen_bd;

SET SQL_SAFE_UPDATES = 0;
UPDATE terror SET ConsecutivoUsuario = NULL
WHERE ConsecutivoUsuario NOT IN (SELECT Consecutivo FROM tusuario);

SET @sqlErrorUsuario = IF(
    EXISTS(SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'terror' AND CONSTRAINT_NAME = 'FK_TERROR_ConsecutivoUsuario'),
    'SELECT 1',
    'ALTER TABLE terror ADD CONSTRAINT FK_TERROR_ConsecutivoUsuario FOREIGN KEY (ConsecutivoUsuario) REFERENCES tusuario(Consecutivo)'
);
PREPARE stmtErrorUsuario FROM @sqlErrorUsuario;
EXECUTE stmtErrorUsuario;
DEALLOCATE PREPARE stmtErrorUsuario;

-- ===================================================================
-- Kath's Kitchen - Pedidos de catering
-- Requiere los bloques Menu de catering y Carrito.
-- Este bloque no elimina pedidos existentes.
-- ===================================================================
USE kathskitchen_bd;

CREATE TABLE IF NOT EXISTS testadopedido (
    Consecutivo INT NOT NULL AUTO_INCREMENT,
    NombreEstado VARCHAR(50) NOT NULL,
    PRIMARY KEY (Consecutivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO testadopedido(Consecutivo, NombreEstado)
VALUES (1, 'Pendiente'), (2, 'Confirmado'), (3, 'Entregado'), (4, 'Cancelado');

CREATE TABLE IF NOT EXISTS tpedido (
    Consecutivo INT NOT NULL AUTO_INCREMENT,
    ConsecutivoUsuario INT NOT NULL,
    ConsecutivoEstado INT NOT NULL,
    FechaPedido DATETIME NOT NULL,
    FechaEvento DATETIME NOT NULL,
    Direccion VARCHAR(250) NOT NULL,
    Telefono VARCHAR(20) NOT NULL,
    Notas VARCHAR(500) NOT NULL DEFAULT '',
    Total DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (Consecutivo),
    KEY ix_pedido_fechaevento (FechaEvento),
    CONSTRAINT fk_pedido_usuario FOREIGN KEY (ConsecutivoUsuario) REFERENCES tusuario(Consecutivo),
    CONSTRAINT fk_pedido_estado FOREIGN KEY (ConsecutivoEstado) REFERENCES testadopedido(Consecutivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS tdetallepedido (
    Consecutivo INT NOT NULL AUTO_INCREMENT,
    ConsecutivoPedido INT NOT NULL,
    ConsecutivoPlato INT NOT NULL,
    Cantidad INT NOT NULL,
    PrecioUnitario DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (Consecutivo),
    UNIQUE KEY uq_detalle_pedido_plato (ConsecutivoPedido, ConsecutivoPlato),
    CONSTRAINT fk_detalle_pedido FOREIGN KEY (ConsecutivoPedido) REFERENCES tpedido(Consecutivo),
    CONSTRAINT fk_detalle_plato FOREIGN KEY (ConsecutivoPlato) REFERENCES tmenu(Consecutivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP PROCEDURE IF EXISTS spRegistrarPedido;
DROP PROCEDURE IF EXISTS spConsultarPedidos;
DROP PROCEDURE IF EXISTS spConsultarDetallePedido;
DROP PROCEDURE IF EXISTS spConsultarEstadosPedido;
DROP PROCEDURE IF EXISTS spActualizarEstadoPedido;
DROP PROCEDURE IF EXISTS spConsultarResumenAdmin;
DROP PROCEDURE IF EXISTS spConsultarVentasMensuales;

DELIMITER ;;

CREATE PROCEDURE spRegistrarPedido(
    pUsuario INT,
    pFechaEvento DATETIME,
    pDireccion VARCHAR(250),
    pTelefono VARCHAR(20),
    pNotas VARCHAR(500)
)
BEGIN
    DECLARE vLineas INT DEFAULT 0;
    DECLARE vPedido INT DEFAULT NULL;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    SELECT COUNT(*) INTO vLineas FROM tcarrito WHERE ConsecutivoUsuario = pUsuario;
    IF vLineas = 0 OR pFechaEvento IS NULL OR pFechaEvento <= NOW() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Carrito vacio o fecha de evento no valida';
    END IF;

    UPDATE tmenu P INNER JOIN tcarrito C ON C.ConsecutivoPlato = P.Consecutivo
    SET P.Inventario = P.Inventario - C.Cantidad
    WHERE C.ConsecutivoUsuario = pUsuario AND P.Disponible = true AND P.Inventario >= C.Cantidad;
    IF ROW_COUNT() <> vLineas THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Plato no disponible o cantidad fuera del inventario';
    END IF;

    INSERT INTO tpedido(ConsecutivoUsuario, ConsecutivoEstado, FechaPedido, FechaEvento, Direccion, Telefono, Notas, Total)
    SELECT pUsuario, 1, NOW(), pFechaEvento, pDireccion, pTelefono, IFNULL(pNotas, ''), SUM(C.Cantidad * P.Precio)
    FROM tcarrito C INNER JOIN tmenu P ON P.Consecutivo = C.ConsecutivoPlato
    WHERE C.ConsecutivoUsuario = pUsuario;
    SET vPedido = LAST_INSERT_ID();

    INSERT INTO tdetallepedido(ConsecutivoPedido, ConsecutivoPlato, Cantidad, PrecioUnitario)
    SELECT vPedido, C.ConsecutivoPlato, C.Cantidad, P.Precio
    FROM tcarrito C INNER JOIN tmenu P ON P.Consecutivo = C.ConsecutivoPlato
    WHERE C.ConsecutivoUsuario = pUsuario;

    DELETE FROM tcarrito WHERE ConsecutivoUsuario = pUsuario;
    COMMIT;
    SELECT vPedido AS ConsecutivoPedido;
END ;;

CREATE PROCEDURE spConsultarPedidos(pConsecutivo INT, pUsuario INT)
BEGIN
    SELECT P.Consecutivo, P.ConsecutivoUsuario, P.FechaPedido, P.FechaEvento, P.Direccion,
        P.Telefono, P.Notas, P.Total, P.ConsecutivoEstado, E.NombreEstado,
        U.Nombre, U.CorreoElectronico,
        (SELECT SUM(D.Cantidad) FROM tdetallepedido D WHERE D.ConsecutivoPedido = P.Consecutivo) AS Presentaciones
    FROM tpedido P
    INNER JOIN testadopedido E ON E.Consecutivo = P.ConsecutivoEstado
    INNER JOIN tusuario U ON U.Consecutivo = P.ConsecutivoUsuario
    WHERE (pConsecutivo = 0 OR P.Consecutivo = pConsecutivo)
        AND (pUsuario = 0 OR P.ConsecutivoUsuario = pUsuario)
    ORDER BY P.Consecutivo DESC;
END ;;

CREATE PROCEDURE spConsultarDetallePedido(pPedido INT)
BEGIN
    SELECT D.ConsecutivoPlato, M.Nombre, M.Imagen, D.Cantidad, D.PrecioUnitario,
        D.Cantidad * D.PrecioUnitario AS Subtotal
    FROM tdetallepedido D INNER JOIN tmenu M ON M.Consecutivo = D.ConsecutivoPlato
    WHERE D.ConsecutivoPedido = pPedido
    ORDER BY D.Consecutivo;
END ;;

CREATE PROCEDURE spConsultarEstadosPedido()
BEGIN
    SELECT Consecutivo, NombreEstado FROM testadopedido ORDER BY Consecutivo;
END ;;

CREATE PROCEDURE spActualizarEstadoPedido(pPedido INT, pEstado INT, pUsuario INT)
BEGIN
    DECLARE vEstado INT DEFAULT NULL;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    SELECT ConsecutivoEstado INTO vEstado FROM tpedido
    WHERE Consecutivo = pPedido AND (pUsuario = 0 OR ConsecutivoUsuario = pUsuario)
    FOR UPDATE;

    IF vEstado IS NULL OR vEstado IN (3, 4) OR vEstado = pEstado
        OR (pUsuario <> 0 AND (vEstado <> 1 OR pEstado <> 4)) THEN
        ROLLBACK;
        SELECT false AS Actualizado;
    ELSE
        UPDATE tpedido SET ConsecutivoEstado = pEstado WHERE Consecutivo = pPedido;
        IF pEstado = 4 THEN
            UPDATE tmenu M INNER JOIN tdetallepedido D ON D.ConsecutivoPlato = M.Consecutivo
            SET M.Inventario = M.Inventario + D.Cantidad
            WHERE D.ConsecutivoPedido = pPedido;
        END IF;
        COMMIT;
        SELECT true AS Actualizado;
    END IF;
END ;;

CREATE PROCEDURE spConsultarResumenAdmin()
BEGIN
    SELECT
        (SELECT COUNT(*) FROM tpedido WHERE ConsecutivoEstado = 1) AS PedidosPendientes,
        (SELECT COUNT(*) FROM tpedido WHERE ConsecutivoEstado IN (1, 2)
            AND FechaEvento BETWEEN NOW() AND NOW() + INTERVAL 7 DAY) AS EventosSemana,
        (SELECT IFNULL(SUM(Total), 0) FROM tpedido WHERE ConsecutivoEstado <> 4
            AND FechaPedido >= DATE_FORMAT(NOW(), '%Y-%m-01')) AS VentasMes,
        (SELECT COUNT(*) FROM tmenu WHERE Disponible = true AND Inventario <= 3) AS PlatosInventarioBajo;
END ;;

CREATE PROCEDURE spConsultarVentasMensuales()
BEGIN
    SELECT DATE_FORMAT(FechaPedido, '%Y-%m') AS Mes, COUNT(*) AS Pedidos, SUM(Total) AS Ventas
    FROM tpedido
    WHERE ConsecutivoEstado <> 4
        AND FechaPedido >= DATE_FORMAT(NOW() - INTERVAL 5 MONTH, '%Y-%m-01')
    GROUP BY DATE_FORMAT(FechaPedido, '%Y-%m')
    ORDER BY Mes;
END ;;

DELIMITER ;

-- ===================================================================
-- Kath's Kitchen - Datos iniciales
-- Administrador: identificacion admin, contrasena Admin123 (almacenada como hash bcrypt)
-- Solo inserta si no existen; no modifica registros actuales.
-- ===================================================================
USE kathskitchen_bd;

INSERT INTO tusuario(Identificacion, Nombre, CorreoElectronico, Contrasenna, Estado, ConsecutivoRol)
SELECT 'admin', 'ADMINISTRADOR KATHS KITCHEN', 'admin@example.com', '$2y$10$g/h.OAbQNl33OiZmQQaFZOmwT4.HCbgiVVYVTF.emUP/0gCa/PiEi', 1, 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tusuario WHERE Identificacion = 'admin' OR CorreoElectronico = 'admin@example.com');

INSERT INTO tmenu(Nombre, Porciones, Inventario, Precio, Descripcion, Disponible, Imagen)
SELECT X.Nombre, X.Porciones, X.Inventario, X.Precio, X.Descripcion, true, X.Imagen
FROM (
    SELECT 'Mini hamburguesas de res' AS Nombre, 20 AS Porciones, 6 AS Inventario, 35000.00 AS Precio,
        'Bandeja de 20 mini hamburguesas con queso cheddar, lechuga, tomate y salsa de la casa.' AS Descripcion, '../assets/images/menu/1.jpg' AS Imagen
    UNION ALL SELECT 'Pizza artesanal de pollo BBQ', 8, 10, 14000.00,
        'Pizza familiar de masa delgada con pollo en salsa BBQ, cebolla morada y culantro.', '../assets/images/menu/2.jpg'
    UNION ALL SELECT 'Sándwiches de pollo crujiente', 12, 8, 24000.00,
        'Doce sándwiches de pollo empanizado con ensalada de repollo y aderezo cremoso.', '../assets/images/menu/3.jpg'
    UNION ALL SELECT 'Lomito con ensalada y vegetales', 10, 5, 42000.00,
        'Lomito a la parrilla en tiras con ensalada verde, vegetales salteados y salsa chimichurri.', '../assets/images/menu/4.jpg'
    UNION ALL SELECT 'Donas glaseadas surtidas', 24, 12, 15000.00,
        'Caja de 24 donas con glaseado de chocolate, vainilla y confites de colores.', '../assets/images/menu/5.jpg'
    UNION ALL SELECT 'Pizza margarita', 8, 10, 12500.00,
        'Pizza familiar con salsa de tomate, mozzarella fresca, albahaca y aceite de oliva.', '../assets/images/menu/6.jpg'
) X
WHERE NOT EXISTS (SELECT 1 FROM tmenu);

-- ===================================================================
-- Seguridad: consultar el hash de la contrasena para verificarlo en PHP.
-- Se usa en el cambio de contrasena (password_verify de la contrasena actual).
-- ===================================================================
DROP PROCEDURE IF EXISTS spConsultarContrasennaUsuario;

DELIMITER ;;
CREATE PROCEDURE spConsultarContrasennaUsuario(
	pConsecutivo	int
)
BEGIN

	SELECT	Contrasenna
	FROM	tusuario
	WHERE	Consecutivo = pConsecutivo;

END ;;
DELIMITER ;
