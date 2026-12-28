@section('project-figure')
<figure id="ease-demo">
    {!! file_get_contents(resource_path('views/projects/projects/ease-room-booking/main.svg')) !!}
    <figcaption class="mt-2 text-sm text-white/70">
        <div hidden>
            <div class="flex justify-between items-center gap-2">
                <label for="booking-hours" class="text-white font-semibold">Booking length</label>
                <output for="booking-hours">36 hours</output>
            </div>
            <input class="w-full cursor-pointer" style="accent-color: #94baff; height: 32px" type="range"
                id="booking-hours" min="1" max="72" value="36">
        </div>
        Sample business invoice using the rates from my coursework.
    </figcaption>
</figure>
<script>
    (() => {
        const demo = document.getElementById('ease-demo');
        const slider = demo.querySelector('input');
        const money = new Intl.NumberFormat('en-GB', {style: 'currency', currency: 'GBP'});
        function calculate() {
            const hours = slider.valueAsNumber;
            const duration = hours + (hours === 1 ? ' hour' : ' hours');
            const room = 150 * hours / 24;
            const extras = 15 * Math.ceil(hours / 24);
            const total = money.format(room + extras);
            demo.querySelector('#ease-duration').textContent = duration;
            demo.querySelector('#ease-room').textContent = money.format(room);
            demo.querySelector('#ease-extras').textContent = money.format(extras);
            demo.querySelector('#ease-total').textContent = total;
            demo.querySelector('output').value = duration;
            const summary = duration + '. Standard room ' + money.format(room) +
                ', decorations ' + money.format(extras) + ', total ' + total;
            slider.setAttribute('aria-valuetext', summary);
            demo.querySelector('#ease-title').textContent = 'Example EASE invoice for ' + summary;
        }
        slider.addEventListener('input', calculate);
        calculate();
        demo.querySelector('[hidden]').hidden = false;
    })();
</script>
@endsection

@section('project-intro')
<article class="text-white max-w-3xl mt-6 flex flex-col gap-4 leading-7
    [&_code]:bg-white/10 [&_code]:px-1 [&_code]:rounded [&_code]:text-[0.9em]">
    <h2>Booking a room</h2>
    <p>
        I built EASE in 2021 using PHP, JavaScript and an Oracle database. The first thing a member of
        staff does is pick a branch, a customer and the times they want the room for. Two customers
        asking for the same times can get different lists of rooms.
    </p>
    <p>
        A standard customer can only book a standard room. A business customer can book any room type.
        Once you've picked a room, the form looks up the extras available for that type of room.
        Changing the room clears the old selection.
    </p>

    <h2>What an extra hour costs</h2>
    <p>
        I used two different rules to work out the invoice for a business customer. The room costs
        £150 a day in this example, charged in proportion to the time booked. Decorations cost £15
        for each day or part of a day.
    </p>
    <p>
        A 24-hour booking comes to £165. Keep the room for one more hour and the bill goes up by
        £21.25. That's £6.25 for the extra hour and another £15 for the second day of decorations.
        Staff can look up a customer's unpaid invoices and record the date each one was paid.
    </p>

    <h2>How the 14 tables fit together</h2>
    <p>
        A single booking can have several extras, and the same extra can appear on lots of bookings.
        I used a table called <code>BookingExtras</code> to store those pairs of IDs. I used the same
        idea for suppliers and branches, so I could look up who supplied a branch without keeping
        several copies of each supplier's details.
    </p>
</article>
@endsection
