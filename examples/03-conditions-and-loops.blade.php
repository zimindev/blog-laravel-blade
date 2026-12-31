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
