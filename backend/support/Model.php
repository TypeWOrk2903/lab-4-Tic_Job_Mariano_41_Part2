<?php

namespace Backend\support;

use PDO;
use PDOException;
use InvalidArgumentException;

abstract class Model extends Connection
{
    /**
     * @var PDO
     */
    protected $db;
    
    private ?int $id = null;
    
    /**
     * @var string O nome da tabela no banco de dados (ex: 'users', 'rides')
     */
    protected $table = '';
    
    /** Dados do registro atual (nome da coluna => valor). */
    protected array $data = [];
    
    /** Última mensagem de erro de operação. */
    protected ?string $fail = null;
    
    /**
     * Colunas protegidas: jamais são enviadas no INSERT/UPDATE automático.
     * Os models filhos podem sobrescrever ou ampliar este array.
     */
    protected array $safe = ['id'];

    public function __construct()
    {
        // Obtém a instância única e otimizada da conexão
        $this->db = Connection::getInstance();
    }

    /**
     * Executa uma query SQL customizada com Prepared Statements de forma segura.
     * ATENÇÃO: O chamador é responsável por NÃO concatenar input do usuário na string $sql.
     */
    protected function buscar(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Procura e retorna todos os registros da tabela.
     */
    public function getAll(): array
    {
        $table = $this->validateIdentifier($this->table);
        $stmt = $this->db->prepare("SELECT * FROM {$table}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Procura um registro específico pelo seu ID.
     */
    public function find(int $id): array|false|null
    {
        $table = $this->validateIdentifier($this->table);
        $stmt = $this->db->prepare("SELECT * FROM {$table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Insere ou atualiza um registro dinamicamente no banco de dados.
     * 
     * @return bool Retorna true se salvo com sucesso, false caso contrário
     */
    public function save(): bool
    {
        if (empty($this->table)) {
            $this->fail = 'A propriedade $table não foi definida no model ' . static::class . '.';
            return false;
        }

        if ($this->id === null) {
            $newId = $this->create($this->table, $this->data);
            if ($newId !== null) {
                $this->id = $newId;
                return true;
            }
            return false;
        }

        // CORREÇÃO: Chamada ajustada para corresponder à assinatura do método update(int $id, array $data)
        return $this->update($this->id, $this->data);
    }

    /**
     * INSERT INTO `$table` (colunas…) VALUES (:placeholders…)
     *
     * @param string $table  Nome da tabela.
     * @param array  $data   Array associativo [coluna => valor].
     * @return int|null      ID inserido ou null em caso de falha.
     */
    protected function create(string $table, array $data): ?int
    {
        $data = $this->filterSafe($data);

        if (empty($data)) {
            $this->fail = 'Nenhum dado fornecido para INSERT.';
            return null;
        }

        $table = $this->validateIdentifier($table);
        
        $columns = [];
        $params = [];
        
        // Validação rigorosa de cada nome de coluna antes da interpolação
        foreach ($data as $key => $value) {
            $safeKey = $this->validateIdentifier($key);
            $columns[] = $safeKey;
            $params[":{$safeKey}"] = $value;
        }

        $columnsStr = implode(', ', $columns);
        $placeholders = implode(', ', array_keys($params));
        $sql = "INSERT INTO {$table} ({$columnsStr}) VALUES ({$placeholders})";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return (int) $this->db->lastInsertId();
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return null;
        }
    }

    /**
     * Define o id do registro (usado pelo save() para decidir UPDATE).
     */
    public function setId(int $id): static
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Atualiza um registro existente dinamicamente baseado no ID.
     * 
     * @param int $id ID do registro a ser atualizado
     * @param array $data Array associativo com os novos dados
     * @return bool True se alterou algo, False caso contrário
     */
    public function update(int $id, array $data): bool
    {
        $data = $this->filterSafe($data);
        
        if (empty($data)) {
            return true; // Nada para atualizar, considerado sucesso
        }

        $table = $this->validateIdentifier($this->table);
        $fields = [];
        $params = [];

        // Validação rigorosa de cada nome de coluna antes da interpolação
        foreach ($data as $key => $value) {
            $safeKey = $this->validateIdentifier($key);
            $fields[] = "{$safeKey} = :{$safeKey}";
            $params[":{$safeKey}"] = $value;
        }

        $params[':id_filter'] = $id;
        $fieldsStr = implode(', ', $fields);
        $sql = "UPDATE {$table} SET {$fieldsStr} WHERE id = :id_filter";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return false;
        }
    }

    /**
     * Elimina um registro pelo ID.
     */
    public function delete(int $id): bool
    {
        $table = $this->validateIdentifier($this->table);
        $stmt = $this->db->prepare("DELETE FROM {$table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Remove as colunas listadas em $this->safe do array de dados.
     */
    private function filterSafe(array $data): array
    {
        return array_diff_key($data, array_flip($this->safe));
    }

    /**
     * Valida se um identificador (tabela ou coluna) contém apenas caracteres seguros.
     * Previne SQL Injection em nomes de tabelas e colunas.
     * 
     * @throws InvalidArgumentException Se o identificador for inválido.
     */
    private function validateIdentifier(string $identifier): string
    {
        // Permite apenas letras, números e underscore. 
        // Isso bloqueia caracteres como ';', '--', ' ', etc.
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $identifier)) {
            throw new InvalidArgumentException("Nome de identificador de banco de dados inválido: '{$identifier}'");
        }
        return $identifier;
    }
}