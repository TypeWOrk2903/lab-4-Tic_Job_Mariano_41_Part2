<?php

namespace Backend\App\Drivers;

use Backend\database\DriverBrand;
use Backend\database\DriverModel;
use Backend\database\ModelVehicle;
use Backend\database\Vehicle;
use Backend\support\Session;

/**
 * Driver
 * Classe do Motorista
 * @Job Mariano
 * Projecto de sistema de caronas
 */
class Driver
{
    private DriverModel $driverModel;

    public function __construct()
    {
        $this->driverModel = new DriverModel();
    }
    private function view(string $template, array $data = []): void
    {
        // Usa diretamente a constante CONF_VIEW_WEB que foi declarada via define()
        // Se o PHP reclamar que não existe, usamos o BASE_DIR para garantir o caminho absoluto
        $basePath = BASE_DIR . '/frontend/adm/viewdriver';

        // Monta o caminho exato do ficheiro PHP da View
        $viewPath = $basePath . '/' . ltrim($template, '/') . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "<h1>Erro de Sistema</h1><p>A View não foi encontrada no caminho: <strong>{$viewPath}</strong></p>";
            return;
        }

        extract($data, EXTR_SKIP);
        require $viewPath;
    }

    private function isLoggedIn(): bool
    {
        $s = new Session();
        return $s->isLoggedIn();
    }
    public function index(): void
    {
        $s = new Session();

        $userId = $s->get("user_id");

        // Buscar dados dinâmicos do motorista
        $driverData = $this->driverModel->findDriverById($userId);
        // Dados para o dashboard
        $data = [
            "pageTitle"       => "CARPOOL Angola — Painel do Motorista",
            "driver"          => $driverData,
            "upcomingRide"    => $this->driverModel->getUpcomingRide($userId),
            "monthlyEarnings" => $this->driverModel->getMonthlyEarnings($userId),
            "totalTrips"      => $this->driverModel->getTotalTrips($userId),
            "avgRating"       => $this->driverModel->getAverageRating($userId),
            "recentRides"     => $this->driverModel->getRecentRides($userId, 4),
            "IsLoggedIn"      => true
        ];

        $this->view("homedriver", $data);
    }
    /**
     * ====================== O MEU CARRO ======================
     * Página de gestão do veículo do motorista
     */
  public function Mycar(): void
{
    // 1. Authentication Check
    if (!$this->isLoggedIn()) {
        redirect('login');
        return;
    }

    $userId = $_SESSION['user_id'];

 
    $newVehicle = new Vehicle();
    $newVehicle->bootstrap($_POST); // Preenche o objeto com o formulário
    
    // Salva ou atualiza no banco de dados
    if ($this->driverModel->saveDriverVehicle($userId, $newVehicle)) {
        // Redireciona para limpar o POST e atualizar a página
        redirect('motorista/meucarro'); 
        return;
    }
    // 3. Fetch Data for the View (Get)
    $driveBrand = new DriverBrand();
    $models = new ModelVehicle();

    $data = [
        "pageTitle"          => "CARPOOL - O Meu Carro",
        "isLoggedIn"         => true, // Fixed casing
        "driver"             => $this->driverModel->findDriverById($userId),
        "vehicle"            => $this->driverModel->getDriverVehicle($userId),
        "brand"              => $driveBrand->getAll(),
        "brand_name"=> (new  Vehicle())->queryb("SELECT brand_id,(SELECT `name` from vehicle_brands)as brand_name from vehicles where user_id=$userId "),
        "model_name"=>(new  Vehicle())->queryb("SELECT model_id,(SELECT `name` from vehicle_models)as model_name from vehicles where user_id=$userId "),
        "model"              => $models->getAll(),
        "maintenanceHistory" => $this->driverModel->getVehicleMaintenanceHistory($userId)
    ];

    // 4. Render View
    $this->view("myCar", $data);
}
}
