<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    private const SLUG = 'macro-scrambler';

    public function up(): void
    {
        $project = Project::firstOrCreate(['slug' => self::SLUG], [
            'name' => 'Macro Scrambler',
            'description' => 'Could I compile the same C++ program twice and get different machine code? In October 2023 I wrote a tool that picked macro definitions at random before each build.',
            'link' => null,
        ]);

        // Between Basic C++ Game Engine and Arduino Pi Serial REST API.
        DB::table('projects')->where('id', $project->id)->update(['sort_order' => 115]);

        $path = 'projects/'.self::SLUG.'/0.png';
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            $source = resource_path('views/projects/projects/'.self::SLUG.'/main.png');
            if (! $disk->put($path, file_get_contents($source))) {
                throw new RuntimeException('Could not store the Macro Scrambler diagram.');
            }
        }

        // ProjectImage creates the responsive WebP copies when the image is added.
        $project->images()->firstOrCreate(['filename' => '0.png'], ['sort_order' => 0]);
        Cache::forget('nav.projects');
    }

    public function down(): void
    {
        // Keep the write-up and its source image in resources when rolling back.
        $project = Project::where('slug', self::SLUG)->first();
        if ($project) {
            $project->images()->where('filename', '0.png')->get()->each->delete();
            DB::table('projects')->where('id', $project->id)->delete();
        }

        Cache::forget('nav.projects');
    }
};
