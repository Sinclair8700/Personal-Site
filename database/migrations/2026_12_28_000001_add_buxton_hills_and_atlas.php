<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    private const SLUG = 'buxton-hills-and-atlas';

    public function up(): void
    {
        $project = Project::firstOrCreate(['slug' => self::SLUG], [
            'name' => 'Buxton Hills & Atlas Free Drive',
            'description' => 'I built 72 km of Peak District roads for Assetto Corsa. Then I wanted to carry on driving past the edge of the map. Atlas builds the next stretch as I drive.',
            'link' => null,
        ]);

        // Between Pi Power Button and Fibre Maps.
        DB::table('projects')->where('id', $project->id)->update(['sort_order' => 25]);

        $disk = Storage::disk('public');
        $path = 'projects/'.self::SLUG.'/0.jpg';
        if (! $disk->exists($path)) {
            $source = resource_path('views/projects/projects/'.self::SLUG.'/main.jpg');
            if (! $disk->put($path, file_get_contents($source))) {
                throw new RuntimeException('Could not store the Buxton Hills cover image.');
            }
        }

        $project->images()->firstOrCreate(['filename' => '0.jpg'], ['sort_order' => 0]);
        Cache::forget('nav.projects');
    }

    public function down(): void
    {
        // Project::delete() would also delete the write-up from resources.
        $project = Project::where('slug', self::SLUG)->first();
        if ($project) {
            $project->images()->where('filename', '0.jpg')->get()->each->delete();
            DB::table('projects')->where('id', $project->id)->delete();
        }

        Cache::forget('nav.projects');
    }
};
