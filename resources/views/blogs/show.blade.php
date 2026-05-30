<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        </style>
        @vite('resources/css/app.css')
        <title>Show</title>
    </head>
<body class="xl:px-8 md:px-8 mt-5 xm:px-3.5">
    <div>
        <h3 class="poppins-bold-italic text-primry xl:text-h3sm md:text-h3sm mr-8 xm:mb-4 xl:mb-8 md:mb-0 xm:text-[22px]">
            <a href="{{ route('blogs.index') }}">Think Verse</a>
        </h3>
    </div>

    <div class="xl:flex flex-grow xm:block justify-between">
        <div class="xl:w-[65%] xm:w-full xl:mb-0 xm:mb-10">
            <h1 class="xl:text-[35px] xm:text-[24px] poppins-semibold mb-2 text-primry">{{ $blog->title }}</h1>

            <div class="flex items-center mb-4">
                <a href="{{ route('users.show', $user->id) }}">
                    <x-avatar :image="$user->image" class="w-[35px] h-[35px]" />
                </a>
                <div class="flex items-center">
                    <p class="poppins-semibold text-gray-600 ml-2">by</p>
                    <a href="{{ route('users.show', $user->id) }}" class="ml-1 poppins-semibold mr-4 hover:underline">{{ $user->name }}</a>
                    <p class="poppins-semibold text-gray-600">{{ $blog->created_at->diffForHumans() }}</p>
                </div>
            </div>

            <img src="{{ $blog->image }}" class="w-full h-auto object-cover rounded-xl xl:mb-4 xm:mb-2" alt="Blog Image">
            <p class="w-full poppins-regular text-[17px] text-left text-gray-600 whitespace-pre-line">
                {{ $blog->content }}
            </p>

            {{-- Like / Dislike --}}
            <div class="flex items-center gap-3 mt-6 mb-8">
                @auth
                    {{-- Like --}}
                    <button id="like-btn" data-blog-id="{{ $blog->id }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full border transition-colors duration-200 poppins-semibold text-sm
                            {{ $userLiked ? 'bg-red-500 border-red-500 text-white' : 'border-gray-300 text-gray-600 hover:border-red-400 hover:text-red-500' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3H14z"/>
                            <path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/>
                        </svg>
                        <span id="likes-count">{{ $likesCount }}</span>
                    </button>

                    {{-- Dislike --}}
                    <button id="dislike-btn" data-blog-id="{{ $blog->id }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full border transition-colors duration-200 poppins-semibold text-sm
                            {{ $userDisliked ? 'bg-gray-700 border-gray-700 text-white' : 'border-gray-300 text-gray-600 hover:border-gray-500 hover:text-gray-800' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3H10z"/>
                            <path d="M17 2h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"/>
                        </svg>
                        <span id="dislikes-count">{{ $dislikesCount }}</span>
                    </button>
                @else
                    <a href="{{ route('sign-in') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full border border-gray-300 text-gray-600 hover:border-red-400 hover:text-red-500 transition-colors duration-200 poppins-semibold text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3H14z"/>
                            <path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/>
                        </svg>
                        <span>{{ $likesCount }}</span>
                    </a>
                    <span class="flex items-center gap-2 px-4 py-2 rounded-full border border-gray-300 text-gray-400 poppins-semibold text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3H10z"/>
                            <path d="M17 2h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"/>
                        </svg>
                        <span>{{ $dislikesCount }}</span>
                    </span>
                @endauth
            </div>

            {{-- Comments section --}}
            <div class="mt-2 mb-12">
                <h2 class="poppins-semibold text-primry text-[20px] mb-6">
                    Comments ({{ $comments->count() }})
                </h2>

                @auth
                    <form action="{{ route('blogs.comments.store', $blog->id) }}" method="POST" class="mb-8">
                        @csrf
                        <textarea name="content" rows="3" placeholder="Write a comment..."
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 poppins-regular text-[15px] text-gray-700 focus:outline-none focus:border-gray-500 resize-none">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm poppins-regular mt-1">{{ $message }}</p>
                        @enderror
                        <button type="submit"
                            class="mt-2 px-5 py-2 bg-primry text-white poppins-semibold text-sm rounded-full hover:opacity-90 transition-opacity">
                            Post Comment
                        </button>
                    </form>
                @else
                    <p class="poppins-regular text-gray-500 text-sm mb-6">
                        <a href="{{ route('sign-in') }}" class="underline text-primry">Sign in</a> to leave a comment.
                    </p>
                @endauth

                <div class="space-y-6">
                    @forelse ($comments as $comment)
                        <div>
                            {{-- Comment --}}
                            <div class="flex gap-3">
                                <a href="{{ route('users.show', $comment->user->id) }}">
                                    <x-avatar :image="$comment->user->image" class="w-9 h-9 mt-1" />
                                </a>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('users.show', $comment->user->id) }}" class="poppins-semibold text-primry text-sm hover:underline">{{ $comment->user->name }}</a>
                                            <span class="text-gray-400 text-xs poppins-regular">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            @auth
                                                <button type="button"
                                                    onclick="toggleReply('reply-form-{{ $comment->id }}')"
                                                    class="text-gray-400 hover:text-primry transition-colors text-xs poppins-semibold">
                                                    Reply
                                                </button>
                                            @endauth
                                            @if (auth()->id() === $comment->user_id)
                                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-gray-400 hover:text-red-500 transition-colors text-xs poppins-regular">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="poppins-regular text-gray-600 text-[15px] mt-1">{{ $comment->content }}</p>

                                    {{-- Reply form --}}
                                    @auth
                                        <div id="reply-form-{{ $comment->id }}" class="hidden mt-3">
                                            <form action="{{ route('comments.reply', $comment->id) }}" method="POST">
                                                @csrf
                                                <textarea name="content" rows="2"
                                                    placeholder="Write a reply..."
                                                    class="w-full border border-gray-300 rounded-xl px-3 py-2 poppins-regular text-[14px] text-gray-700 focus:outline-none focus:border-gray-500 resize-none"></textarea>
                                                <div class="flex gap-2 mt-1">
                                                    <button type="submit"
                                                        class="px-4 py-1.5 bg-primry text-white poppins-semibold text-xs rounded-full hover:opacity-90 transition-opacity">
                                                        Reply
                                                    </button>
                                                    <button type="button"
                                                        onclick="toggleReply('reply-form-{{ $comment->id }}')"
                                                        class="px-4 py-1.5 border border-gray-300 text-gray-500 poppins-semibold text-xs rounded-full hover:border-gray-400 transition-colors">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                            </div>

                            {{-- Replies --}}
                            @if ($comment->replies->count())
                                <div class="ml-12 mt-4 space-y-4 border-l-2 border-gray-100 pl-4">
                                    @foreach ($comment->replies as $reply)
                                        <div class="flex gap-3">
                                            <a href="{{ route('users.show', $reply->user->id) }}">
                                                <x-avatar :image="$reply->user->image" class="w-8 h-8 mt-1" />
                                            </a>
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <a href="{{ route('users.show', $reply->user->id) }}" class="poppins-semibold text-primry text-sm hover:underline">{{ $reply->user->name }}</a>
                                                        <span class="text-gray-400 text-xs poppins-regular">{{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-3">
                                                        @auth
                                                            <button type="button"
                                                                onclick="toggleReply('reply-form-r{{ $reply->id }}')"
                                                                class="text-gray-400 hover:text-primry transition-colors text-xs poppins-semibold">
                                                                Reply
                                                            </button>
                                                        @endauth
                                                        @if (auth()->id() === $reply->user_id)
                                                            <form action="{{ route('comments.destroy', $reply->id) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="text-gray-400 hover:text-red-500 transition-colors text-xs poppins-regular">
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                                <p class="poppins-regular text-gray-600 text-[14px] mt-1">{{ $reply->content }}</p>

                                                @auth
                                                    <div id="reply-form-r{{ $reply->id }}" class="hidden mt-3">
                                                        <form action="{{ route('comments.reply', $comment->id) }}" method="POST">
                                                            @csrf
                                                            <textarea name="content" rows="2"
                                                                placeholder="Write a reply..."
                                                                class="w-full border border-gray-300 rounded-xl px-3 py-2 poppins-regular text-[14px] text-gray-700 focus:outline-none focus:border-gray-500 resize-none"></textarea>
                                                            <div class="flex gap-2 mt-1">
                                                                <button type="submit"
                                                                    class="px-4 py-1.5 bg-primry text-white poppins-semibold text-xs rounded-full hover:opacity-90 transition-opacity">
                                                                    Reply
                                                                </button>
                                                                <button type="button"
                                                                    onclick="toggleReply('reply-form-r{{ $reply->id }}')"
                                                                    class="px-4 py-1.5 border border-gray-300 text-gray-500 poppins-semibold text-xs rounded-full hover:border-gray-400 transition-colors">
                                                                    Cancel
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endauth
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="poppins-regular text-gray-400 text-sm">No comments yet. Be the first!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="xl:w-[25%] xm:w-full xl:pl-10 xm:pl-0 xl:mt-0 xm:mt-12">
            <h1 class="text-primry poppins-semibold text-[20px] mb-6 xl:text-left xm:text-left flex justify-center">Latest {{ $blog->category }} Blogs</h1>
            <div class="xm:grid xm:grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-6">
                @foreach ($blogs as $item)
                <div class="w-full mb-6">
                    <a href="{{ route('blogs.show', $item->id) }}">
                        <div class="bg-white overflow-hidden">
                            <img src="{{ $item->image }}" alt="Blog Image" class="w-full h-48 object-cover rounded-lg">
                            <div class="pt-3">
                                <div class="flex items-center mb-1">
                                    <span class="text-xs poppins-semibold text-gray-600">• {{ $item->category }}</span>
                                </div>
                                <h3 class="xl:text-[16px] xm:text-[15px] poppins-semibold text-primry">{{ $item->title }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        function toggleReply(id) {
            var el = document.getElementById(id);
            if (el) el.classList.toggle('hidden');
        }

        (function () {
            var csrf   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            var blogId = '{{ $blog->id }}';
            var BASE   = 'flex items-center gap-2 px-4 py-2 rounded-full border transition-colors duration-200 poppins-semibold text-sm ';

            function setActive(btn, active, onCls, offCls) {
                btn.className = BASE + (active ? onCls : offCls);
            }

            function attach(btnId, url) {
                var btn = document.getElementById(btnId);
                if (!btn) return;
                btn.addEventListener('click', function () {
                    fetch(url, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (d) {
                        if (d.error) return;
                        document.getElementById('likes-count').textContent    = d.likes_count;
                        document.getElementById('dislikes-count').textContent = d.dislikes_count;

                        var lb = document.getElementById('like-btn');
                        var db = document.getElementById('dislike-btn');
                        setActive(lb, d.liked,    'bg-red-500 border-red-500 text-white',  'border-gray-300 text-gray-600 hover:border-red-400 hover:text-red-500');
                        setActive(db, d.disliked, 'bg-gray-700 border-gray-700 text-white', 'border-gray-300 text-gray-600 hover:border-gray-500 hover:text-gray-800');
                    })
                    .catch(function () {});
                });
            }

            attach('like-btn',    '/blogs/' + blogId + '/like');
            attach('dislike-btn', '/blogs/' + blogId + '/dislike');
        })();
    </script>
</body>
</html>
