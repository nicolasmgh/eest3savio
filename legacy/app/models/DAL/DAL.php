<?php

/**
 * Data Access Layer (DAL) - Clase base abstracta
 * 
 * Proporciona la funcionalidad común para acceso a base de datos
 * usando PDO con prepared statements para prevenir SQL injection.
 * 
 * Todas las clases DAL específicas (UsuarioDAL, NoticiaDAL, etc.)
 * deben extender esta clase e implementar el método doLoad().
 * 
 * @abstract
 * @package EEST3\Models\DAL
 * @author EEST N°3 Eva Perón
 */
abstract class DAL
{
    /** @var string Usuario de la base de datos */
    private string $user;
    
    /** @var string Contraseña de la base de datos */
    private string $pass;
    
    /** @var string Host del servidor de base de datos */
    private string $host;
    
    /** @var string Nombre de la base de datos */
    private string $db;
    
    /** @var PDO|null Instancia de conexión PDO (singleton por instancia) */
    private ?PDO $pdo = null;

    /**
     * Constructor - Carga la configuración desde db.ini
     * 
     * @throws Exception Si no se puede leer el archivo de configuración
     */
    public function __construct()
    {
        $config = parse_ini_file(__DIR__ . '/../../config/db.ini');
        $this->user = $config['user'];
        $this->pass = $config['password'];
        $this->host = $config['host'];
        $this->db = $config['db'];
    }

    /**
     * Establece o reutiliza la conexión a la base de datos
     * 
     * Implementa un patrón singleton por instancia para evitar
     * múltiples conexiones innecesarias.
     * 
     * @return PDO Instancia de conexión PDO
     * @throws PDOException Si falla la conexión (capturado internamente)
     */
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
     * Ejecuta una consulta que modifica datos (INSERT, UPDATE, DELETE)
     * 
     * @param string $query Consulta SQL con placeholders (:nombre, :id, etc)
     * @param array $params Array asociativo de parámetros ['nombre' => 'valor']
     * @return bool True si la ejecución fue exitosa
     * 
     * @example
     * $this->execute(
     *     "INSERT INTO usuarios (nombre) VALUES (:nombre)",
     *     ['nombre' => 'Juan']
     * );
     */
    protected function execute(string $query, array $params = []): bool
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare($query);
        return $stmt->execute($params);
    }

    /**
     * Obtiene múltiples registros de la base de datos
     * 
     * Ejecuta la consulta y transforma cada fila en un objeto
     * usando el método doLoad() de la clase hija.
     * 
     * @param string $query Consulta SQL con placeholders
     * @param array $params Array asociativo de parámetros
     * @return array Array de objetos del modelo correspondiente
     * 
     * @example
     * return $this->getAll("SELECT * FROM usuarios WHERE activo = :activo", ['activo' => 1]);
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
     * Obtiene un único registro de la base de datos
     * 
     * @param string $query Consulta SQL con placeholders
     * @param array $params Array asociativo de parámetros
     * @return object|null Objeto del modelo o null si no se encontró
     * 
     * @example
     * return $this->getOne("SELECT * FROM usuarios WHERE id = :id", ['id' => 5]);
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
     * Obtiene el ID del último registro insertado
     * 
     * @return int ID del último INSERT
     */
    protected function getLastInsertId(): int
    {
        return (int) $this->conectar()->lastInsertId();
    }

    /**
     * Transforma una fila de la base de datos en un objeto del modelo
     * 
     * Este método abstracto debe ser implementado por cada clase DAL hija.
     * Recibe un array asociativo con los datos de la fila y debe retornar
     * una instancia del modelo correspondiente.
     * 
     * @param array $row Fila de la base de datos (array asociativo)
     * @return object Instancia del modelo (Usuario, Noticia, etc.)
     * 
     * @abstract
     * @example
     * protected function doLoad(array $row): Usuario {
     *     return new Usuario($row['nombre'], $row['email'], $row['id']);
     * }
     */
    abstract protected function doLoad(array $row): object;
}
