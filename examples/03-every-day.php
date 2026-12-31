<?php

$posts->map(fn ($post) => $post->title);
$posts->filter(fn ($post) => $post->is_published);
$posts->reject(fn ($post) => $post->is_draft);
$posts->pluck('title', 'id');        // [id => title]
$posts->keyBy('slug');               // quick access: $posts['hello']
$posts->sortBy('title');
$posts->first(fn ($post) => $post->views > 100);
$posts->contains('slug', 'hello');
$posts->isEmpty();
