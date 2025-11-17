<?php ob_start(); ?>

<div class="max-w-4xl mx-auto mt-4 space-y-6">

    <!-- Top header bar -->
    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Community Feed</h1>
            <p class="text-sm text-gray-600">
                See what everyone is sharing in AuthBoard.
            </p>
        </div>

        <a href="/create-post"
           class="inline-flex items-center justify-center px-4 py-2 rounded-full
                  bg-indigo-600 text-sm font-semibold text-white shadow-md
                  hover:bg-indigo-700 transition">
            + Create Post
        </a>
    </div>

    <!-- If no posts -->
    <?php if (empty($posts)): ?>
        <div class="glass-card p-10 text-center">
            <p class="text-lg font-semibold mb-1">No posts yet</p>
            <p class="text-sm text-gray-600 mb-5">
                Be the first one to share something with the community.
            </p>
            <a href="/create-post"
               class="inline-flex items-center justify-center px-4 py-2 rounded-full
                      bg-indigo-600 text-sm font-semibold text-white shadow
                      hover:bg-indigo-700 transition">
                Create your first post
            </a>
        </div>
    <?php else: ?>

        <?php foreach ($posts as $post): ?>
            <?php
            $isOwner       = (int)($post['user_id'] ?? 0) === (int)($user['id'] ?? 0);
            $likeCount     = (int)($post['like_count'] ?? 0);
            $isLiked       = !empty($post['liked']);
            $comments      = $post['comments'] ?? [];
            $commentCount  = is_array($comments) ? count($comments) : 0;
            ?>
            <!-- Single post card -->
            <article class="glass-card p-5 space-y-4">

                <!-- Header: avatar + name + actions -->
                <header class="flex justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <!-- Fake avatar with initials -->
                        <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center
                                    text-indigo-700 font-semibold text-sm">
                            <?= strtoupper(substr(htmlspecialchars($post['name'] ?? 'U'), 0, 1)) ?>
                        </div>
                        <div>
                            <div class="font-semibold text-sm">
                                <?= htmlspecialchars($post['name'] ?? 'Unknown User') ?>
                            </div>
                            <div class="text-xs text-gray-500">
                                <?= htmlspecialchars($post['created_at'] ?? '') ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($isOwner): ?>
                        <div class="flex items-center gap-2">
                            <a href="/edit-post?id=<?= (int)$post['id'] ?>"
                               class="inline-flex items-center px-3 py-1.5 rounded-full text-xs
                                      bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100">
                                ✏ Edit
                            </a>
                            <a href="/delete-post?id=<?= (int)$post['id'] ?>"
                               onclick="return confirm('Delete this post?');"
                               class="inline-flex items-center px-3 py-1.5 rounded-full text-xs
                                      bg-red-50 text-red-600 border border-red-200 hover:bg-red-100">
                                🗑 Delete
                            </a>
                        </div>
                    <?php endif; ?>
                </header>

                <!-- Content text -->
                <div class="text-sm leading-relaxed whitespace-pre-wrap">
                    <?= nl2br(htmlspecialchars($post['content'] ?? '')) ?>
                </div>

                <!-- Optional image -->
                <?php if (!empty($post['image'])): ?>
                    <div class="overflow-hidden rounded-2xl border border-gray-200/70">
                        <img src="/<?= htmlspecialchars($post['image']) ?>"
                             alt="Post image"
                             class="w-full max-h-[420px] object-cover">
                    </div>
                <?php endif; ?>

                <!-- Actions row -->
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <div class="flex items-center gap-2">
                        <!-- Like form -->
                        <form action="/like" method="POST" class="inline-block">
                            <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full
                                           border border-indigo-200 text-indigo-600 bg-indigo-50/60
                                           hover:bg-indigo-100 text-xs font-medium transition">
                                <?= $isLiked ? '👎 Unlike' : '👍 Like' ?>
                                <span>(<?= $likeCount ?>)</span>
                            </button>
                        </form>

                        <span class="text-gray-400">
                            • <?= $commentCount ?> comment<?= $commentCount === 1 ? '' : 's' ?>
                        </span>
                    </div>
                </div>

                <!-- Comment form -->
                <div class="pt-1">
                    <form action="/comment" method="POST" class="flex items-center gap-2">
                        <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                        <input type="text"
                               name="comment"
                               class="flex-1 rounded-full border border-gray-300/80 px-3 py-1.5 text-xs
                                      focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400
                                      placeholder:text-gray-400"
                               placeholder="Write a comment..."
                               required>
                        <button type="submit"
                                class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                                       bg-indigo-500 text-white text-xs font-semibold hover:bg-indigo-600 transition">
                            Send
                        </button>
                    </form>
                </div>

                <!-- Comment list -->
                <?php if ($commentCount > 0): ?>
                    <div class="space-y-2 pt-2 border-t border-gray-100 mt-2">
                        <?php foreach ($comments as $c): ?>
                            <div class="flex gap-2 text-xs">
                                <div class="mt-1 w-6 flex justify-center">
                                    <span class="w-5 h-5 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center text-[10px] font-semibold">
                                        <?= strtoupper(substr(htmlspecialchars($c['name'] ?? 'U'), 0, 1)) ?>
                                    </span>
                                </div>
                                <div class="flex-1 bg-gray-50/80 border border-gray-200 rounded-xl px-3 py-2">
                                    <div class="font-semibold text-[11px]">
                                        <?= htmlspecialchars($c['name'] ?? 'User') ?>
                                    </div>
                                    <div class="text-[11px] text-gray-700">
                                        <?= htmlspecialchars($c['comment'] ?? '') ?>
                                    </div>
                                    <div class="text-[10px] text-gray-400 mt-1">
                                        <?= htmlspecialchars($c['created_at'] ?? '') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </article>
        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>