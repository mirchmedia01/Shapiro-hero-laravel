<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Batch 2 technical fixes: blog SEO titles over 60 characters, and extra H1s inside one post's body. Idempotent.
    public function up(): void
    {
        $titles = [
            'slipped-on-ice-or-snow-in-new-york-who-is-responsible' => 'Slipped on Ice or Snow in New York? Who Is Responsible?',
            'what-to-do-after-a-slip-and-fall-accident' => 'What to Do After a Slip and Fall Accident',
            'when-to-contact-a-lawyer-after-a-serious-injury' => 'When to Contact a NY Personal Injury Lawyer',
            'the-most-common-medical-malpractice-errors-in-new-york-hospitals' => 'NYC Medical Malpractice: Common Hospital Errors',
        ];
        foreach ($titles as $slug => $metaTitle) {
            DB::table('posts')->where('slug', $slug)->update(['meta_title' => $metaTitle]);
        }

        // The page template already prints the post title as the single H1; body headings become H2.
        $post = DB::table('posts')->where('slug', 'common-causes-of-slip-and-fall-injuries')->first();
        if ($post && preg_match('/<h1[\s>]/i', (string) $post->content)) {
            $content = preg_replace(['/<h1(?=[\s>])/i', '/<\/h1>/i'], ['<h2', '</h2>'], $post->content);
            DB::table('posts')->where('id', $post->id)->update(['content' => $content]);
        }
    }

    public function down(): void {}
};
