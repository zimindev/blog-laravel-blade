# Laravel Blade: Variables, Conditions, Loops and Layouts 🎨

![Laravel Blade: Variables, Conditions, Loops and Layouts](cover.png)

> Blade syntax with live examples: safe output, if and foreach, the loop variable, class and checked directives, layouts and forms.

📖 Read on the blog: [blog.zimin.dev/laravel-blade-templates-directives](https://blog.zimin.dev/laravel-blade-templates-directives/)

▶️ Live demo: [zimindev.github.io/blog-laravel-blade](https://zimindev.github.io/blog-laravel-blade/)

Hi, friends! Blade is ordinary HTML with small additions. It turns into plain PHP and is remembered in a cache, so it costs nothing in speed. Change the template and press **Run**.

```php
<?php
use Illuminate\Support\Facades\Route;

blade('orders', <<<'BLADE'
<style>
  li { padding: 8px 12px; margin: 6px 0; border-radius: 8px; background: #f6f8fa; }
  .paid { background: #dafbe1; }
  .last { border-bottom: 3px solid #1f6feb; }
</style>

<h2>Orders: {{ count($orders) }}</h2>
<ul>
  @forelse ($orders as $order)
    <li @class(['paid' => $order['paid'], 'last' => $loop->last])>
      {{ $loop->iteration }}. {{ $order['client'] }}: {{ $order['sum'] }} UAH
      @if ($order['paid']) ✅ @else ⏳ @endif
    </li>
  @empty
    <li>No orders yet</li>
  @endforelse
</ul>
BLADE);

Route::get('/orders', fn () => view('orders', ['orders' => [
    ['client' => 'Olena', 'sum' => 240, 'paid' => true],
    ['client' => '<script>alert(1)</script>', 'sum' => 95, 'paid' => false],
    ['client' => 'Max', 'sum' => 410, 'paid' => true],
]]));

echo visit('/orders', quiet: true)->getContent();
```

## Output

```blade
{{ $name }}              <!-- escaped, always use this -->
{{ $user->city ?? '—' }}
{!! $html !!}            <!-- as is: only for HTML that you made yourself -->
{{-- a comment that will not get into the page --}}
@{{ name }}              <!-- leave the braces for Vue or Alpine -->
```

Look at the second order: a script came instead of a name, and Blade showed it as text.

## Conditions and loops

```blade
@if ($posts->isEmpty())
  <p>Nothing yet</p>
@elseif ($posts->count() === 1)
  <p>One article</p>
@else
  <p>{{ $posts->count() }} articles</p>
@endif

@auth <a href="{{ route('profile') }}">Profile</a> @endauth
@guest <a href="{{ route('login') }}">Log in</a> @endguest

@foreach ($posts as $post)
  <h2>{{ $post->title }}</h2>
@endforeach
```

The `$loop` variable knows everything about a loop: `first`, `last`, `iteration`, `even`, `remaining`, and `parent` for nested ones.

## Attributes

```blade
<a @class(['link', 'is-active' => request()->routeIs('posts.*')])>Blog</a>
<input type="checkbox" name="news" @checked(old('news'))>
<option value="uk" @selected($language === 'uk')>Українська</option>
<button @disabled($errors->isNotEmpty())>Save</button>
```

## A form

```blade
<form method="post" action="{{ route('posts.update', $post) }}">
  @csrf
  @method('PUT')

  <label for="title">Title</label>
  <input id="title" name="title" value="{{ old('title', $post->title) }}">
  @error('title') <p class="error">{{ $message }}</p> @enderror

  <button>Save</button>
</form>
```

Without `@csrf` the form will be answered with 419. `old()` returns what the visitor typed if the validation did not pass.

## A layout

`resources/views/components/layout.blade.php`:

```blade
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <title>{{ $title ?? config('app.name') }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
  <main>{{ $slot }}</main>
</body>
</html>
```

`resources/views/posts/index.blade.php`:

```blade
<x-layout title="Blog">
  <h1>Blog</h1>
</x-layout>
```

In older projects you will see `@extends`, `@section` and `@yield`. They work too, but components are clearer.

## Data for JavaScript

```blade
<script>const cart = {{ Js::from($cart) }};</script>
```

`Js::from` escapes quotes and tags correctly, unlike `{!! json_encode() !!}`.

## Do not do this

- A query to the database inside a template: `@foreach (Post::all() as …)`.
- `{!! $comment !!}` with a visitor's text.
- Calculations longer than one line: prepare them in the controller or the model.

Read more: [Blade in the Laravel documentation](https://laravel.com/docs/13.x/blade).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-output.blade.php](examples/02-output.blade.php)
- [03-conditions-and-loops.blade.php](examples/03-conditions-and-loops.blade.php)
- [04-attributes.blade.php](examples/04-attributes.blade.php)
- [05-a-form.blade.php](examples/05-a-form.blade.php)
- [06-a-layout.blade.php](examples/06-a-layout.blade.php)
- [07-a-layout.blade.php](examples/07-a-layout.blade.php)
- [08-data-for-javascript.blade.php](examples/08-data-for-javascript.blade.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
