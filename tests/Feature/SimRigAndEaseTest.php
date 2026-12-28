<?php

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

it('lists the project card and renders its interactive illustration with a static example', function (
    string $slug, string $control, string $sample, string $heading, array $images
) {
    $project = Project::where('slug', $slug)->sole();
    expect($project->images()->pluck('filename')->all())->toBe($images);
    foreach ($images as $image) {
        Storage::disk('public')->assertExists("projects/$slug/$image");
    }

    $this->get("/projects/$slug")
        ->assertOk()
        ->assertSee($project->name)
        ->assertSee("storage/projects/$slug/$images[0]")
        ->assertSee('<svg', false)
        ->assertSee('type="range"', false)
        ->assertSee('id="'.$control.'"', false)
        ->assertSee($sample)
        ->assertSee($heading)
        ->assertDontSee('screenshot 1');

    $paths = array_map(fn ($image) => "storage/projects/$slug/".pathinfo($image, PATHINFO_FILENAME), $images);
    $this->get('/')->assertOk()->assertSeeInOrder($paths);
    $this->get('/projects')->assertOk()->assertSeeInOrder($paths);
    $this->get('/sitemap.xml')->assertOk()->assertSee("/projects/$slug");
})->with([
    ['sim-rig-dashboard', 'engine-speed', 'Revs: 6400', 'When to change gear', ['enclosure.jpg', 'parts.jpg']],
    ['ease-room-booking', 'booking-hours', '£255.00', 'How the 14 tables fit together', ['0.png']],
]);

it('shows the dashboard enclosure and its parts before the optional shift light demo', function () {
    $this->get('/projects/sim-rig-dashboard')
        ->assertOk()
        ->assertSeeInOrder(['Fusion 360 model', 'Exploded view', 'Try the shift lights', 'id="rig-demo"'], false)
        ->assertDontSee('storage/projects/sim-rig-dashboard/0');
});
