<?php

collect([1, 2, 3]);
Post::all();                                 // Eloquent returns a collection
collect(range(1, 5))->map(fn ($n) => $n ** 2);
str('a,b,c')->explode(',');
