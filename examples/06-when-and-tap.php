<?php

$list = collect($products)
    ->when($onlyCheap, fn ($items) => $items->where('price', '<', 100))
    ->tap(fn ($items) => logger("Left: {$items->count()}"))
    ->values();
