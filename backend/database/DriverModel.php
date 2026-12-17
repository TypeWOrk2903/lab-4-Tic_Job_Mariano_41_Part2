<?php

declare(strict_types=1);

namespace Backend\database;

use Backend\support\Model;
use PDOException;
use InvalidArgumentException;

/**
 * DriverModel — Gerencia dados específicos dos Condutores
 */
class DriverModel extends Model
{
    protected $table = 'users';

    /**
     * Busca todos os dados de um condutor pelo ID
     * Valida se o utilizador realmente tem role = 'driver'
     */
    public function findDriverById(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT * FROM {$this->table} 
                 WHERE id = :id AND role = 'driver' 
                 LIMIT 1"
            );
            $stmt->execute(['id' => $id]);

            $driver = $stmt->fetch();
            if ($driver) {
                unset($driver['password']);
            }

            return $driver ?: null;
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return null;
        }
    }

    /**
     * Próxima viagem agendada do condutor
     */
    public function getUpcomingRide(int $driverId): ?array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT r.*, 
                        o.city_name AS origin_city, 
                        d.city_name AS destination_city 
                 FROM rides r
                 JOIN citys o ON r.origin_id = o.id
                 JOIN citys d ON r.destination_id = d.id
                 WHERE r.driver_id = :driver_id 
                   AND r.status = 'active' 
                   AND r.departure_time > NOW()
                 ORDER BY r.departure_time ASC 
                 LIMIT 1"
            );
            $stmt->execute(['driver_id' => $driverId]);

            return $stmt->fetch() ?: null;
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return null;
        }
    }

    /**
     * Ganhos mensais do condutor
     * 
     * VERSÃO 1 (atual): Calcula baseado em assentos ocupados
     *   → price_per_seat * (total_seats - available_seats)
     * 
     * VERSÃO 2 (recomendada se tiveres tabela bookings):
     *   → JOIN com bookings WHERE status = 'confirmed'
     */
    public function getMonthlyEarnings(int $driverId): float
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT COALESCE(SUM(price_per_seat * (total_seats - available_seats)), 0) AS total 
                 FROM rides 
                 WHERE driver_id = :driver_id 
                   AND status = 'completed' 
                   AND MONTH(departure_time) = MONTH(CURRENT_DATE())
                   AND YEAR(departure_time) = YEAR(CURRENT_DATE())"
            );
            $stmt->execute(['driver_id' => $driverId]);

            $result = $stmt->fetch();
            return (float)($result['total'] ?? 0);
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return 0.0;
        }
    }

    /**
     * Total de viagens realizadas
     */
    public function getTotalTrips(int $driverId): int
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) as total FROM rides 
                 WHERE driver_id = :driver_id AND status = 'completed'"
            );
            $stmt->execute(['driver_id' => $driverId]);

            $result = $stmt->fetch();
            return (int)($result['total'] ?? 0);
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return 0;
        }
    }

    /**
     * Avaliação média do condutor
     */
    public function getAverageRating(int $driverId): float
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT COALESCE(AVG(stars), 0) as avg_rating 
                 FROM reviews 
                 WHERE evaluated_id = :driver_id"
            );
            $stmt->execute(['driver_id' => $driverId]);

            $result = $stmt->fetch();
            return round((float)($result['avg_rating'] ?? 0), 2);
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return 0.0;
        }
    }

    /**
     * Viagens recentes do condutor
     */
    public function getRecentRides(int $driverId, int $limit = 5): array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT r.*, 
                        o.city_name AS origin_city, 
                        d.city_name AS destination_city 
                 FROM rides r
                 JOIN citys o ON r.origin_id = o.id
                 JOIN citys d ON r.destination_id = d.id
                 WHERE r.driver_id = :driver_id 
                 ORDER BY r.departure_time DESC 
                 LIMIT :limit"
            );
            $stmt->bindValue(':driver_id', $driverId, \PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return [];
        }
    }

    /**
     * Busca o veículo ativo do condutor
     */
    public function getDriverVehicle(int $driverId): ?array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT v.*, b.brand_name, m.model_name 
                 FROM vehicles v
                 LEFT JOIN brands b ON v.brand_id = b.id
                 LEFT JOIN models m ON v.model_id = m.id
                 WHERE v.user_id = :driver_id 
                   AND v.status = 'active' 
                 LIMIT 1"
            );
            $stmt->execute(['driver_id' => $driverId]);

            return $stmt->fetch() ?: null;
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return null;
        }
    }

    /**
     * Histórico de manutenção do veículo do condutor
     */
    public function getVehicleMaintenanceHistory(int $driverId, int $limit = 5): array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT vm.*, v.plate 
                 FROM vehicle_maintenance vm
                 JOIN vehicles v ON vm.vehicle_id = v.id
                 WHERE v.user_id = :driver_id 
                 ORDER BY vm.maintenance_date DESC 
                 LIMIT :limit"
            );
            $stmt->bindValue(':driver_id', $driverId, \PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return [];
        }
    }

    /**
     * Salva ou atualiza o veículo de um condutor (Upsert)
     * 
     * @param int   $driverId ID do condutor
     * @param array $vehicle  Dados do veículo ['brand_id', 'model_id', 'plate', 'color']
     * @return bool           true se inseriu/atualizou, false em caso de erro
     */
    public function saveDriverVehicle(int $driverId, array $vehicle): bool
    {
        // 1. Validação dos dados obrigatórios
        $required = ['brand_id', 'model_id', 'plate', 'color'];
        foreach ($required as $field) {
            if (empty($vehicle[$field])) {
                $this->fail = "O campo '{$field}' é obrigatório.";
                return false;
            }
        }

        // 2. Validação da matrícula (formato português: 00-AA-00 ou 00-00-AA)
        $plate = strtoupper(trim($vehicle['plate']));
        if (!preg_match('/^\d{2}-[A-Z]{2}-\d{2}$|^\d{2}-\d{2}-[A-Z]{2}$/', $plate)) {
            $this->fail = 'Formato de matrícula inválido. Use: 00-AA-00 ou 00-00-AA';
            return false;
        }

        // 3. Verificar se o condutor já possui um veículo ativo
        $currentVehicle = $this->getDriverVehicle($driverId);

        try {
            if ($currentVehicle) {
                // Atualiza o veículo existente
                $sql = "UPDATE vehicles 
                        SET brand_id = :brand_id, 
                            model_id = :model_id, 
                            plate = :plate, 
                            color = :color, 
                            status = 'active'
                        WHERE user_id = :driver_id";
            } else {
                // Insere novo veículo
                $sql = "INSERT INTO vehicles (user_id, brand_id, model_id, plate, color, status) 
                        VALUES (:driver_id, :brand_id, :model_id, :plate, :color, 'active')";
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'driver_id' => $driverId,
                'brand_id'  => (int)$vehicle['brand_id'],
                'model_id'  => (int)$vehicle['model_id'],
                'plate'     => $plate,
                'color'     => trim($vehicle['color'])
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            // Captura erro de matrícula duplicada (UNIQUE KEY)
            if ($e->getCode() === '23000') {
                $this->fail = 'Esta matrícula já está registada no sistema.';
            } else {
                $this->fail = $e->getMessage();
            }
            return false;
        }
    }

    /**
     * Cria uma nova viagem/boleia
     * 
     * @param int   $driverId    ID do condutor
     * @param array $rideData    Dados da viagem
     * @return int|false         ID da viagem criada ou false em caso de erro
     */
    public function createRide(int $driverId, array $rideData): int|false
    {
        // Validação dos campos obrigatórios
        $required = ['origin_id', 'destination_id', 'departure_time', 'total_seats', 'price_per_seat'];
        foreach ($required as $field) {
            if (empty($rideData[$field])) {
                $this->fail = "O campo '{$field}' é obrigatório.";
                return false;
            }
        }

        // Validação: origem != destino
        if ((int)$rideData['origin_id'] === (int)$rideData['destination_id']) {
            $this->fail = 'A origem e o destino não podem ser iguais.';
            return false;
        }

        // Validação: data de partida no futuro
        if (strtotime($rideData['departure_time']) <= time()) {
            $this->fail = 'A data de partida deve ser no futuro.';
            return false;
        }

        try {
            $sql = "INSERT INTO rides 
                    (driver_id, vehicle_id, origin_id, destination_id, departure_time, 
                     total_seats, available_seats, price_per_seat, status, notes) 
                    VALUES 
                    (:driver_id, :vehicle_id, :origin_id, :destination_id, :departure_time,
                     :total_seats, :available_seats, :price_per_seat, 'active', :notes)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'driver_id'       => $driverId,
                'vehicle_id'      => $rideData['vehicle_id'] ?? null,
                'origin_id'       => (int)$rideData['origin_id'],
                'destination_id'  => (int)$rideData['destination_id'],
                'departure_time'  => $rideData['departure_time'],
                'total_seats'     => (int)$rideData['total_seats'],
                'available_seats' => (int)$rideData['total_seats'], // Inicialmente todos disponíveis
                'price_per_seat'  => (float)$rideData['price_per_seat'],
                'notes'           => $rideData['notes'] ?? null
            ]);

            return (int)$this->db->lastInsertId();
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return false;
        }
    }

    /**
     * Atualiza o status de uma viagem
     */
    public function updateRideStatus(int $rideId, string $status): bool
    {
        $allowedStatuses = ['active', 'completed', 'cancelled', 'full'];
        if (!in_array($status, $allowedStatuses, true)) {
            $this->fail = "Status inválido. Permitidos: " . implode(', ', $allowedStatuses);
            return false;
        }

        try {
            $stmt = $this->db->prepare(
                "UPDATE rides SET status = :status WHERE id = :ride_id AND driver_id = :driver_id"
            );
            // Nota: driver_id deve ser passado ou obtido da sessão
            $stmt->execute([
                'status'    => $status,
                'ride_id'   => $rideId,
                'driver_id' => $_SESSION['user_id'] ?? 0 // Ajusta conforme a tua lógica de sessão
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            $this->fail = $e->getMessage();
            return false;
        }
    }
}