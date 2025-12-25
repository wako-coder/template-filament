<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CustomDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.dashboard';
    protected ?string $maxContentWidth = 'full';

    public function getTitle(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return '';
    }

    protected static ?string $navigationLabel = 'Custom Navigation Label';

    protected function getViewData(): array
    {
        return [
            'salesData' => $this->getSalesData()
        ];
    }

    public function getSalesData(): array
    {
        // Replace this with your actual data fetching logic
        return [
            'analyticsSalesThisMonth' => [
                'series' => [
                    [
                        'name' => 'Sales',
                        'data' => [
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                        ],
                    ],
                ],
            ],
             'analyticsSalesOverview' => [
                'series' => [
                    [
                        'name' => 'Sales',
                        'data' => [
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                             rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                             rand(100, 800),
                            rand(100, 800),
                        ],
                    ],
                     [
                        'name' => 'Profit',
                        'data' => [
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                             rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                            rand(100, 800),
                             rand(100, 800),
                            rand(100, 800),
                        ],
                    ],
                ],
            ],
        ];
    }
}