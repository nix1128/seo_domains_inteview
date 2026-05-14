<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DashboardService
{
    public function getDomains()
    {
        $api1 = Http::get(
            config('services.api1.url') . '/domains')->json();

        $api2 = Http::get(config('services.api2.url') . '/domains')->json();

        $api1 = collect($api1)->map(function ($domain) {

            $domain['network'] = 1;

            return $domain;
        });

        $api2 = collect($api2)->map(function ($domain) {

            $domain['network'] = 2;

            return $domain;
        });

        return $api1->merge($api2);
    }

    public function sendContent(
        $network,
        $payload
    ) {
        $baseUrl = $network == 1
            ? config('services.api1.url')
            : config('services.api2.url');

        return Http::post(
            $baseUrl . '/content',
            $payload
        );
    }
}