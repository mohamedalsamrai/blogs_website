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
    <title>{{ $user->name }}</title>
</head>
<body class="xl:px-8 md:px-8 xm:px-3.5">
    {{-- Header --}}
    <div class="mt-5 flex items-center justify-between">
        <h3 class="poppins-bold-italic text-primry xl:text-h3sm md:text-h3sm xm:text-[22px]">
            <a href="{{ route('blogs.index') }}">Think Verse</a>
        </h3>
        <button onclick="history.back()" class="flex items-center gap-2 text-gray-500 hover:text-primry poppins-semibold text-sm transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Back
        </button>
    </div>

    {{-- Profile info --}}
    <div class="flex flex-col items-center mt-8">
        @if($user->image)
            <img src="{{ $user->image }}" alt="Profile"
                class="xl:w-[140px] xl:h-[140px] xm:w-[100px] xm:h-[100px] rounded-full object-cover">
        @else
            <svg class="xl:w-[140px] xl:h-[140px] xm:w-[100px] xm:h-[100px]" viewBox="0 0 170 170" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M116.875 63.75C116.875 72.2038 113.517 80.3113 107.539 86.289C101.561 92.2668 93.4538 95.625 85 95.625C76.5462 95.625 68.4387 92.2668 62.461 86.289C56.4833 80.3113 53.125 72.2038 53.125 63.75C53.125 55.2962 56.4833 47.1887 62.461 41.211C68.4387 35.2333 76.5462 31.875 85 31.875C93.4538 31.875 101.561 35.2333 107.539 41.211C113.517 47.1887 116.875 55.2962 116.875 63.75Z" fill="#757575"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 85C0 62.4566 8.95533 40.8365 24.8959 24.8959C40.8365 8.95533 62.4566 0 85 0C107.543 0 129.163 8.95533 145.104 24.8959C161.045 40.8365 170 62.4566 170 85C170 107.543 161.045 129.163 145.104 145.104C129.163 161.045 107.543 170 85 170C62.4566 170 40.8365 161.045 24.8959 145.104C8.95533 129.163 0 107.543 0 85ZM85 10.625C70.9939 10.6257 57.2726 14.5814 45.4155 22.0365C33.5584 29.4917 24.0474 40.1435 17.9771 52.7658C11.9069 65.3881 9.52411 79.468 11.1031 93.3848C12.6821 107.302 18.1587 120.49 26.9025 131.431C34.4463 119.276 51.0531 106.25 85 106.25C118.947 106.25 135.543 119.266 143.098 131.431C151.841 120.49 157.318 107.302 158.897 93.3848C160.476 79.468 158.093 65.3881 152.023 52.7658C145.953 40.1435 136.442 29.4917 124.584 22.0365C112.727 14.5814 99.0061 10.6257 85 10.625Z" fill="#757575"/>
            </svg>
        @endif

        <h1 class="mt-3 text-primry xl:text-[22px] xm:text-[18px] poppins-bold">{{ $user->name }}</h1>

        {{-- Stats --}}
        <div class="flex items-center gap-6 mt-3">
            <div class="text-center">
                <p class="poppins-bold text-primry text-[18px]">{{ $blogs->count() }}</p>
                <p class="poppins-regular text-gray-500 text-xs">Posts</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <button onclick="showTab('followers')" class="text-center hover:opacity-70 transition-opacity">
                <p class="poppins-bold text-primry text-[18px]" id="followers-count">{{ $followers->count() }}</p>
                <p class="poppins-regular text-gray-500 text-xs">Followers</p>
            </button>
            <div class="w-px h-8 bg-gray-200"></div>
            <button onclick="showTab('following')" class="text-center hover:opacity-70 transition-opacity">
                <p class="poppins-bold text-primry text-[18px]">{{ $following->count() }}</p>
                <p class="poppins-regular text-gray-500 text-xs">Following</p>
            </button>
        </div>

        {{-- Follow button --}}
        @if(!$isOwn)
            @auth
                <button id="follow-btn" data-user-id="{{ $user->id }}"
                    class="mt-4 px-8 py-2 rounded-full poppins-semibold text-sm transition-colors duration-200
                        {{ $isFollowing ? 'border border-gray-300 text-gray-600 hover:border-red-400 hover:text-red-500' : 'bg-primry text-white hover:opacity-90' }}">
                    {{ $isFollowing ? 'Following' : 'Follow' }}
                </button>
            @else
                <a href="{{ route('sign-in') }}"
                    class="mt-4 px-8 py-2 rounded-full poppins-semibold text-sm bg-primry text-white hover:opacity-90 transition-opacity">
                    Follow
                </a>
            @endauth
        @endif
    </div>

    {{-- Tabs --}}
    <div class="mt-10 border-b border-gray-200">
        <div class="flex justify-center gap-8">
            <button onclick="showTab('posts')" id="tab-posts"
                class="pb-3 poppins-semibold text-sm border-b-2 border-primry text-primry transition-colors">
                Posts
            </button>
            <button onclick="showTab('followers')" id="tab-followers"
                class="pb-3 poppins-semibold text-sm border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors">
                Followers
            </button>
            <button onclick="showTab('following')" id="tab-following"
                class="pb-3 poppins-semibold text-sm border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors">
                Following
            </button>
        </div>
    </div>

    {{-- Posts tab --}}
    <div id="section-posts" class="flex flex-wrap justify-center mt-8">
        @forelse ($blogs as $blog)
            <div class="xl:w-[30%] md:w-[45%] xm:w-full xl:mx-5 md:mx-5 xm:mx-0 mb-10">
                <a href="{{ route('blogs.show', $blog->id) }}" class="block transition duration-300 xl:hover:shadow-xl">
                    <div class="bg-white rounded-lg xl:shadow-md overflow-hidden">
                        <img src="{{ $blog->image }}" alt="Blog Image" class="w-full h-56 object-cover rounded-xl">
                        <div class="p-4">
                            <span class="text-xs poppins-semibold text-gray-600">• {{ $blog->category }}</span>
                            <h3 class="xl:text-[16px] xm:text-[14px] poppins-semibold mt-1 text-primry">{{ $blog->title }}</h3>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <p class="poppins-regular text-gray-400 text-sm mt-4 w-full text-center">No posts yet.</p>
        @endforelse
    </div>

    {{-- Followers tab --}}
    <div id="section-followers" class="hidden mt-8">
        @forelse ($followers as $follower)
            <a href="{{ route('users.show', $follower->id) }}"
                class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-gray-50 transition-colors">
                <x-avatar :image="$follower->image" class="w-11 h-11" />
                <div>
                    <p class="poppins-semibold text-primry text-sm">{{ $follower->name }}</p>
                    <p class="poppins-regular text-gray-400 text-xs">{{ $follower->blogs()->count() }} posts</p>
                </div>
            </a>
        @empty
            <p class="poppins-regular text-gray-400 text-sm text-center mt-8">No followers yet.</p>
        @endforelse
    </div>

    {{-- Following tab --}}
    <div id="section-following" class="hidden mt-8">
        @forelse ($following as $followed)
            <a href="{{ route('users.show', $followed->id) }}"
                class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-gray-50 transition-colors">
                <x-avatar :image="$followed->image" class="w-11 h-11" />
                <div>
                    <p class="poppins-semibold text-primry text-sm">{{ $followed->name }}</p>
                    <p class="poppins-regular text-gray-400 text-xs">{{ $followed->blogs()->count() }} posts</p>
                </div>
            </a>
        @empty
            <p class="poppins-regular text-gray-400 text-sm text-center mt-8">Not following anyone yet.</p>
        @endforelse
    </div>

    <script>
        var tabs = ['posts', 'followers', 'following'];

        function showTab(name) {
            tabs.forEach(function (t) {
                document.getElementById('section-' + t).classList.add('hidden');
                var btn = document.getElementById('tab-' + t);
                btn.classList.remove('border-primry', 'text-primry');
                btn.classList.add('border-transparent', 'text-gray-400');
            });
            document.getElementById('section-' + name).classList.remove('hidden');
            var active = document.getElementById('tab-' + name);
            active.classList.remove('border-transparent', 'text-gray-400');
            active.classList.add('border-primry', 'text-primry');
        }

        @auth
        (function () {
            var btn = document.getElementById('follow-btn');
            if (!btn) return;
            var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            btn.addEventListener('click', function () {
                var userId = btn.dataset.userId;
                fetch('/users/' + userId + '/follow', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (d.error) return;
                    document.getElementById('followers-count').textContent = d.followers_count;
                    if (d.following) {
                        btn.textContent = 'Following';
                        btn.className = 'mt-4 px-8 py-2 rounded-full poppins-semibold text-sm transition-colors duration-200 border border-gray-300 text-gray-600 hover:border-red-400 hover:text-red-500';
                    } else {
                        btn.textContent = 'Follow';
                        btn.className = 'mt-4 px-8 py-2 rounded-full poppins-semibold text-sm transition-colors duration-200 bg-primry text-white hover:opacity-90';
                    }
                })
                .catch(function () {});
            });
        })();
        @endauth
    </script>
</body>
</html>
