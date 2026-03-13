<x-layout>
  <x-slot:title>{{ $title }}</x-slot>
  @foreach ($posts as $post)
    <article class="py-8 max-w-screen-md border-b border-blue-900">
      <a href="posts/{{ $post['id'] }}" class="text-3xl text-bold text-pink-800 hover:underline">{{ $post['title'] }}</a>
      <div class="my-1">
        By: <a href="/authors/{{ $post->author->username }}" class="hover:underline text-base text-gray-500">{{ $post->author->name }}</a> 
        in <a href="#" class="hover:underline text-base text-gray-500">SKS</a> | {{ $post->created_at->diffForHumans( ) }} {{ $post->created_at->format('j F Y') }}
      </div>
      <p class="mt-3">{{ Str::limit($post['description'], 200) }}</p>
      <a href="posts/{{ $post['id'] }}" class="font-medium text-blue-800">Read more &raquo;</a>
    </article>
  @endforeach
  
</x-layout>
