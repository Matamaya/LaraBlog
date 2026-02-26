<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        @foreach ($posts as $post)
        <article class="mb-8 p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold">{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            {{-- <a href="{{ route('posts.show', $post) }}" class="text-blue-500">Leer más...</a> --}}
        </article>
        @endforeach
    </div>
</x-app-layout>