<?php

Collection::macro('toOptions', function () {
    return $this->map(fn ($item) => ['value' => $item->id, 'label' => $item->name])->values();
});

$cities->toOptions();
