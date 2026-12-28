@section('project-image-1-alt', 'Fusion 360 model of the dashboard enclosure with the gear display recess on the left, shift light strip in the centre and LCD and button cutouts on the right.')
@section('project-image-2-alt', 'Exploded view showing how the two side panels slide onto the centre section, with the lid raised and the shift light cover removed.')

@section('shift-light-demo')
<figure id="rig-demo" class="max-w-sm mt-4">
    {!! file_get_contents(resource_path('views/projects/projects/sim-rig-dashboard/main.svg')) !!}
    <figcaption class="mt-2 text-sm text-white/70">
        <div hidden>
            <div class="flex justify-between items-center gap-2">
                <label for="engine-speed" class="text-white font-semibold">Engine speed</label>
                <output for="engine-speed">6,400 rpm</output>
            </div>
            <input class="w-full cursor-pointer" style="accent-color: #65e7a3; height: 32px" type="range"
                id="engine-speed" min="1000" max="7500" step="100" value="6400">
        </div>
        Dashboard illustration with simulated readings in fourth gear.
    </figcaption>
</figure>
<script>
    (() => {
        const demo = document.getElementById('rig-demo');
        const slider = demo.querySelector('input');
        const lights = demo.querySelectorAll('#shift-lights use');
        const format = new Intl.NumberFormat('en-GB');
        function display() {
            const rpm = slider.valueAsNumber;
            const mph = Math.round(rpm / 80);
            const count = Math.max(0, Math.min(lights.length, Math.floor((rpm - 3000) / 4000 * lights.length)));
            const reading = format.format(rpm) + ' rpm';
            demo.querySelector('#rig-revs').textContent = 'Revs: ' + rpm;
            demo.querySelector('#rig-speed').textContent = 'Speed: ' + mph + 'mph';
            lights.forEach((light, i) => light.setAttribute('opacity', i < count ? '1' : '0'));
            demo.querySelector('output').value = reading;
            const summary = reading + ', ' + mph + ' mph, ' + count + ' of 13 shift lights on';
            slider.setAttribute('aria-valuetext', summary);
            demo.querySelector('#rig-title').textContent = 'Illustration of fourth gear at ' + summary;
        }
        slider.addEventListener('input', display);
        display();
        demo.querySelector('[hidden]').hidden = false;
    })();
</script>
@endsection

@section('project-intro')
<article class="text-white max-w-3xl mt-6 flex flex-col gap-4 leading-7">
    <h2>Fitting it round the wheel</h2>
    <p>
        I designed the enclosure in Fusion 360. The gear display sits on the left and the LCD fits
        above the buttons on the right. That leaves the space just above the wheel for the shift
        lights, where I can see them out of the corner of my eye.
    </p>
    <p>
        The renders show the enclosure together and in pieces. The two sides slide onto the centre
        section and the lid fits over the joints.
    </p>

    <h2>When to change gear</h2>
    <p>
        I can put an exact rev count on the LCD, but I don't want to be reading a number halfway round
        a bend. That's what the row of lights is for. The first five light up green, the next four red
        and the last four purple. When the strip fills up it's time to change gear.
    </p>
    <p>
        The PC sends the Arduino two rev limits along with the current readings. The sketch uses the
        gap between those limits to work out how many lights to switch on. In the demo the lower
        limit is 3,000 rpm and all 13 lights are on at 7,000 rpm.
    </p>
    <details>
        <summary class="cursor-pointer font-semibold">Try the shift lights</summary>
        @yield('shift-light-demo')
    </details>

    <h2>Getting the readings onto the dash</h2>
    <p>
        I wrote the firmware in C++ using the Arduino libraries. The PC sends one line of JSON at a time
        over a serial connection. The Arduino converts the speed from kilometres per hour to miles per
        hour and rounds it to fit on the second row of a 16 by 2 character LCD.
    </p>
    <p>
        I check the displays every tenth of a second and only redraw the LCD when the revs or the
        rounded speed change. The gear has its own display. The incoming value for first gear is 2,
        as 0 and 1 are already taken by reverse and neutral.
    </p>

    <h2>When I'm not driving</h2>
    <p>
        An infrared remote switches the LCD between the telemetry and a clock with a temperature reading
        from a thermistor. I also wired in an engine start button. Pressing and releasing it sends two
        separate events back to the PC, even with the display switched off.
    </p>
</article>
@endsection
