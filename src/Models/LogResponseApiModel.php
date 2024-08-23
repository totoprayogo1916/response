<?php

namespace Esoftdream\Api\Models;

use CodeIgniter\Model;

class LogResponseApiModel extends Model
{
    protected $table                  = 'log_response_api';
    protected $primaryKey             = 'response_api_id';
    protected $useAutoIncrement       = true;
    protected $returnType             = 'object';
    protected $useSoftDeletes         = false;
    protected $protectFields          = false;
    protected $allowedFields          = [];
    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'response_api_created_datetime';
    protected $updatedField  = 'response_api_updated_datetime';
    // protected $deletedField  = 'deleted_at';
}
