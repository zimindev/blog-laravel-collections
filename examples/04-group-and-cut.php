<?php

$posts->groupBy(fn ($post) => $post->created_at->format('Y-m')); // an archive by months
$photos->chunk(3);                   // rows of three
$numbers->sum();
$orders->countBy('status');          // ['new' => 5, 'done' => 12]
$names->combine($prices);
$tags->flatten()->unique()->values();
