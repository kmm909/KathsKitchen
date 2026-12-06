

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
  PRIMARY KEY (`Consecutivo`)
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
  `Contrasenna` varchar(15) NOT NULL,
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
	pContrasenna		varchar(15),
    pContrasennaActual	varchar(15)
)
BEGIN

	IF(pContrasennaActual = '') THEN
		SET pContrasennaActual = NULL;
	END IF;

	UPDATE 	tusuario
    SET 	Contrasenna = pContrasenna
    WHERE	Consecutivo	= pConsecutivo
		AND Contrasenna = IFNULL(pContrasennaActual,Contrasenna);
        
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
	pIdentificacion 	varchar(20),
	pContrasenna		varchar(15)
)
BEGIN

	SELECT 	U.Consecutivo,Identificacion,Nombre,CorreoElectronico,Estado,ConsecutivoRol,R.NombreRol
	FROM	tusuario U
    INNER JOIN trol R ON U.ConsecutivoRol = R.Consecutivo
	WHERE 	Identificacion = pIdentificacion
		AND Contrasenna = pContrasenna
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
	pContrasenna		varchar(15)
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
