<?php

$users->map->name;                   // the same as map(fn ($u) => $u->name)
$users->each->notify(new Reminder());
$orders->sum->total();
