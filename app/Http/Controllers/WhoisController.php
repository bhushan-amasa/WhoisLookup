<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhoisController extends Controller
{
    public function lookup(Request $request)
    {
        $domainsInput = $request->input('domain');
        $type = $request->input('type');

        if (empty($domainsInput)) {
            return response()->json(['error' => 'Domain name is required.'], 400);
        }

        $domains = array_map('trim', explode(',', $domainsInput));
        $results = [];

        foreach ($domains as $domain) {
            try {
                $response = Http::withOptions(['verify' => false])
                    ->get('https://www.whoisxmlapi.com/whoisserver/WhoisService', [
                        'apiKey' => env('WHOIS_API_KEY'),
                        'domainName' => $domain,
                        'outputFormat' => 'JSON',
                    ]);

                $data = $response->json()['WhoisRecord'] ?? [];

                if ($type === 'domain') {
                    $results[$domain] = [
                        'Domain Name' => $data['domainName'] ?? '-',
                        'Registrar Name' => $data['registrarName'] ?? '-',
                        'Registration Date' => $this->formatDate($data['createdDate'] ?? '-'),
                        'Expiration Date' => $this->formatDate($data['expiresDate'] ?? '-'),
                        'Estimated Domain Age' => $this->formatDomainAge($data['estimatedDomainAge'] ?? '-'),
                        'Hostnames' => $this->formatHostnames($data['nameServers']['hostNames'] ?? []),
                    ];
                } elseif ($type === 'contact') {
                    $results[$domain] = [
                        'Registrant Name' => $data['registrant']['name'] ?? '-',
                        'Technical Contact Name' => $data['technicalContact']['name'] ?? '-',
                        'Administrative Contact Name' => $data['administrativeContact']['name'] ?? '-',
                        'Contact Email' => $data['contactEmail'] ?? '-',
                    ];
                } else {
                    $results[$domain] = ['error' => 'Invalid type requested'];
                }

            } catch (\Exception $e) {
                $results[$domain] = ['error' => 'Failed to fetch data'];
            }
        }

        return response()->json($results);
    }

    private function formatDate($date)
    {
        // Remove timestamp part like T05:00:00+0000
        if (strpos($date, 'T') !== false) {
            $date = explode('T', $date)[0];
        }
        return $date === '-' ? '-' : $date;
    }

    private function formatDomainAge($days)
    {
        if (!is_numeric($days)) return '-';
        $years = floor($days / 365);
        $remainingDays = $days % 365;

        return $years > 0
            ? "{$years} years, {$remainingDays} days"
            : "{$days} days";
    }

    private function formatHostnames($hostnames)
    {
        if (empty($hostnames)) {
            return '-';
        }

        $hosts = implode(', ', $hostnames);
        return strlen($hosts) > 25 ? substr($hosts, 0, 25) . '...' : $hosts;
    }
}
