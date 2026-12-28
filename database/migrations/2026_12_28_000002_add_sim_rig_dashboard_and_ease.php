<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    private const PROJECTS = [
        'sim-rig-dashboard' => [
            'name' => 'Sim Rig Dashboard',
            'description' => 'I built an Arduino dashboard for my sim rig. A seven-segment display shows the gear, a strip of 13 LEDs tells me when to change up and an LCD shows speed and revs.',
            'order' => 27,
        ],
        'ease-room-booking' => [
            'name' => 'EASE Room Booking',
            'description' => 'A room booking system I built for my Database Systems coursework. Staff can find a room at a branch, add extras and keep track of unpaid invoices.',
            'order' => 105,
        ],
    ];

    public function up(): void
    {
        $disk = Storage::disk('public');
        foreach (self::PROJECTS as $slug => $entry) {
            $project = Project::firstOrCreate(['slug' => $slug], [
                'name' => $entry['name'],
                'description' => $entry['description'],
                'link' => null,
            ]);
            DB::table('projects')->where('id', $project->id)->update(['sort_order' => $entry['order']]);

            // Use the static version of each interactive figure on the homepage and project cards.
            $path = "projects/$slug/0.png";
            if (! $disk->exists($path)) {
                $source = resource_path("views/projects/projects/$slug/main.png");
                if (! $disk->put($path, file_get_contents($source))) {
                    throw new RuntimeException("Could not store the card image for $slug.");
                }
            }
            $project->images()->firstOrCreate(['filename' => '0.png'], ['sort_order' => 0]);
        }

        Cache::forget('nav.projects');
    }

    public function down(): void
    {
        // Leave the write-ups and artwork under resources intact on rollback.
        foreach (array_keys(self::PROJECTS) as $slug) {
            $project = Project::where('slug', $slug)->first();
            if ($project) {
                $project->images()->where('filename', '0.png')->get()->each->delete();
                DB::table('projects')->where('id', $project->id)->delete();
            }
        }

        Cache::forget('nav.projects');
    }
};
