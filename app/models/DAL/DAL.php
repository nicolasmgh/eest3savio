<?php

class DAL
{
    private $user;
    private $pass;
    private $host;
    private $db;

    public function __construct()
    {
        $config = parse_ini_file(__DIR__ . '/../../config/db.ini');
        $this->user = $config['user'];
        $this->pass = $config['password'];
        $this->host = $config['host'];
        $this->db = $config['db'];
    }

    public function conectar(): mysqli
    {
        $conexion = mysqli_connect($this->host, $this->user, $this->pass, $this->db) or
            die("ERROR: no se pudo conectar a la base de datos.");

        return $conexion;
    }
}
