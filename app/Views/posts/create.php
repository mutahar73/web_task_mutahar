<?php ob_start(); ?>

<div class="max-w-3xl mx-auto mt-10">
    <div class="glass-card p-8">

        <!-- Header -->
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold mb-1">Create a New Post</h2>
                <p class="text-sm text-gray-600">
                    Share what’s on your mind with your friends.
                </p>
            </div>

            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                         bg-indigo-50 text-indigo-600 border border-indigo-100">
                New
            </span>
        </div>

        <!-- FORM -->
        <form action="/create-post" method="POST" enctype="multipart/form-data" class="space-y-5">

            <!-- Textarea -->
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-1 block">
                    Status Text
                </label>
                <textarea
                    name="content"
                    rows="4"
                    class="w-full rounded-2xl border border-gray-300/80 px-3 py-2 text-sm
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400
                           placeholder:text-gray-400"
                    placeholder="What's on your mind?"
                    required
                ></textarea>
            </div>

            <!-- Image upload -->
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-1 block">
                    Upload Image <span class="text-gray-400 text-xs">(optional)</span>
                </label>

                <div class="flex items-center gap-3">
                    <label
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl text-sm cursor-pointer
                               border border-dashed border-gray-300/90 hover:border-indigo-300
                               bg-white/60 hover:bg-indigo-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 16l3.5-4.5a1 1 0 011.6 0L12 16m0 0l2-2.5a1 1 0 011.6 0L21 16M12 16v5m0-13V3m0 5h5m-5 0H7"/>
                        </svg>
                        <span>Choose file</span>
                        <input type="file" name="image" class="hidden">
                    </label>

                    <span class="text-xs text-gray-500">
                        JPG, PNG or GIF — up to 5 MB.
                    </span>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit"
                        class="inline-flex justify-center items-center px-5 py-2.5 rounded-full
                               bg-indigo-600 text-white text-sm font-semibold
                               shadow-md hover:bg-indigo-700 transition">
                    Post
                </button>

                <a href="/posts"
                   class="inline-flex justify-center items-center px-5 py-2.5 rounded-full
                          border border-gray-300 text-gray-700 text-sm hover:bg-gray-100 transition">
                    View All Posts
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>