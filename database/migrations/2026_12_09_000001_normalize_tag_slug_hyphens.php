<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Fix tag slugs holding a percent-encoded or non-breaking hyphen (SH-F12).
    public function up(): void
    {
        foreach (DB::table('tags')->get(['id', 'slug']) as $tag) {
            $clean = str_replace(["\u{2010}", "\u{2011}"], '-', rawurldecode($tag->slug));

            if ($clean !== $tag->slug && ! DB::table('tags')->where('slug', $clean)->exists()) {
                DB::table('tags')->where('id', $tag->id)->update(['slug' => $clean]);
            }
        }
    }

    public function down(): void {}
};
