<x-layout>
  <x-slot:title>{{ $title }}</x-slot>
  <h2 class="text-4xl">Post here <?php echo $name?></h2>
  <article class="py-8 max-w-screen-md border-b border-blue-900">
    <h2 class="text-3xl text-bold text-pink-800">{{ $post['title'] }}</h2>
    <div class="my-1">
      <a href="/authors/{{ $post->author->id }}">{{ $post->author->name }}</a> | {{ $post->created_at->diffForHumans( ) }} {{ $post->created_at->format('j F Y') }}
    </div>
    <p class="mt-3">{{ $post['description'] }}</p>
    <a href="/posts" class="font-medium text-blue-800">&laquo; Back</a>
  </article>  
</x-layout>
