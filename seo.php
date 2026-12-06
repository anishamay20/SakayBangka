<?php
function getSeo(string $page): array {
    $seo = [
        'home' => [
            'title' => 'SakayBangka – Passenger Boat Schedules & Routes',
            'desc'  => 'Find updated passenger boat schedules, departure times, routes, and port locations in one place.',
            'h1'    => 'Find Your Next Boat Trip',
            'kw'    => 'passenger boat schedules',
        ],
        'schedule' => [
            'title' => 'Boat Schedule – Departure & Arrival Times | SakayBangka',
            'desc'  => 'Check available passenger boat trips with boat names, departure times, arrival times, and trip status.',
            'h1'    => 'Passenger Boat Schedule',
            'kw'    => 'boat departure times',
        ],
        'routes' => [
            'title' => 'Boat Routes & Destinations | SakayBangka',
            'desc'  => 'Browse available boat routes, departure points, and island destinations to plan your journey.',
            'h1'    => 'Routes and Destinations',
            'kw'    => 'boat routes and destinations',
        ],
        'ports' => [
            'title' => 'Port Locations & Terminal Addresses | SakayBangka',
            'desc'  => 'Find passenger port addresses, terminal locations, and boarding areas with map guidance.',
            'h1'    => 'Port Locations',
            'kw'    => 'port locations',
        ],
        'announcements' => [
            'title' => 'Travel Advisories & Schedule Changes | SakayBangka',
            'desc'  => 'Get important updates on trip cancellations, delays, schedule changes, and travel advisories.',
            'h1'    => 'Announcements',
            'kw'    => 'boat travel advisories',
        ],
    ];
    return $seo[$page] ?? $seo['home'];
}