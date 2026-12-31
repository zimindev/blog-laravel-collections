<?php
$orders = collect([
    ['client' => 'Olena', 'city' => 'Lviv', 'sum' => 300],
    ['client' => 'Max', 'city' => 'Kyiv', 'sum' => 90],
    ['client' => 'Ira', 'city' => 'Lviv', 'sum' => 450],
    ['client' => 'Olena', 'city' => 'Lviv', 'sum' => 120],
]);

$report = $orders
    ->filter(fn ($order) => $order['sum'] >= 100)
    ->groupBy('client')
    ->map(fn ($group) => $group->sum('sum'))
    ->sortDesc();

echo $report->toJson(), "\n";
echo 'The best client: ', $report->keys()->first(), "\n";
echo 'Cities: ', $orders->pluck('city')->unique()->sort()->join(', ', ' and '), "\n";

[$big, $small] = $orders->partition('sum', '>=', 200);
echo "Big: {$big->count()}, small: {$small->count()}\n";
echo 'Average: ', $orders->avg('sum'), ', median: ', $orders->median('sum'), "\n";
