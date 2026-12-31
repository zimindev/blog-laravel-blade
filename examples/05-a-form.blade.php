<form method="post" action="{{ route('posts.update', $post) }}">
  @csrf
  @method('PUT')

  <label for="title">Title</label>
  <input id="title" name="title" value="{{ old('title', $post->title) }}">
  @error('title') <p class="error">{{ $message }}</p> @enderror

  <button>Save</button>
</form>
