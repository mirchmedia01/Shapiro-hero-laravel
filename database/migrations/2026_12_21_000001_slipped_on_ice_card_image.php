<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Blog card crops the old 3.5:1 banner. Use the 3:2 version of the same graphic so the title shows in full.
    public function up(): void
    {
        DB::table('posts')
            ->where('slug', 'slipped-on-ice-or-snow-in-new-york-who-is-responsible')
            ->update([
                'featured_image' => 'assets/uploads/blog/slipped-on-ice-or-snow-in-new-york-who-is-responsible-v2.webp',
                'updated_at' => now(),
            ]);
    }

    public function down(): void {}
};
