<?php

namespace App\Services;

class ShortenlinkService{

    function addParamToUrl($url, $paramKey, $paramValue) {

        $parsedUrl = parse_url($url);
        parse_str($parsedUrl['query'] ?? '', $queryParams);

        $queryParams[$paramKey] = $paramValue;
        $newQueryString = http_build_query($queryParams);

        return (isset($parsedUrl['scheme']) && isset($parsedUrl['host']) ? $parsedUrl['scheme'] . "://" . $parsedUrl['host'] : '') . $parsedUrl['path'] . '?' . $newQueryString;

    }
}