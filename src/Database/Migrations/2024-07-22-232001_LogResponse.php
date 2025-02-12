<?php

namespace Esoftdream\Api\Database\Migrations;

use CodeIgniter\Database\Migration;

class LogResponse extends Migration
{
    public function up()
    {
        // response api
        $this->forge->addField([
            '`response_api_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT',
            '`response_api_type` varchar(100) NOT NULL',
            '`response_api_curl` mediumtext',
            '`response_api_endpoint` mediumtext',
            '`response_api_header` mediumtext CHARACTER SET utf8mb4',
            '`response_api_param` mediumtext',
            '`response_api_http_method` mediumtext',
            '`response_api_http_code` mediumtext',
            '`response_api_result` mediumtext',
            '`response_api_db_table` mediumtext',
            '`response_api_db_table_field` mediumtext',
            '`response_api_db_table_field_value` mediumtext',
            '`response_api_db_trans` varchar(250) DEFAULT NULL',
            '`response_api_script_path` mediumtext',
            '`response_api_script_fetch_class` mediumtext',
            '`response_api_script_fetch_method` mediumtext',
            '`response_api_script_line` mediumtext',
            '`response_api_resend_response_api_id` bigint UNSIGNED DEFAULT NULL',
            '`response_api_created_datetime` datetime DEFAULT NULL',
            '`response_api_updated_datetime` datetime DEFAULT NULL',
        ]);
        $this->forge->addPrimaryKey('response_api_id');
        $this->forge->createTable('log_response_api', true);

        // response callback
        $this->forge->addField([
            '`response_callback_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT',
            '`response_callback_type` varchar(100) NOT NULL',
            '`response_callback_header` text NOT NULL',
            '`response_callback_param` text',
            '`response_callback_http_method` mediumtext NOT NULL',
            '`response_callback_http_code` mediumtext NOT NULL',
            '`response_callback_result` text',
            '`response_callback_created_datetime` datetime DEFAULT NULL',
            '`response_callback_updated_datetime` datetime DEFAULT NULL',
        ]);
        $this->forge->addPrimaryKey('response_callback_id');
        $this->forge->createTable('log_response_callback', true);
    }

    public function down()
    {
        $this->forge->dropTable('log_response_api', true);
        $this->forge->dropTable('log_response_callback', true);
    }
}
