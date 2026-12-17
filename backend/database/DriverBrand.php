<?php

declare(strict_types=1);

namespace Backend\database;

use Backend\support\Model;

/**
 * DriverModel — Gerencia dados específicos dos Condutores
 */
class DriverBrand extends Model
{
    protected $table = 'vehicle_brands';
}