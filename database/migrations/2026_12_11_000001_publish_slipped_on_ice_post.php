<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Publishes "Slipped on Ice or Snow in New York? Who Is Responsible?" from version-controlled data. Idempotent.
    public function up(): void
    {
        $p = json_decode((string) file_get_contents(database_path('data/slipped-on-ice-post.json')), true);
        if (! $p) {
            return;
        }

        $now = now();
        $row = [
            'title' => $p['title'], 'excerpt' => $p['excerpt'], 'content' => $p['content'],
            'featured_image' => $p['featured_image'], 'featured_image_alt' => $p['featured_image_alt'],
            'author_name' => $p['author_name'], 'meta_title' => $p['meta_title'],
            'meta_description' => $p['meta_description'], 'meta_keywords' => $p['meta_keywords'],
            'canonical_url' => 'https://www.shapirothehero.com/blog/'.$p['slug'].'/',
            'is_published' => true, 'published_at' => $p['published_at'], 'updated_at' => $now,
        ];

        $existing = DB::table('posts')->where('slug', $p['slug'])->first();
        if ($existing) {
            DB::table('posts')->where('id', $existing->id)->update($row);
            $postId = $existing->id;
        } else {
            $postId = DB::table('posts')->insertGetId($row + ['slug' => $p['slug'], 'created_at' => $now]);
        }

        $sync = function (string $table, string $pivot, string $col, array $slugs) use ($postId) {
            $ids = DB::table($table)->whereIn('slug', $slugs)->pluck('id');
            DB::table($pivot)->where('post_id', $postId)->delete();
            foreach ($ids as $id) {
                DB::table($pivot)->insert(['post_id' => $postId, $col => $id]);
            }
        };
        $sync('categories', 'post_category', 'category_id', $p['categories']);
        $sync('tags', 'post_tag', 'tag_id', $p['tags']);
    }

    public function down(): void {}
};
