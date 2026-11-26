<?php
/**
 * app/middleware/RoleMiddleware.php
 * Purpose: named guards used at the top of protected public pages.
 * The checks run on the server before any page content is produced.
 */

function require_customer(): void
{
    require_role('customer');
}

function require_pharmacist(): void
{
    require_role('pharmacist');
}
