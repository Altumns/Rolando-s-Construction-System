<?php
// Staff inventory dashboard reuses owner inventory content with staff nav
ob_start();
require __DIR__ . '/../../partials/owner_inventory_content.php';
$html = ob_get_clean();
$html = str_replace('<!-- RCS:OWNER_SIDEBAR -->', '<!-- RCS:STAFF_SIDEBAR -->', $html);
$html = str_replace('Owner Portal', 'Staff Portal', $html);
echo $html;
