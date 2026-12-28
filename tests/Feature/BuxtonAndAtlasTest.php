<?php

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

it('shows Buxton Hills and Atlas Free Drive on one project page', function () {
    $slug = 'buxton-hills-and-atlas';
    $project = Project::where('slug', $slug)->sole();
    expect($project->images()->sole()->filename)->toBe('0.jpg');
    Storage::disk('public')->assertExists("projects/$slug/0.jpg");

    $page = $this->get("/projects/$slug")
        ->assertOk()
        ->assertSee('Buxton Hills & Atlas Free Drive')
        ->assertSee('storage/projects/'.$slug.'/0')
        ->assertSeeInOrder(['id="buxton-hills"', '72.2 km', 'id="atlas-free-drive"', 'Midtown Manhattan', 'Map and terrain credits'], false)
        ->assertSee('www.openstreetmap.org/copyright');

    foreach (['road-guide', 'cat-and-fiddle', 'buxton-at-dusk', 'midtown', 'junction'] as $photo) {
        $path = "images/projects/$slug/$photo.webp";
        $page->assertSee($path);
        expect(getimagesize(public_path($path))['mime'])->toBe('image/webp');
    }

    $this->get('/')->assertOk()->assertSee("storage/projects/$slug/0");
    $this->get('/projects')->assertOk()->assertSee("storage/projects/$slug/0");
    $this->get('/sitemap.xml')->assertOk()->assertSee("/projects/$slug");
});
