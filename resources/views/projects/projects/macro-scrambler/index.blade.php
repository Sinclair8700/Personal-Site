@section('project-image-1-alt', 'The scrambler picks definitions from macros-sample.h to produce two versions of macros.h, one for build A and one for build B.')

@section('project-intro')
<div class="max-w-3xl mt-6 flex flex-col gap-4 leading-7 break-words
    [&_code]:bg-white/10 [&_code]:px-1 [&_code]:rounded [&_code]:text-[0.9em]">
    <h2>How it worked</h2>
    <p>
        I wanted both builds to behave exactly the same way, and I only wanted one copy of the source
        code to look after. The C++ preprocessor already replaces macros with code before the compiler
        sees it, so I thought I'd try changing the definitions between builds.
    </p>
    <p>
        I wrote a little command-line tool in C++ that looked through my source files for numbered macros.
        For instance, I could write <code>SIF1</code> in place of one <code>if</code> and <code>SIF2</code>
        in place of the next. For each number, the tool picked a definition at random from a template.
        It wrote the definitions to a header file called <code>macros.h</code>.
    </p>
    <p>
        One quirk was that I started counting from one again in each file. If I used <code>SIF1</code>
        in two different files, both got the same definition for that build. I later added the option
        to reuse the random seed so I could repeat the same choices.
    </p>
</div>
@endsection

<article class="text-white max-w-3xl flex flex-col gap-4 leading-7 break-words
    [&_h2]:mt-6 [&_code]:bg-white/10 [&_code]:px-1 [&_code]:rounded [&_code]:text-[0.9em]">
    <h2>Would the compiler undo it?</h2>
    <p>
        Some of my definitions did an extra calculation just before the <code>if</code> and threw the answer
        away. An optimising compiler can spot that and leave the calculation out altogether. Even when the
        program uses the answer, two ways of working it out can end up identical.
    </p>
    <p>
        As a separate test for this write-up, I compiled two tiny functions that double an unsigned integer.
        One returned <code>n + n</code> and the other returned <code>n * 2</code>. With Microsoft's C++
        compiler (MSVC 19.44) targeting x64 with <code>/O2</code>, both came out at exactly the same four
        bytes, <code>8D 04 09 C3</code>. The first three double the number and the last one returns to the caller.
    </p>

    <h2>Where I got to</h2>
    <p>
        I also started experimenting with changing a compiled DLL directly. I left that part unfinished.
        The scrambler could generate different C++ source. The two questions I left open were how much
        of that variation survived a full Release build and whether every version behaved the same way.
    </p>
</article>
