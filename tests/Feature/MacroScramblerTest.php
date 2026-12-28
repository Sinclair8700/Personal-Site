<?php

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

it('lists Macro Scrambler with its diagram and write-up', function () {
    $project = Project::where('slug', 'macro-scrambler')->sole();
    expect($project->link)->toBeNull()
        ->and($project->images()->sole()->filename)->toBe('0.png');
    Storage::disk('public')->assertExists('projects/macro-scrambler/0.png');

    $this->get('/projects/macro-scrambler')
        ->assertOk()
        ->assertSee('Macro Scrambler')
        ->assertSee('storage/projects/macro-scrambler/0')
        ->assertSee('alt="The scrambler picks definitions', false)
        ->assertSeeInOrder(['How it worked', 'Would the compiler undo it?', 'Where I got to'])
        ->assertSee('8D 04 09 C3')
        ->assertDontSee('View the source code');

    $this->get('/projects')->assertOk()->assertSee('storage/projects/macro-scrambler/0');
    $this->get('/sitemap.xml')->assertOk()->assertSee('/projects/macro-scrambler');
});
