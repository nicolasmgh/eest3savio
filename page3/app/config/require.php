<?php

$root = $_SERVER["DOCUMENT_ROOT"] . "/eest3savio/page3";

require_once("{$root}/app/modules/fechaEspanol.php");

require_once("{$root}/app/models/TipoCuenta.php");
require_once("{$root}/app/models/Usuario.php");
require_once("{$root}/app/models/Curso.php");
require_once("{$root}/app/models/Evento.php");
require_once("{$root}/app/models/Noticia.php");
require_once("{$root}/app/models/Categoria.php");

require_once("{$root}/app/models/DAL/DAL.php");
require_once("{$root}/app/models/DAL/TipoCuentaDAL.php");
require_once("{$root}/app/models/DAL/UsuarioDAL.php");
require_once("{$root}/app/models/DAL/CursoDAL.php");
require_once("{$root}/app/models/DAL/EventoDAL.php");
require_once("{$root}/app/models/DAL/NoticiaDAL.php");
require_once("{$root}/app/models/DAL/CategoriaDAL.php");
