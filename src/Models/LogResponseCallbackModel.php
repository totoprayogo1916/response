<?php

namespace Esoftdream\Api\Models;

use CodeIgniter\Model;

class LogResponseCallbackModel extends Model
{
    protected $table                  = 'log_response_callback';
    protected $primaryKey             = 'response_callback_id';
    protected $useAutoIncrement       = true;
    protected $returnType             = 'object';
    protected $useSoftDeletes         = false;
    protected $protectFields          = false;
    protected $allowedFields          = [];
    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'response_callback_created_datetime';
    protected $updatedField  = 'response_callback_updated_datetime';
    // protected $deletedField  = 'deleted_at';
}
