<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SalesChartWidget extends ChartWidget
{
    protected ?string $heading = '📈 Évolution du Chiffre d\'Affaires';
    
    protected static ?int $sort = 5;
    
    protected int | string | array $columnSpan = 'full';
    
    protected ?string $maxHeight = '300px';
    
    public ?string $filter = '7days';

    protected function getData(): array
    {
        $data = $this->getSalesData();
        
        return [
            'datasets' => [
                [
                    'label' => 'Ventes (F CFA)',
                    'data' => $data['values'],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $data['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
    
    protected function getFilters(): ?array
    {
        return [
            '7days' => '7 derniers jours',
            '30days' => '30 derniers jours',
            '12months' => '12 derniers mois',
        ];
    }
    
    protected function getSalesData(): array
    {
        return match($this->filter) {
            '30days' => $this->getLast30DaysData(),
            '12months' => $this->getLast12MonthsData(),
            default => $this->getLast7DaysData(),
        };
    }
    
    protected function getLast7DaysData(): array
    {
        $labels = [];
        $values = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->locale('fr')->isoFormat('ddd D MMM');
            
            $sales = Order::whereDate('created_at', $date)
                ->whereNotIn('status', ['cancelled'])
                ->sum('total');
                
            $values[] = (float) $sales;
        }
        
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
    
    protected function getLast30DaysData(): array
    {
        $labels = [];
        $values = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            // Afficher seulement certaines dates pour éviter la surcharge
            if ($i % 3 === 0 || $i === 0) {
                $labels[] = $date->locale('fr')->isoFormat('D MMM');
            } else {
                $labels[] = '';
            }
            
            $sales = Order::whereDate('created_at', $date)
                ->whereNotIn('status', ['cancelled'])
                ->sum('total');
                
            $values[] = (float) $sales;
        }
        
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
    
    protected function getLast12MonthsData(): array
    {
        $labels = [];
        $values = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->locale('fr')->isoFormat('MMM YYYY');
            
            $sales = Order::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->whereNotIn('status', ['cancelled'])
                ->sum('total');
                
            $values[] = (float) $sales;
        }
        
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
    
    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
                'tooltip' => [
                    'enabled' => true,
                    'mode' => 'index',
                    'intersect' => false,
                    'callbacks' => [
                        'label' => 'function(context) {
                            let label = context.dataset.label || "";
                            if (label) {
                                label += ": ";
                            }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat("fr-FR").format(context.parsed.y) + " F CFA";
                            }
                            return label;
                        }',
                    ],
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => 'function(value) {
                            return new Intl.NumberFormat("fr-FR", {
                                notation: "compact",
                                compactDisplay: "short"
                            }).format(value) + " F CFA";
                        }',
                    ],
                ],
            ],
            'interaction' => [
                'mode' => 'nearest',
                'axis' => 'x',
                'intersect' => false,
            ],
        ];
    }
}
