<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function index(
        DashboardService $service
    ) {
        return view(
            'dashboard',
            [
                'domains' => $service->getDomains()
            ]
        );
    }

    public function send(
        Request $request,
        DashboardService $service
    ) {
        $request->validate([
            'domains' => 'required|array',
            'title' => 'required',
            'content' => 'required'
        ]);

        $results = [];

    foreach ($request->domains as $domainData) {

       [$network, $domainId, $domainName] = explode( '|', $domainData);

         $response = $service->sendContent(
          $network,
        [
            'domain_id' => $domainId,
            'user_id' => 1,
            'title' => $request->title,
            'content' => $request->content
        ]
    );

    $results[] = [
        'domain_id' => $domainId,
        'domain_name' => $domainName,
        'network' => $network,
        'success' => $response->successful(),
        'response' => $response->json()
    ];
}

        return redirect('/')
            ->with('results', $results);
    }
}