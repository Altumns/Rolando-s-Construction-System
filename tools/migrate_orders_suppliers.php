<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/bootstrap.php';
orders_ensure_schema();
suppliers_ensure_schema();
echo "Orders + suppliers tables are ready (CREATE IF NOT EXISTS). Existing data was not modified.\n";
