<?php

declare(strict_types=1);

namespace HiTechCloud\Reseller\Group;

use HiTechCloud\Reseller\Action;
use HiTechCloud\Reseller\ActionResult;
use HiTechCloud\Reseller\ApiClient;
use HiTechCloud\Reseller\ServiceGroup;
use HiTechCloud\Reseller\ServiceMethods;

/**
 * Software licences: cPanel/WHM, DirectAdmin, Plesk, CloudLinux, JetBackup, Imunify360,
 * LiteSpeed, Softaculous, Windows Server, SQL Server, RDS/Exchange SAL, HostBill, WHMCS, VMware,
 * Veeam, Acronis. The licence key is fetched on request only.
 */
final class LicensesGroup extends ServiceGroup
{
    public function slug(): string
    {
        return 'licenses';
    }

    public function title(): array
    {
        return self::t('Bản quyền phần mềm', 'Software licences');
    }

    public function categoryKeywords(): array
    {
        return ['license', 'licence', 'bản quyền', 'cpanel', 'directadmin', 'plesk', 'cloudlinux', 'windows', 'microsoft', 'softaculous', 'litespeed', 'imunify', 'jetbackup', 'veeam', 'acronis', 'vmware'];
    }

    public function actions(): array
    {
        return [
            new Action('license_key', self::t('Hiện mã bản quyền', 'Show licence key'), [['GET /service/@id/openproviderlicenses/key'], ['GET /service/@id/licensing/details']],
                static function (ApiClient $api, int $id, array $in, ServiceMethods $m): ActionResult {
                    $res = $m->has('GET', '/service/@id/openproviderlicenses/key')
                        ? $api->get('/service/' . $id . '/openproviderlicenses/key')
                        : $api->get('/service/' . $id . '/licensing/details');
                    $key = $res['key'] ?? $res['license_key'] ?? ($res['license']['key'] ?? ($res['details']['license_key'] ?? null));

                    return is_scalar($key) && (string) $key !== ''
                        ? ActionResult::ok('licence key', ['license_key' => (string) $key])
                        : ActionResult::fail('the platform did not return a licence key for this service');
                }),
        ];
    }

    public function overview(ApiClient $api, int $serviceId, ServiceMethods $methods): array
    {
        $data = parent::overview($api, $serviceId, $methods);
        if ($methods->has('GET', '/service/@id/licensing/status')) {
            $data['license'] = $api->get('/service/' . $serviceId . '/licensing/status');
        } elseif ($methods->has('GET', '/service/@id/openproviderlicenses/details')) {
            $details = $api->get('/service/' . $serviceId . '/openproviderlicenses/details');
            unset($details['key'], $details['license_key']);
            $data['license'] = $details;
        }

        return $data;
    }
}
