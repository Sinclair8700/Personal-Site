<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    private const SLUG = 'sim-rig-dashboard';

    private const RENDERS = ['enclosure.jpg', 'parts.jpg'];

    public function up(): void
    {
        $project = Project::where('slug', self::SLUG)->firstOrFail();
        $directory = 'projects/'.self::SLUG;
        $disk = Storage::disk('public');

        foreach (self::RENDERS as $order => $filename) {
            $source = resource_path("views/projects/$directory/$filename");
            if (! $disk->put("$directory/$filename", file_get_contents($source))) {
                throw new RuntimeException("Could not store the dashboard render $filename.");
            }
            $project->images()->firstOrCreate(['filename' => $filename], ['sort_order' => $order]);
        }

        // Keep the original illustration on disk for existing links and rollback.
        $project->images()->where('filename', '0.png')->delete();
        $project->touch();
    }

    public function down(): void
    {
        $project = Project::where('slug', self::SLUG)->firstOrFail();
        $project->images()->firstOrCreate(['filename' => '0.png'], ['sort_order' => 0]);
        $project->images()->whereIn('filename', self::RENDERS)->get()->each->delete();
        $project->touch();
    }
};
