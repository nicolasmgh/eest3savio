<?php

class DAL
{
    private $user;
    private $pass;
    private $host;
    private $db;

    public function __construct()
    {
        $config = parse_ini_file('C:\Apache24\htdocs\config\eest3savio.ini');
        $this->user = $config['user'];
        $this->pass = $config['password'];
        $this->host = $config['host'];
        $this->db = $config['db'];
    }

    public function conectar(): mysqli
    {
        $conexion = mysqli_connect($this->host, $this->user, $this->password, $this->db) or
            die("ERROR: no se pudo conectar a la base de datos.");

        return $conexion;
    }
}
