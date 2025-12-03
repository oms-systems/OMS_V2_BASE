<?php

function hasAccess(string $page): bool
{
    $db = \Config\Database::connect();
    $cache = \Config\Services::cache();

    $userId = session()->get('user_id');
    $roleId = session()->get('user_role');
    $userRoleId = session()->get('role_id');

    $cacheKey = "access_{$userId}_{$page}";
    $cached = $cache->get($cacheKey);

    if ($cached !== null) {
        return $cached;
    }

    // Super Admin full access
    if ($userRoleId == 0) {
        $cache->save($cacheKey, true, 600); // cache for 5 minutes
        return true;
    }

    // User-specific override
    $override = $db->table('user_overrides')
        ->where('user_id', $userId)
        ->where('page_slug', $page)
        ->get()
        ->getRow();

    if ($override) {
        $result = (bool) $override->allow;
        $cache->save($cacheKey, $result, 600);
        return $result;
    }

    // Role-based access
    $perm = $db->table('role_permissions')
        ->where('role_id', $roleId)
        ->where('page_slug', $page)
        ->get()
        ->getRow();

    if (!$perm) {
        log_message('notice', 'Access denied for page: ' . $page . ' to user: ' . $userId . ' on ' . date('Y-m-d H:i:s'));
    }

    $result = $perm !== null;
    $cache->save($cacheKey, $result, 600); // Cache result for 5 minutes

    return $result;
}


function hasGroupAccess(string $group): bool
{
    $db = \Config\Database::connect();

    $userId = session()->get('user_id');
    // $roleId = session()->get('user_role');
    $userRoleId = session()->get('role_id');

    log_message('debug', "Checking group access: {$group} for user {$userId} with role {$userRoleId}");

    // Super Admin bypass
    if ($userRoleId == 0) {
        log_message('debug', "Super Admin bypass for {$userId}");

        return true;
    }

    // Check for user-specific override
    $override = $db->table('user_overrides')
        ->where('user_id', $userId)
        ->where('page_slug', $group) // Here, page_slug = group name
        ->get()
        ->getRow();

    if ($override) {
        log_message('debug', "Override found: allow = {$override->allow}");

        $result = (bool) $override->allow;
        return $result;
    }

    log_message('debug', "Checking group access role permission: {$group} for user {$userId} with role {$userRoleId}");


    // Check role-based group access
    $perm = $db->table('role_permissions')
        ->where('role_id', $userRoleId) // =>Manager
        ->where('page_slug', $group) // Again: treat page_slug as the group/module name
        ->get()
        ->getRow();


    // log_message('debug', "Checking group access role perm: {$perm}");

    if (!$perm) {
        log_message('notice', 'Group access denied: ' . $group . ' for user: ' . $userId . ' on ' . date('Y-m-d H:i:s'));
    } else {
        log_message('debug', "Role permission found for group {$group}");
    }

    $result = $perm !== null;
    return $result;
}


function hasGroupAccessCache(string $group): bool
{
    $db = \Config\Database::connect();
    $cache = \Config\Services::cache();

    $userId = session()->get('user_id');
    // $roleId = session()->get('user_role');
    $userRoleId = session()->get('role_id');

    log_message('debug', "Checking group access: {$group} for user {$userId} with role {$userRoleId}");


    $cacheKey = "access_group_{$userId}_{$group}";
    $cached = $cache->get($cacheKey);
    if ($cached !== null) {
        log_message('debug', "return {$cached}");

        return $cached;
    }

    // Super Admin bypass
    if ($userRoleId == 0) {
        log_message('debug', "Super Admin bypass for {$userId}");

        $cache->save($cacheKey, true, 600);
        return true;
    }

    // Check for user-specific override
    $override = $db->table('user_overrides')
        ->where('user_id', $userId)
        ->where('page_slug', $group) // Here, page_slug = group name
        ->get()
        ->getRow();

    if ($override) {
        log_message('debug', "Override found: allow = {$override->allow}");

        $result = (bool) $override->allow;
        $cache->save($cacheKey, $result, 600);
        return $result;
    }

    log_message('debug', "Checking group access role permission: {$group} for user {$userId} with role {$userRoleId}");


    // Check role-based group access
    $perm = $db->table('role_permissions')
        ->where('role_id', $userRoleId) // =>Manager
        ->where('page_slug', $group) // Again: treat page_slug as the group/module name
        ->get()
        ->getRow();


    // log_message('debug', "Checking group access role perm: {$perm}");

    if (!$perm) {
        log_message('notice', 'Group access denied: ' . $group . ' for user: ' . $userId . ' on ' . date('Y-m-d H:i:s'));
    } else {
        log_message('debug', "Role permission found for group {$group}");
    }

    $result = $perm !== null;
    $cache->save($cacheKey, $result, 600);
    return $result;
}
