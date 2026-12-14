<?php

return [
    'data_inputter' => [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
        ],
        [
            'label' => 'Input & Riwayat',
            'route' => 'inputter.emissions.index',
            'active' => 'inputter.emissions.*',
        ],
    ],

    'esg_officer' => [
        ['label' => 'Dashboard',         'route' => 'dashboard'],
        ['label' => 'Lahan',             'route' => 'esg.lands.index',            'active' => 'esg.lands.*'],
        ['label' => 'Faktor Emisi',      'route' => 'esg.emission-factors.index', 'active' => 'esg.emission-factors.*'],
        ['label' => 'Target Emisi',      'route' => 'esg.targets.index'],
        ['label' => 'Perhitungan Emisi', 'route' => 'esg.calculations.index'],
        ['label' => 'Periode',           'route' => 'esg.periods.index',          'active' => 'esg.periods.*'],
        ['label' => 'Laporan',           'route' => 'esg.reports.index',          'active' => 'esg.reports.*'],
        ['label' => 'Ambang Batas',      'route' => 'esg.thresholds.index'],
        ['label' => 'Laporan CBAM',      'route' => 'esg.cbam.index'],
        ['label' => 'CBAM Compliance',   'route' => 'esg.compliance.index',       'active' => 'esg.compliance.*'],
        ['label' => 'Notifikasi',        'route' => 'esg.notifications.index'],
    ],

    'auditor' => [
        ['label' => 'Dashboard',        'route' => 'dashboard'],
        ['label' => 'Laporan',          'route' => 'auditor.reports.index', 'active' => 'auditor.reports.*'],
        ['label' => 'Tren Efisiensi',   'route' => 'auditor.trends.index'],
        ['label' => 'Penelusuran Data', 'route' => 'auditor.trace.index',   'active' => 'auditor.trace.*'],
        ['label' => 'Audit Trail',      'route' => 'auditor.activity-logs.index', 'active' => 'auditor.activity-logs.*'],
    ],
];