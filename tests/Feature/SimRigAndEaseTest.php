<?php

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

it('lists the project card and renders its interactive illustration with a static example', function (
    string $slug, string $control, string $sample, string $heading
) {
    $project = Project::where('slug', $slug)->sole();
    expect($project->images()->sole()->filename)->toBe('0.png');
    Storage::disk('public')->assertExists("projects/$slug/0.png");

    $this->get("/projects/$slug")
        ->assertOk()
        ->assertSee($project->name)
        ->assertSee('<svg', false)
        ->assertSee('type="range"', false)
        ->assertSee('id="'.$control.'"', false)
        ->assertSee($sample)
        ->assertSee($heading)
        ->assertDontSee('screenshot 1');

    $this->get('/')->assertOk()->assertSee("storage/projects/$slug/0");
    $this->get('/projects')->assertOk()->assertSee("storage/projects/$slug/0");
    $this->get('/sitemap.xml')->assertOk()->assertSee("/projects/$slug");
})->with([
    ['sim-rig-dashboard', 'engine-speed', 'Revs: 6400', 'When to change gear'],
    ['ease-room-booking', 'booking-hours', '£255.00', 'How the 14 tables fit together'],
]);
