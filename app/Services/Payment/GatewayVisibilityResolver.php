<?php

namespace App\Services\Payment;

use App\Utils\GatewayKey;

class GatewayVisibilityResolver
{
    /**
     * @param array{
     *   site_id:int,
     *   type:mixed,
     *   browser_name?:string|null,
     *   ip_country?:string|null,
     *   have_insurance?:bool,
     * } $context
     *
     * @return array{
     *   allowed_gateway_keys: array<int,string>,
     *   custom_sort: array<int,array{gateway_key:string,sort:int}>,
     *   addMethodNameDetailAirwallex: bool,
     *   addMethodNameDetailPayPalDirect: bool,
     *   addMethodNameDetailPayPalSmartButtonsCard: bool,
     *   addMethodNameDetailTazapayCard: bool
     * }
     */
    public function resolve(array $context): array
    {
        $siteId = (int)($context['site_id'] ?? 0);
        $type = $context['type'] ?? null;
        $browserName = (string)($context['browser_name'] ?? '');
        $ipCountry = strtoupper((string)($context['ip_country'] ?? ''));
        $haveInsurance = (bool)($context['have_insurance'] ?? false);

        $isApply = ($type == config('generate.type_payment.apply'));

        $allowed = $this->getConfiguredGatewayOrder($siteId, $isApply, $ipCountry, $haveInsurance);

        if (empty($allowed)) {
            $gatewayList = ReturnGatewayList($siteId) ?? [];
            $allowed = $this->normalizeGatewayKeys($gatewayList);
        }

        $excluded = [];

        // Browser rules
        if ($browserName !== 'Apple Safari') {
            $excluded[] = GatewayKey::AIRWALLEX_APPLE_PAY;
            $excluded[] = GatewayKey::ADYEN_APPLE_PAY;
        }

        // finalize list sau khi loại trừ theo rule
        $excluded = array_values(array_unique($excluded));
        $allowed = array_values(array_filter(
            $allowed,
            function ($gk) use ($excluded) {
                return !in_array($gk, $excluded, true);
            }
        ));

        $addMethodNameDetailAirwallex = true;
        $addMethodNameDetailPayPalDirect = true;
        $addMethodNameDetailPayPalSmartButtonsCard = true;
        $addMethodNameDetailTazapayCard = true;
        $addMethodNameDetailWorldPayCard = true;

        $firstGateway = $allowed[0] ?? null;
        if ($firstGateway === GatewayKey::AIRWALLEX) {
            $addMethodNameDetailAirwallex = false;
        } elseif ($firstGateway === GatewayKey::PAYPAL_DIRECT) {
            $addMethodNameDetailPayPalDirect = false;
        } elseif ($firstGateway === GatewayKey::PAYPAL_SMART_BUTTON) {
            $addMethodNameDetailPayPalSmartButtonsCard = false;
        } elseif ($firstGateway === GatewayKey::TAZAPAY_CARD) {
            $addMethodNameDetailTazapayCard = false;
        } elseif ($firstGateway === GatewayKey::WORLDPAY_CARD) {
            $addMethodNameDetailWorldPayCard = false;
        }

        $customSort = [];
        $sortIndex = 1;
        foreach ($allowed as $gk) {
            $customSort[] = [
                'gateway_key' => $gk,
                'sort' => $sortIndex++,
            ];
        }

        return [
            'allowed_gateway_keys' => $allowed,
            'custom_sort' => $customSort,
            'addMethodNameDetailAirwallex' => $addMethodNameDetailAirwallex,
            'addMethodNameDetailPayPalDirect' => $addMethodNameDetailPayPalDirect,
            'addMethodNameDetailPayPalSmartButtonsCard' => $addMethodNameDetailPayPalSmartButtonsCard,
            'addMethodNameDetailTazapayCard' => $addMethodNameDetailTazapayCard,
            'addMethodNameDetailWorldPayCard' => $addMethodNameDetailWorldPayCard,
        ];
    }

    /**
     * @param array<int|string,mixed> $gatewayList
     * @return array<int,string>
     */
    private function normalizeGatewayKeys(array $gatewayList): array
    {
        $keys = [];
        foreach ($gatewayList as $k => $v) {
            if (is_int($k)) {
                if (is_string($v)) {
                    $keys[] = $v;
                }
                continue;
            }

            // associative like GatewayKey::ADYEN => ['environment' => ...]
            if (is_string($k)) {
                $keys[] = $k;
            }
        }

        return array_values(array_unique($keys));
    }

    /**
     *
     * @param int $siteId
     * @param bool $isApply
     * @param string $ipCountry
     * @param bool $haveInsurance
     * @return array<int,string>
     */
    private function getConfiguredGatewayOrder(int $siteId, bool $isApply, string $ipCountry, bool $haveInsurance): array
    {
        $siteConfig = config("site_payment_gateway.$siteId");
        if (!is_array($siteConfig)) {
            $siteConfig = config("site_payment_gateway_normal");
        }

        $key = $isApply ? 'gateway_list_apply' : 'gateway_list_make_payment';
        $modeConfig = $siteConfig[$key] ?? null;
        if (!is_array($modeConfig)) {
            return [];
        }

        // base: default list
        $list = $modeConfig['default'] ?? [];

        // with_country override
        if (
            isset($modeConfig['with_country']) &&
            is_array($modeConfig['with_country']) &&
            !empty($ipCountry)
        ) {
            $withCountry = $modeConfig['with_country'];
            $conditions = $withCountry['condition'] ?? [];
            if (is_array($conditions) && in_array($ipCountry, $conditions, true)) {
                $list = $withCountry['list'] ?? $list;
            }
        }

        if (
            $haveInsurance &&
            isset($modeConfig['have_insurance']) &&
            is_array($modeConfig['have_insurance'])
        ) {
            $haveInsuranceCfg = $modeConfig['have_insurance'];
            if (isset($haveInsuranceCfg['list']) && is_array($haveInsuranceCfg['list'])) {
                $list = $haveInsuranceCfg['list'];
            }
        }

        return array_values(array_unique(array_filter($list, 'is_string')));
    }
}

