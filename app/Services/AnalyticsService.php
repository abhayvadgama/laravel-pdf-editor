<?php

namespace App\Services;

class AnalyticsService
{
    public function getGa4Id(): string
    {
        return config('analytics.ga4_id', '');
    }

    public function getGtmId(): string
    {
        return config('analytics.gtm_id', '');
    }

    public function getAdsConversionId(): string
    {
        return config('analytics.ads_conversion_id', '');
    }

    public function getAdsConversionLabel(): string
    {
        return config('analytics.ads_conversion_label', '');
    }

    public function buildDataLayer(string $event, array $data = []): string
    {
        $payload = array_merge(['event' => $event], $data);
        return 'dataLayer.push(' . json_encode($payload) . ');';
    }
}
