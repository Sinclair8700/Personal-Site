@section('project-image-1-alt', 'A render of the narrow road along Errwood Reservoir in Buxton Hills, with water on the left and trees climbing the hillside on the right.')

@section('project-intro')
<div class="max-w-3xl mt-6 flex flex-col gap-4 leading-7">
    <h2 id="buxton-hills">Buxton Hills</h2>
    <p>
        I started with the Cat &amp; Fiddle road between Buxton and Macclesfield. My first two tracks were a
        14.3 km sprint and a 29.7 km loop. I then joined the roads up so that, at the first crossroads out
        of Buxton, you can carry on up to the pub, turn left for the A54 or turn right for the Goyt Valley
        and Errwood Reservoir.
    </p>
    <p>
        I took the roads from OpenStreetMap and the hills from the Environment Agency's one-metre terrain
        survey. Following the ground too closely would send the car down into the dip under a bridge.
        I filtered those dips out and blended the slopes at junctions.
    </p>
    <p class="text-sm text-white/60">The cover image is a render of the reservoir road in Buxton Hills.</p>
</div>
@endsection

@php
    $photos = asset('images/projects/buxton-hills-and-atlas');
@endphp
<article class="text-white max-w-[1000px] mt-6 flex flex-col gap-4 leading-7
    [&_h2]:mt-6 [&_a]:underline [&_a:hover]:text-purple">

    <div class="flex flex-col sm:flex-row gap-4 items-start">
        <figure class="flex flex-col gap-2 w-full sm:w-3/5">
            <a href="{{ $photos }}/road-guide.webp" target="_blank" rel="noopener">
                <img src="{{ $photos }}/road-guide.webp" width="1800" height="1560" loading="lazy" decoding="async"
                    class="w-full h-auto rounded-lg" alt="High Peak road guide showing the Cat and Fiddle pass, Goyt Valley, forest lanes and the route to Flash. Open the full map.">
            </a>
            <figcaption class="text-sm text-white/60">
                The nine starting points all lead onto the same 72.2 km of roads. The colours on my guide
                show how the routes join up. Open the map for a closer look.
            </figcaption>
        </figure>
        <div class="w-full sm:w-2/5 flex flex-col gap-4">
            <figure class="flex flex-col gap-2">
                <img src="{{ $photos }}/cat-and-fiddle.webp" width="1280" height="720" loading="lazy" decoding="async"
                    class="w-full h-auto rounded-lg" alt="The stone Cat and Fiddle inn beside a bend on the pass.">
                <figcaption class="text-sm text-white/60">The Cat &amp; Fiddle at the top of the pass, 515 m up.</figcaption>
            </figure>
            <figure class="flex flex-col gap-2">
                <img src="{{ $photos }}/buxton-at-dusk.webp" width="1280" height="720" loading="lazy" decoding="async"
                    class="w-full h-auto rounded-lg" alt="An evening view down the road between rows of stone houses with lights in their windows.">
                <figcaption class="text-sm text-white/60">
                    The approach to Buxton at dusk. I used council records to position 122 of the street lamps.
                    Both views are renders from Buxton Hills 0.6.
                </figcaption>
            </figure>
        </div>
    </div>

    <h2 id="atlas-free-drive">Atlas Free Drive</h2>
    <p class="max-w-3xl">
        Buxton Hills loads as one fixed track. For Atlas I kept the local road profiles and scenery, then
        split the world into sections. A Python app follows the car, looks at which roads I could take next
        and builds those sections in the background. A Lua script running in Custom Shaders Patch loads
        them into Assetto Corsa. It checks that there's a surface for the tyres to drive on before opening
        each section.
    </p>
    <p class="max-w-3xl">
        A long drive creates another problem. The further the car gets from the centre of the game world,
        the less precisely the game can represent its position. At about 10 km along either axis, Atlas
        prepares a second copy of the nearby roads. Once all four tyres are on the ground, it moves
        the car and scenery back near the centre, keeping the car's speed and direction.
    </p>
    <p class="max-w-3xl">
        I can start at the Cat &amp; Fiddle or give the app a completely different set of coordinates.
        Midtown Manhattan made a good test. A square just 5.12 km across contains about 390 km of streets
        and 1,773 junctions. I had to work out where to stop painting lane markings, how to round the
        corners and where to put the crossings.
    </p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <figure class="flex flex-col gap-2">
            <a href="{{ $photos }}/midtown.webp" target="_blank" rel="noopener">
                <img src="{{ $photos }}/midtown.webp" width="1440" height="810" loading="lazy" decoding="async"
                    class="w-full h-auto rounded-lg" alt="Looking out of a BMW M3 down a Midtown street lined with tall brick buildings and shops.">
            </a>
            <figcaption class="text-sm text-white/60">Midtown from the driver's seat in Assetto Corsa.</figcaption>
        </figure>
        <figure class="flex flex-col gap-2">
            <a href="{{ $photos }}/junction.webp" target="_blank" rel="noopener">
                <img src="{{ $photos }}/junction.webp" width="1440" height="810" loading="lazy" decoding="async"
                    class="w-full h-auto rounded-lg" alt="A junction seen from above with curved kerbs, pedestrian crossings and a break in the centre lines.">
            </a>
            <figcaption class="text-sm text-white/60">A junction from above. Both screenshots are from the Atlas 0.8 Practice tests.</figcaption>
        </figure>
    </div>

    <h2>Driving over and under the same bridge</h2>
    <p class="max-w-3xl">
        Two roads can cross on a map without ever meeting. Atlas uses the bridge, tunnel and level tags
        to give each road its own driving surface. To check it worked, I sent a BMW M3 E30 over a dual
        carriageway bridge and then along the road underneath it. All four wheels stayed in contact on both
        passes. I also checked the ground height on both levels at 14 crossings.
    </p>
    <p class="max-w-3xl">
        Those were low-speed tests on sections I'd already built. On a live drive the next section can
        still take too long to load, and missing map data can leave a bridge at ground level. Both projects
        are for single-player Practice. The traffic lights are scenery.
    </p>

    <h2>Map and terrain credits</h2>
    <div class="max-w-3xl text-sm text-white/70 flex flex-col gap-2">
        <p>
            Roads, buildings and land cover © <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>
            (ODbL 1.0), via <a href="https://download.geofabrik.de/">Geofabrik</a> and
            <a href="https://openfreemap.org/">OpenFreeMap</a> © <a href="https://openmaptiles.org/">OpenMapTiles</a>
            (<a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>). Route alignment in part via OSRM.
        </p>
        <p>
            Contains Environment Agency information © Environment Agency and/or database right.
            Street lighting data © Derbyshire County Council. Contains public sector information licensed
            under the <a href="https://www.nationalarchives.gov.uk/doc/open-government-licence/version/3/">Open Government Licence v3.0</a>.
            OSTN15 transformation © Ordnance Survey via PROJ.
        </p>
        <p>
            <a href="https://registry.opendata.aws/terrain-tiles/">Mapzen Terrain Tiles</a> via AWS Open Data.
            Distant terrain produced using <a href="https://doi.org/10.5270/ESA-c5d3d65">Copernicus WorldDEM-30</a>
            © DLR e.V. 2010-2014 and © Airbus Defence and Space GmbH 2014-2018 provided under COPERNICUS
            by the European Union and ESA. All rights reserved.
        </p>
    </div>
</article>
