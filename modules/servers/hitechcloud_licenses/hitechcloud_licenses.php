<?php

/**
 * HiTechCloud Software licences — WHMCS provisioning module (hitechcloud_licenses).
 *
 * Resells HiTechCloud Software licences through the User API. Requires the core addon
 * (modules/addons/hitechcloud, repository hitechcloud-whmcs-core): it holds the API client,
 * the encrypted token, logging, product import and the daily sync.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

const HITECHCLOUD_LICENSES_CORE_MISSING = 'HiTechCloud core addon is not installed: install hitechcloud-whmcs-core into modules/addons/hitechcloud first.';

function hitechcloud_licenses_core(): ?\HiTechCloud\Reseller\Whmcs\ServerModule
{
    static $module = null;
    if ($module === null) {
        $bootstrap = (defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 3)) . '/modules/addons/hitechcloud/bootstrap.php';
        if (!is_file($bootstrap)) {
            return null;
        }
        require_once $bootstrap;
        require_once __DIR__ . '/lib/LicensesGroup.php';
        $module = hitechcloud_reseller_server_module(new \HiTechCloud\Reseller\Group\LicensesGroup());
    }

    return $module;
}

/** @return array<string, mixed> */
function hitechcloud_licenses_MetaData(): array
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->metaData() : ['DisplayName' => 'HiTechCloud Software licences (core missing)', 'APIVersion' => '1.1', 'RequiresServer' => false];
}

/** @return array<string, array<string, mixed>> */
function hitechcloud_licenses_ConfigOptions(): array
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->configOptions() : ['Core' => ['Type' => 'text', 'Description' => HITECHCLOUD_LICENSES_CORE_MISSING]];
}

/**
 * @param array<string, mixed> $params
 * @return array<int|string, string>
 */
function hitechcloud_licenses_ProductLoader(array $params): array
{
    $m = hitechcloud_licenses_core();
    if ($m === null) {
        throw new \RuntimeException(HITECHCLOUD_LICENSES_CORE_MISSING);
    }

    return $m->productLoader($params);
}

/**
 * @param array<string, mixed> $params
 * @return array{success: bool, error?: string}
 */
function hitechcloud_licenses_TestConnection(array $params): array
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->testConnection($params) : ['success' => false, 'error' => HITECHCLOUD_LICENSES_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_CreateAccount(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->create($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_SuspendAccount(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->suspend($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_UnsuspendAccount(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->unsuspend($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_TerminateAccount(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->terminate($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_ChangePackage(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->changePackage($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_Renew(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->renew($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, string>
 */
function hitechcloud_licenses_AdminServicesTabFields(array $params): array
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->adminServicesTabFields($params) : ['HiTechCloud' => HITECHCLOUD_LICENSES_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_AdminServicesTabFieldsSave(array $params): void
{
    $m = hitechcloud_licenses_core();
    if ($m !== null) {
        $m->adminServicesTabFieldsSave($params);
    }
}

/** @return array<string, string> */
function hitechcloud_licenses_AdminCustomButtonArray(): array
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->adminButtons() : [];
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_syncnow(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->syncNow($params) : HITECHCLOUD_LICENSES_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_licenses_ClientArea(array $params): array
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->clientArea($params) : ['templatefile' => 'templates/clientarea', 'vars' => ['hc_error' => HITECHCLOUD_LICENSES_CORE_MISSING, 'hc_actions' => [], 'hc_sections' => [], 'hc_result' => null]];
}

/** @param array<string, mixed> $params */
function hitechcloud_licenses_action_license_key(array $params): string
{
    $m = hitechcloud_licenses_core();

    return $m !== null ? $m->runAction($params, 'license_key')->whmcs() : HITECHCLOUD_LICENSES_CORE_MISSING;
}

