-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: bd_service
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `bd_service`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `bd_service` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `bd_service`;

--
-- Table structure for table `area`
--

DROP TABLE IF EXISTS `area`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `area` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `area`
--

LOCK TABLES `area` WRITE;
/*!40000 ALTER TABLE `area` DISABLE KEYS */;
INSERT INTO `area` VALUES (1,'Legal'),(2,'Contabilidad'),(3,'Secretaria'),(4,'Sistemas'),(5,'Bienes y servicios'),(6,'Gerencia'),(7,'Recursos humanos'),(8,'Almacenes');
/*!40000 ALTER TABLE `area` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departamento`
--

DROP TABLE IF EXISTS `departamento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departamento` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'llave primaria',
  `nombre` varchar(50) DEFAULT NULL COMMENT 'nombre del departamento',
  `sigla` varchar(50) DEFAULT 'NULL' COMMENT 'abreviación del departamento ',
  `observaciones` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci COMMENT='tabla de departamentos de Bolivia';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departamento`
--

LOCK TABLES `departamento` WRITE;
/*!40000 ALTER TABLE `departamento` DISABLE KEYS */;
INSERT INTO `departamento` VALUES (1,'LA PAZ','CH',NULL),(2,'CHUQUISACA','LP',NULL),(3,'COCHABAMBA','CBBA',NULL),(4,'ORURO','OR',NULL),(5,'POTOSI','PT',NULL),(6,'TARIJA','TJ',NULL),(7,'SANTA CRUZ','SC',NULL),(8,'BENI','BN',NULL),(9,'PANDO','PD',NULL),(10,'EXTRANJEROS','EXT','Documentos para personas extrangeras '),(11,'SIN DATOS','s/d','sin dato');
/*!40000 ALTER TABLE `departamento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paso`
--

DROP TABLE IF EXISTS `paso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `paso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prioridad` int(2) NOT NULL DEFAULT 0,
  `nombre` varchar(255) NOT NULL,
  `plazo` varchar(20) NOT NULL,
  `id_tramite` int(11) NOT NULL COMMENT 'llave primaria de la tabla',
  `id_area` int(11) NOT NULL,
  `requisito` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idtramite` (`id_tramite`),
  KEY `id_area` (`id_area`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='tabla de pasos necesarios para realizar un tramite';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paso`
--

LOCK TABLES `paso` WRITE;
/*!40000 ALTER TABLE `paso` DISABLE KEYS */;
INSERT INTO `paso` VALUES (3,1,'Paso 1 para iniciar la solicitud','Inmediato',7,1,''),(4,2,'Paso para resolución de contrato','10 dias',7,1,''),(5,1,'Paso para aplicacion de descuento a cuota mensual','2 dias',8,1,''),(6,1,'Paso para recepción de cartas','Inmediato',11,1,''),(7,1,'Paso para cesion de derecho','15 dias',9,1,''),(8,1,'Paso para certificado de cancelación total','1 dia',18,1,''),(9,1,'Paso para entrega de contrato y adendas','2 dias',19,1,''),(10,2,'Paso para entrega de contrato y adendas','10 dias',19,1,''),(11,3,'presentar fotocopia de carnet de identidad','1 dia',19,3,''),(12,2,'Paso presentar carnet de identidad','1 dia',8,3,'3 fotocopias a colores'),(13,3,'Paso presentar comprobantes','1 dia',8,2,'3 fotocopias a colores');
/*!40000 ALTER TABLE `paso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `requisito`
--

DROP TABLE IF EXISTS `requisito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `requisito` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'llave primaria',
  `detalle` varchar(255) NOT NULL,
  `cantidad` int(11) NOT NULL,
`tipo` varchar(255) NOT NULL DEFAULT '',
  `observaciones` varchar(255) NOT NULL DEFAULT '',
  `id_tramite` int(11) DEFAULT NULL COMMENT 'llave primaria de la tabla',
  PRIMARY KEY (`id`),
  KEY `id_tramite` (`id_tramite`) USING BTREE,
  CONSTRAINT `FK__tramite` FOREIGN KEY (`id_tramite`) REFERENCES `tramite` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='tabla de requisitos de los tramites';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisito`
--

LOCK TABLES `requisito` WRITE;
/*!40000 ALTER TABLE `requisito` DISABLE KEYS */;
INSERT INTO `requisito` VALUES (2,'Requisito para sellado de contrato',2,'original','Entregar fotocopia de ci y carta de solicitud de sellado',13),(3,'Requisitos para cesion de derecho',5,'original','Fotocopia de carnet de ambas partes, solicitud por escrito, pago administrativo, croquis de domicilio y fotocopia de luz',9),(4,'Requisitos para entregar un contrato',1,'original','Fotocopia de CI, Carta de solicitud de entrega de contrato',10),(5,'Requisito para cambio de fecha permanente',3,'original','Se necesita fotocopia de carnet, formulario llenado con azul indicando la fecha de cambio, pago administrativo de 100 bs',14),(6,'Requisito para reprogramación de plan de pagos',3,'original','Fotocopia de ci, formulario de solicitud y pago si corresponde',16),(7,'Requisitos para certificado de cancelación total',3,'original','Carta de solicitud, fotocopia de carnet',18);
/*!40000 ALTER TABLE `requisito` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seguimiento`
--

DROP TABLE IF EXISTS `seguimiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seguimiento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date DEFAULT NULL,
  `id_paso` int(11) DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'PENDIENTE',
  `id_tramite` int(11) DEFAULT NULL COMMENT 'llave primaria de la tabla',
  `id_usuario` int(11) DEFAULT NULL COMMENT 'llave primaria',
  `id_solicitud` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idpaso` (`id_paso`),
  KEY `idtramite` (`id_tramite`),
  KEY `idusuario` (`id_usuario`),
  KEY `id_solicitud` (`id_solicitud`),
  CONSTRAINT `FK3_seguimiento_tramite` FOREIGN KEY (`id_tramite`) REFERENCES `tramite` (`id`),
  CONSTRAINT `FK_seguimiento_pasos` FOREIGN KEY (`id_paso`) REFERENCES `paso` (`id`),
  CONSTRAINT `FK_seguimiento_solicitud` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitud` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `FK_seguimiento_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='tabla de seguimiento de los tramites realizados';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seguimiento`
--

LOCK TABLES `seguimiento` WRITE;
/*!40000 ALTER TABLE `seguimiento` DISABLE KEYS */;
INSERT INTO `seguimiento` VALUES (25,'2022-12-09',3,'FINALIZADO',7,29,14),(26,'2022-12-09',4,'CANCELADO',7,29,14),(28,'2022-12-09',3,'FINALIZADO',7,31,15),(29,'2022-12-09',4,'CANCELADO',7,31,15),(31,'2022-12-09',3,'CANCELADO',7,23,16),(32,'2022-12-09',4,'CANCELADO',7,23,16),(34,'2022-12-09',3,'FINALIZADO',7,36,17),(35,'2022-12-09',4,'FINALIZADO',7,36,17),(37,'2022-12-09',3,'FINALIZADO',7,33,18),(38,'2022-12-09',4,'FINALIZADO',7,33,18),(39,'2022-12-09',5,'CANCELADO',7,33,18),(40,'2022-12-09',6,'CANCELADO',10,33,18),(44,'0000-00-00',3,'PENDIENTE',10,26,19),(45,'0000-00-00',4,'PENDIENTE',7,26,19),(46,'2022-12-09',5,'CANCELADO',8,26,19),(47,'0000-00-00',6,'PENDIENTE',11,26,19),(51,'2022-12-09',3,'FINALIZADO',10,27,20),(52,'0000-00-00',4,'PENDIENTE',7,27,20),(53,'0000-00-00',5,'PENDIENTE',8,27,20),(54,'0000-00-00',6,'PENDIENTE',11,27,20),(58,'2022-12-09',3,'FINALIZADO',10,36,21),(59,'0000-00-00',4,'PENDIENTE',7,36,21),(60,'0000-00-00',5,'PENDIENTE',8,36,21),(61,'2022-12-09',6,'FINALIZADO',11,36,21),(62,'0000-00-00',7,'PENDIENTE',9,36,21),(65,'0000-00-00',3,'PENDIENTE',10,30,22),(66,'0000-00-00',4,'PENDIENTE',7,30,22),(67,'0000-00-00',5,'PENDIENTE',8,30,22),(68,'0000-00-00',6,'PENDIENTE',11,30,22),(69,'0000-00-00',7,'PENDIENTE',9,30,22),(70,'2022-12-09',8,'FINALIZADO',18,30,22),(72,'0000-00-00',3,'PENDIENTE',10,37,23),(73,'0000-00-00',4,'PENDIENTE',7,37,23),(74,'0000-00-00',5,'PENDIENTE',8,37,23),(75,'0000-00-00',6,'PENDIENTE',11,37,23),(76,'0000-00-00',7,'PENDIENTE',9,37,23),(77,'2022-12-09',8,'CANCELADO',18,37,23),(78,'2022-12-09',9,'FINALIZADO',19,37,23),(79,'0000-00-00',3,'PENDIENTE',7,36,24),(80,'0000-00-00',4,'PENDIENTE',7,36,24),(81,'0000-00-00',5,'PENDIENTE',8,36,24),(82,'0000-00-00',12,'PENDIENTE',8,36,24),(83,'0000-00-00',13,'PENDIENTE',8,36,24),(84,'0000-00-00',7,'PENDIENTE',9,36,24),(85,'0000-00-00',6,'PENDIENTE',11,36,24),(86,'0000-00-00',8,'PENDIENTE',18,36,24),(87,'0000-00-00',9,'PENDIENTE',19,36,24),(88,'0000-00-00',10,'PENDIENTE',19,36,24),(89,'0000-00-00',11,'PENDIENTE',19,36,24);
/*!40000 ALTER TABLE `seguimiento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitud`
--

DROP TABLE IF EXISTS `solicitud`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `solicitud` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'llave primaria de la tabla',
  `id_tramite` int(11) DEFAULT NULL COMMENT 'llave primaria de la tabla',
  `fecha` date DEFAULT NULL,
  `descripcion` text DEFAULT NULL COMMENT 'descripción del trabajo',
  `observacion` text DEFAULT NULL COMMENT 'observaciones del cliente al dejar el equipo',
  `cliente` int(11) DEFAULT NULL COMMENT 'llave primaria',
  PRIMARY KEY (`id`),
  KEY `fk_tramite` (`id_tramite`),
  KEY `cliente` (`cliente`),
  CONSTRAINT `FK2_solicitud_usuario` FOREIGN KEY (`cliente`) REFERENCES `usuario` (`id`),
  CONSTRAINT `FK_solicitud_tramite` FOREIGN KEY (`id_tramite`) REFERENCES `tramite` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='tabla de solicitudes de tramite';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitud`
--

LOCK TABLES `solicitud` WRITE;
/*!40000 ALTER TABLE `solicitud` DISABLE KEYS */;
INSERT INTO `solicitud` VALUES (14,8,'2022-12-09','Para presentar cambio de titular','alguna observacion',29),(15,9,'2022-12-09','Solicitud uno','ninguna',31),(16,7,'2022-12-09','Apertura de cuenta','presenta documentos para apertura de cuenta',23),(17,9,'2022-12-09','solicitud de factura','el cliente solicita emision de factura',36),(18,10,'2022-12-09','Solicita contrato','deja los requisitos para la entrega del contrato',33),(19,14,'2022-12-09','Solicita un cambio de fecha permanente','deja los requisitos para un cambio de fecha',26),(20,9,'2022-12-09','Solicita una cesión de derecho','presenta todos los requisitos para una cesión de derecho',27),(21,9,'2022-12-09','Solicita una cesión de derecho','presenta todos los requisitos para una cesión de derecho',36),(22,18,'2022-12-09','solicita su certificado de cancelacion total','se presenta en oficinas para solicitar su certificado',30),(23,19,'2022-12-09','Solicita contrato y su adenda','presenta su solicitud',37),(24,19,'2022-12-09','Para presentar a la junta de vecinos','alguna observacion',36);
/*!40000 ALTER TABLE `solicitud` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `solicitud_after_insert` AFTER INSERT ON `solicitud` FOR EACH ROW BEGIN
	INSERT INTO seguimiento (id_paso, id_tramite,id_usuario,id_solicitud) SELECT paso.id, paso.id_tramite, NEW.cliente, NEW.id FROM paso;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `tramite`
--

DROP TABLE IF EXISTS `tramite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tramite` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'llave primaria de la tabla',
  `nombre` varchar(100) DEFAULT NULL COMMENT 'nombre del tipo de trabajo',
  `sigla` varchar(20) DEFAULT NULL COMMENT 'sigla del tipo de trabajo',
  `descripcion` text DEFAULT NULL COMMENT 'descripción del tipo de trabajo',
  `estado` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci COMMENT='tabla de datos del tramite';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tramite`
--

LOCK TABLES `tramite` WRITE;
/*!40000 ALTER TABLE `tramite` DISABLE KEYS */;
INSERT INTO `tramite` VALUES (7,'Resolución de contrato','RC','El contrato tiene clausulas las cuales al no ser\r\ncumplidas terminan en resolución de contrato, este proceso se realiza una vez\r\nal mes después de informar al titular para que pueda pasar por oficinas y\r\ntratar de dar una solución a su caso.','Activo'),(8,'Aplicación de descuentos a cuotas mensuales','ADCM','Cuando se realiza una venta del producto se generan\r\ndescuentos en base a los años que se escoge de crédito y se aplican al momento\r\nde generar el contrato.','Activo'),(9,'Cesión de derecho','CD','Se llama así al cambio de nombre del titular del\r\nproducto el cual es un trámite legal y administrativo para que el contrato se\r\nmodifique con los cambios del nuevo titular.','Activo'),(10,'Entrega de contrato','EC','Tramite para entrega de contrato','Activo'),(11,'Recepción de cartas','RECA','<span><span>Se recepciona distintos tipos de cartas en la empresa, estos son\r\n  analizados dependiendo el tipo de carta que dejen los clientes y se deriva al\r\n  área correspondiente para poder dar una respuesta formal al cliente, ya sea\r\n  que cuente o no con un producto en la empresa.\r\n  \r\n </span>\r\n</span>','Activo'),(12,'Reimpresión de recibos','Rere','Cuando se realiza cualquier proceso contable en banco\r\no en cajas de la empresa el cliente puede solicitar en cualquier momento un\r\nrecibo reimpreso para su control ya sea por perdida o porque no le entregaron\r\nanteriormente.','Activo'),(13,'Sellado de contrato','SC','Una vez se genera la venta el cliente pasa a atención\r\nal cliente para el sellado del contrato, al solicitar el contrato se imprimen\r\nlas copias correspondientes y se registra en sistema para el control de la\r\ndocumentación que se entrega al cliente.','Activo'),(14,'Cambio de fecha permanente','CFP','Cuando el cliente genera su contrato escoge entre\r\nfechas del 1 al 15 de mes para tener su fecha fija de plan de pagos, en caso de\r\nque el cliente quiera cambiar lo puede realizar y de acuerdo a los requisitos\r\npuede cambiar la fecha de pago de sus mensualidades.','Activo'),(15,'Cambio de plan de pagos','CPP','Al igual que el cambio de fecha se genera un plan de\r\npagos que varía en el tiempo del crédito que puede ser desde 1 a 5 años y el\r\ncliente puede cambiar el tiempo de plazo dependiendo sus necesidades a futuro,\r\npuede ampliar o reducir el tiempo en el que terminara de pagar el producto.','Activo'),(16,'Reprogramación de plan de pagos','RPP','Se realiza cuando el cliente no se encuentra en\r\nposibilidades de pagar las cuotas mensuales de esa forma entra su caso al\r\ncomité de crédito para analizar los motivos por los cuales no está pagando con\r\nnormalidad su producto','Activo'),(17,'Modificación de datos','MD','Se puede modificar los datos del cliente después de\r\ngenerar el contrato ya sean de dirección o números de referencia para que se\r\ntenga actualizado la información del cliente en todo tiempo.','Activo'),(18,'Certificado de cancelación total','CCT','Una vez el cliente cancelo la totalidad del producto\r\npuede solicitar un certificado de cancelación total la cual es emitida por la\r\nempresa, el asesor legal es quien se encarga de elaborar el certificado y\r\ngestionar las firmas para posteriormente entregar al titular.','Activo'),(19,'Solicitud de contratos y adendas','SCA','<span>\r\n <span><span>\r\n  \r\n  Es cuando existe alguna modificación en las cláusulas del contrato\r\n  inicial.\r\n  \r\n </span>\r\n</span></span>','Activo');
/*!40000 ALTER TABLE `tramite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tramitefinalizado`
--

DROP TABLE IF EXISTS `tramitefinalizado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tramitefinalizado` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_solicitud` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `observaciones` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_solicitud` (`id_solicitud`),
  CONSTRAINT `fk_finalizado_solicitud` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitud` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tramitefinalizado`
--

LOCK TABLES `tramitefinalizado` WRITE;
/*!40000 ALTER TABLE `tramitefinalizado` DISABLE KEYS */;
/*!40000 ALTER TABLE `tramitefinalizado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'llave primaria',
  `role` varchar(50) NOT NULL COMMENT 'Rol del usuario dentro el sistema de información',
  `nombre` varchar(50) DEFAULT NULL COMMENT 'nombre del empleado',
  `paterno` varchar(50) DEFAULT NULL COMMENT 'apellido paterno del empleado',
  `materno` varchar(50) DEFAULT NULL COMMENT 'apellido materno del empleado',
  `ci` varchar(50) DEFAULT NULL COMMENT 'cedula de identidad del empleado',
  `id_ci_departamento` int(11) DEFAULT NULL COMMENT 'llave primaria',
  `foto` varchar(50) DEFAULT NULL COMMENT 'foto del usuario',
  `grado_academico` varchar(50) DEFAULT NULL COMMENT 'ultimo grado academico del empleado',
  `grupo_sanguineo` varchar(50) DEFAULT NULL COMMENT 'tipo de sangre',
  `email` varchar(50) DEFAULT NULL COMMENT 'correo electronico del empleado \n',
  `telefono` varchar(15) DEFAULT NULL COMMENT 'numero teléfonico del empleado\n',
  `usuario` varchar(50) NOT NULL COMMENT 'usuario que tendra el empleado para ingresar al sistema',
  `password` varchar(255) NOT NULL COMMENT 'contrase?a que tendra el usuario para ingresar al sistema',
  `direccion` varchar(255) DEFAULT NULL COMMENT 'dirección del empleado',
  `observaciones` varchar(255) DEFAULT NULL COMMENT 'observaicones que se tengan del empleado',
  PRIMARY KEY (`id`),
  KEY `fk_ci_departamento` (`id_ci_departamento`),
  CONSTRAINT `fk_ci_departamento` FOREIGN KEY (`id_ci_departamento`) REFERENCES `departamento` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci COMMENT='tabla de usuarios del sistema';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (20,'ROLE_ADMIN','ADMIN','ADMIN','ADMIN','1234578958',1,'1669854153.jpeg','LICENCIATURA',NULL,'ADMIN@gmail.com','22485969','admin','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','admin',NULL),(23,'ROLE_CLIENTE','Pedro','Gomez','Antelo','986532',1,'1669854052.jpeg','LICENCIATURA',NULL,'tecnico1@aiis.com','70648655','tecnico1','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle murillo nº 125',NULL),(24,'ROLE_CLIENTE','Ruth','Pacheco','Pedraza','478521',2,'1591281015.png','LICENCIATURA',NULL,'tecnico2@aiis.com','78969696','tecnico2','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle 6 de agostos Nº 2538',NULL),(25,'ROLE_CLIENTE','Erick','Nogales','Bellido','47836396',2,'1591281238.jpeg','MAESTRIA',NULL,'Rservicios@aiis.com','70422454','rservicios','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','Pedro Salazar Nº 8673',NULL),(26,'ROLE_CLIENTE','Estafani','Añez','Rodriguez','48969348',2,'1591281934.jpeg',NULL,NULL,'eañez@yz.com','2539585','eañez@yz.com','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle 20 de calacoto',NULL),(27,'ROLE_CLIENTE','Maria Fernanda','Estrada','Pardo','7989693',2,'desconocido.png',NULL,NULL,'mfestrada@casaideas.com','24252928','mfestrada','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle 28 Nº 78',NULL),(28,'ROLE_CLIENTE','Rafael','Pedraza','Andrade','6639825',2,'1591282769.jpeg',NULL,NULL,'rpedraza@totto.com','2796536','rpedraza','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle 9, nº596. chasquipampa','casa la direccion'),(29,'ROLE_CLIENTE','Angela','Peñaranda','Loza','7899458',2,'desconocido.png','LICENCIATURA',NULL,'tecnico3@aiis.com','70625684','tecnico3','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW',NULL,NULL),(30,'ROLE_CLIENTE','Fernando','Siñani','Siñani','12345678',10,'1595258372.jpeg','MAESTRIA',NULL,'sinani@hotmail.com','23154254','sinani','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','bajo san antonio','ninguna'),(31,'ROLE_CLIENTE','Pedro','antezana','antezana','87654321',5,'1595258518.jpeg',NULL,NULL,'antezana@yz.com','9786868','antezana','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle 1 de irpavi',NULL),(32,'ROLE_CLIENTE','jjj','dkJDKWkd','dWDWQqkdjoeiuifad','1234567890',1,'desconocido.png','BACHILLER',NULL,'bellido@gmil.com','98987392','jighfggj@gmail','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','830749372493','jfefiuhefhfiue'),(33,'ROLE_CLIENTE','arturo','antezana','antezana','0987654321',7,'1666289607.png',NULL,NULL,'aantezana@gmail.com','0987654','aantezana','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','calle 23 seguencoma','ninguna'),(35,'ROLE_CLIENTE','al','capone',NULL,'4879654654',1,'desconocido.png',NULL,NULL,'asdfasdfasdf@gmail.com','78798798','alcapone','$2y$13$46sD2TGv3JwHjsj6pnALBObxfHkJ9L9ZTXZL60nTdbL9l7l/xuSlW','la paz',NULL),(36,'ROLE_ADMIN','daniel','osinaga','Salas','6099519',1,'desconocido.png','TÉCNICO',NULL,'dosinaga@hotmail.com','2415261','dosinaga','$2y$13$gFib2bH9HZ453JHruVdyIei9zOp5qt7nhyN9r7GyqriW7mKFw6HjW','sopocachi','ninguna'),(37,'ROLE_CLIENTE','fredy','salazar','arteaga','4343123',1,'desconocido.png','MAESTRIA',NULL,'fredy@gmail.com','24152123','fredy','$2y$13$EkzxkeHDcW5syUk88K8iferuSf7SM/Fqr3g5eClNa.CXfZMg3SzFm',NULL,NULL);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-18 15:52:36
