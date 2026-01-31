<?php

abstract class DAL
{
    private string $user;
    private string $pass;
    private string $host;
    private string $db;
    private ?PDO $pdo = null;

    public function __construct()
    {
        $config = parse_ini_file(__DIR__ . '/../../config/db.ini');
        $this->user = $config['user'];
        $this->pass = $config['password'];
        $this->host = $config['host'];
        $this->db = $config['db'];
    }

    protected function conectar(): PDO
    {
        // Reutiliza la conexión si ya existe
        if ($this->pdo === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos.");
            }
        }
        return $this->pdo;
    }

    /**
     * Ejecuta un query con parámetros (INSERT, UPDATE, DELETE)
     * @param string $query Query con placeholders (:nombre, :id, etc)
     * @param array $params Array asociativo ['nombre' => 'valor', 'id' => 5]
     */
    protected function execute(string $query, array $params = []): bool
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare($query);
        return $stmt->execute($params);
    }

    /**
     * Obtiene múltiples registros
     * @param string $query Query con placeholders
     * @param array $params Parámetros
     * @return array Array de objetos cargados con doLoad()
     */
    protected function getAll(string $query, array $params = []): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);

        $registros = [];
        while ($fila = $stmt->fetch()) {
            $registros[] = $this->doLoad($fila);
        }

        return $registros;
    }

    /**
     * Obtiene un solo registro
     * @param string $query Query con placeholders
     * @param array $params Parámetros
     * @return object|null Objeto cargado con doLoad() o null
     */
    protected function getOne(string $query, array $params = []): ?object
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $fila = $stmt->fetch();

        return $fila ? $this->doLoad($fila) : null;
    }

    /**
     * Obtiene el ID del último insert
     */
    protected function getLastInsertId(): int
    {
        return (int) $this->conectar()->lastInsertId();
    }

    /**
     * Convierte una fila de BD a objeto del modelo
     * Cada DAL hijo debe implementar este método
     */
    abstract protected function doLoad(array $row): object;
}
