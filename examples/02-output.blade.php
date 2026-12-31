{{ $name }}              <!-- escaped, always use this -->
{{ $user->city ?? '—' }}
{!! $html !!}            <!-- as is: only for HTML that you made yourself -->
{{-- a comment that will not get into the page --}}
@{{ name }}              <!-- leave the braces for Vue or Alpine -->
