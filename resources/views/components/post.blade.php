@props(['post'])

<div class="card bg-base-100">
    <div class="card-body">
        <div class="flex space-x-3">
            {{-- Avatar --}}
            <div class="avatar shrink-0">
                <div class="size-12 rounded-full">
                    <img
                        src="{{ Storage::url($post->user->avatar) }}"
                        alt="{{ $post->user->name }}'s avatar"
                        class="rounded-full"
                    />
                </div>
            </div>

            {{-- User Info --}}
            <div class="min-w-0 flex-1">
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <div class="text-sm font-semibold">
                            <a href="{{ route('profile', $post->user->username) }}">
                                {{ $post->user->full_name }}
                            </a>
                        </div>
                        <div class="text-sm text-base-content/60">
                            <a href="{{ route('profile', $post->user->username) }}">
                                {{ __("@" . $post->user->username) }}
                            </a>
                        </div>
                        <div class="text-sm text-base-content/60">
                            <span>{{ $post->created_at->diffForHumans() }}</span>

                            @if ($post->updated_at->gt($post->created_at->addSeconds(5)))
                                <span class="text-base-content/60">·</span>
                                <span class="text-sm text-base-content/60 italic">{{ __('general.edited') }}</span>
                            @endif
                        </div>

                        @if (!request()->routeIs('profile'))
                            <div class="text-sm text-base-content/60">
                                on
                                <a href="{{ route('profile', $post->profile) }}">
                                    {{ $post->profile->full_name }}'s profile
                                </a>
                            </div> 
                        @endif
                    </div>

                    @can('update', $post)
                        <div class="flex gap-1 shrink-0">
                            <a href="/posts/{{ $post->id }}/edit" class="btn btn-ghost btn-xs">
                                {{ __('general.edit') }}
                            </a>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        {{-- Post Content --}}
        <div class="mt-2">
            <p class="mt-2 wrap-anywhere">{{ $post->message }}</p>

            @if ($post->image)
                <div class="mt-4">
                    <img
                        src="{{ Storage::url($post->image) }}"
                        alt="{{ Storage::url($post->image) }}"
                        class="rounded-lg max-h-96 w-full object-cover"
                    />
                </div>
            @endif
        </div>

        {{-- Like and Reply --}}
        <div
            x-data="{
                liked: @js((bool) $post->liked_by_user),
                likesCount: @js($post->likes_count),
                loading: false,

                async toggleLike() {
                    if (this.loading) return;

                    this.loading = true;

                    try {
                        const response = await fetch('{{ route('post.like', $post) }}', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                        });

                        if (!response.ok) {
                            throw new Error('Unable to update like');
                        }

                        const data = await response.json();

                        this.liked = data.liked;
                        this.likesCount = data.likesCount;
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.loading = false;
                    }
                }
            }"
            class="mt-3 flex items-center space-x-4"
        >
            <button
                type="button"
                @click="toggleLike()"
                :disabled="loading"
                class="inline-flex items-center gap-2 cursor-pointer"
            >
                <x-icons.like-icon x-show="!liked" class="w-4 h-4 shrink-0" />
                <x-icons.like-full-icon x-show="liked" class="w-4 h-4 shrink-0" />
            </button>
            <span x-text="likesCount"></span>

            <button
                type="button"
                class="inline-flex items-center gap-2 cursor-pointer"
            >
                <a href="/posts/{{ $post->id }}">
                    <x-icons.reply-icon />
                </a>
            </button>
            <span>{{ $post->replies_count }}</span>
        </div>
    </div>
</div>
