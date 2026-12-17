<?php

declare(strict_types=1);

namespace Backend\database;

use Backend\support\Model;

/**
 * DriverModel — Gerencia dados específicos dos Condutores
 */
class location extends Model
{
    protected $table = 'citys';
    public function getLocationName(int $id): string {
        $sql = "SELECT city_name, province FROM citys WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $location = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($location) {
            // Retorna no formato: "Luanda (Luanda)" ou apenas a Cidade
            return htmlspecialchars($location['city_name']);
        }

        return "Localização Desconhecida";
    }
}