# Laravel Collections: The Most Useful Methods 🧺

![Laravel Collections: The Most Useful Methods](cover.png)

> Laravel collections with live examples: map, filter, groupBy, keyBy, sum, partition, higher order messages and lazy collections.

📖 Read on the blog: [blog.zimin.dev/laravel-collections-methods-examples](https://blog.zimin.dev/laravel-collections-methods-examples/)

▶️ Live demo: [zimindev.github.io/blog-laravel-collections](https://zimindev.github.io/blog-laravel-collections/)

Hi, friends! A collection is an array that was taught good manners: methods are written one after another and read from left to right. Everything that Eloquent returns with `get()` is a collection.

```php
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
```

## Create

```php
collect([1, 2, 3]);
Post::all();                                 // Eloquent returns a collection
collect(range(1, 5))->map(fn ($n) => $n ** 2);
str('a,b,c')->explode(',');
```

## Every day

```php
$posts->map(fn ($post) => $post->title);
$posts->filter(fn ($post) => $post->is_published);
$posts->reject(fn ($post) => $post->is_draft);
$posts->pluck('title', 'id');        // [id => title]
$posts->keyBy('slug');               // quick access: $posts['hello']
$posts->sortBy('title');
$posts->first(fn ($post) => $post->views > 100);
$posts->contains('slug', 'hello');
$posts->isEmpty();
```

Collections do not change themselves but return a new one. The exceptions are a few methods such as `push`, `transform` and `forget`.

## Group and cut

```php
$posts->groupBy(fn ($post) => $post->created_at->format('Y-m')); // an archive by months
$photos->chunk(3);                   // rows of three
$numbers->sum();
$orders->countBy('status');          // ['new' => 5, 'done' => 12]
$names->combine($prices);
$tags->flatten()->unique()->values();
```

After `filter` and `sortBy` the old keys stay. Before JSON add `values()`, otherwise an object will arrive in JavaScript instead of an array.

## A short form

```php
$users->map->name;                   // the same as map(fn ($u) => $u->name)
$users->each->notify(new Reminder());
$orders->sum->total();
```

## when and tap

```php
$list = collect($products)
    ->when($onlyCheap, fn ($items) => $items->where('price', '<', 100))
    ->tap(fn ($items) => logger("Left: {$items->count()}"))
    ->values();
```

For debugging put `->dump()` in the middle of a chain: it shows the state and does not break anything.

## In the database or in PHP

```php
Order::all()->where('status', 'new')->count();   // loads the whole table
Order::where('status', 'new')->count();          // the database will count it
```

The difference is in one place: everything **before** `get()` is done by the database, everything **after** it by PHP. Filter and sum large tables in the database.

## A lot of data

```php
User::lazy()->each(function (User $user) {
    // the records come in portions of a thousand
});

LazyCollection::make(function () {
    $file = fopen('big.csv', 'r');
    while ($row = fgetcsv($file, escape: '')) {
        yield $row;
    }
})->skip(1)->take(100)->each(…);
```

`LazyCollection` keeps in memory only what is needed right now.

## Your own method

```php
Collection::macro('toOptions', function () {
    return $this->map(fn ($item) => ['value' => $item->id, 'label' => $item->name])->values();
});

$cities->toOptions();
```

Put the macro into the `boot` method of a provider.

Read more: [Collections in the Laravel documentation](https://laravel.com/docs/13.x/collections).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-create.php](examples/02-create.php)
- [03-every-day.php](examples/03-every-day.php)
- [04-group-and-cut.php](examples/04-group-and-cut.php)
- [05-a-short-form.php](examples/05-a-short-form.php)
- [06-when-and-tap.php](examples/06-when-and-tap.php)
- [07-in-the-database-or-in-php.php](examples/07-in-the-database-or-in-php.php)
- [08-a-lot-of-data.php](examples/08-a-lot-of-data.php)
- [09-your-own-method.php](examples/09-your-own-method.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
