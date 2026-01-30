<?php

class DAL
{
    private $user;
    private $pass;
    private $host;
    private $db;

    public function __construct()
    {
        // Ruta relativa segura usando __DIR__
        $config = parse_ini_file(__DIR__ . '/../../config/db.ini');
        $this->user = $config['user'];
        $this->pass = $config['password'];
        $this->host = $config['host'];
        $this->db = $config['db'];
    }

    public function conectar(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en error
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Devuelve arrays asociativos
                PDO::ATTR_EMULATE_PREPARES => false, // Usa sentencias preparadas reales
            ];
            return new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            // En producción no mostrar $e->getMessage() completo al usuario
            die("Error de conexión a la base de datos.");
        }
    }
}
