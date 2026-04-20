<?php

namespace App\Repositories\PaymentGateway;

use App\Models\GVCGL\Gateway;

class GatewayRepository
{
    public function getGateWayActive($conditions)
    {
        $res = Gateway::where('gateway_active', config('generate.gateway.active'));

        if(!empty($conditions)){
            foreach ($conditions as $condition) {
                $col      = $condition[0];
                $operator = $condition[1];
                $value    = $condition[2];
                $res->where($col, $operator, $value);
            }
        }

        return $res->orderBy('gateway_order')->get();
    }

    public function findGatewayByKey($key)
    {
        return Gateway::where('gateway_key', $key)->first();
    }

    public function getGateWayActiveV2($conditions, array $customSort = [])
    {
        $res = Gateway::where('gateway_active', config('generate.gateway.active'));

        if (!empty($conditions)) {
            foreach ($conditions as $condition) {
                $col      = $condition[0];
                $operator = $condition[1];
                $value    = $condition[2];
                $op = strtolower(trim((string)$operator));
                if ($op === 'in') {
                    $res->whereIn($col, (array)$value);
                    continue;
                }
                if ($op === 'not in' || $op === 'notin') {
                    $res->whereNotIn($col, (array)$value);
                    continue;
                }

                $res->where($col, $operator, $value);
            }
        }

        $map = [];
        if (!empty($customSort)) {
            $isAssoc = array_keys($customSort) !== range(0, count($customSort) - 1);
            if ($isAssoc) {
                foreach ($customSort as $k => $v) {
                    $map[(string)$k] = (int)$v;
                }
            } else {
                foreach ($customSort as $item) {
                    if (is_array($item) && isset($item['gateway_key']) && isset($item['sort'])) {
                        $map[(string)$item['gateway_key']] = (int)$item['sort'];
                    }
                }
            }
        }

        if (!empty($map)) {
            $cases    = [];
            $bindings = [];
            foreach ($map as $gk => $idx) {
                $cases[]    = 'WHEN ? THEN ?';
                $bindings[] = $gk;
                $bindings[] = $idx;
            }
            $caseSql = 'CASE gateway_key ' . implode(' ', $cases) . ' ELSE gateway_order END';
            $res->orderByRaw($caseSql, $bindings)->orderBy('gateway_order');
        } else {
            $res->orderBy('gateway_order');
        }

        return $res->get();
    }
}
