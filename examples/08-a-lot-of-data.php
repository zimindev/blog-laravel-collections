<?php

User::lazy()->each(function (User $user) {
    // the records come in portions of a thousand
});

LazyCollection::make(function () {
    $file = fopen('big.csv', 'r');
    while ($row = fgetcsv($file, escape: '')) {
        yield $row;
    }
})->skip(1)->take(100)->each(…);
