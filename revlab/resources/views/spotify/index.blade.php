
@extends('layouts.main')

@section('title', 'revlab radio (fh3 radio actually)')

@section('content')

    <div class="pb-12 border-b border-[#2b2320]">

        <h2 class="font-display text-4xl sm:text-6xl font-bold tracking-tight text-[#f5efe9] leading-[1.05]">
            music from one of the best car games made?
            <span class="italic text-orange-400">yes please.</span>
        </h2>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-10">

        <div class="lg:col-span-8 border border-[#2b2320] bg-[#191513] p-6 sm:p-8">

            <div class="flex items-center justify-between mb-6">

                <span class="font-mono text-xs text-[#7d7068]">
                    All songs from the Forza Horizon 3 radiostations: Horizon Pulse, Horizon Bass Arena, Horizon Block Party, Horizon Hospital Records, Horizon Epitaph Records, Horizon Vagrant Records, Horizon Future Classics AND Horizon Timeless. 
                </span>
            </div>

            <iframe
                src="https://open.spotify.com/embed/playlist/6hu4en3JtGLRUvsU8AXqzz"
                width="100%"
                height="352"
                style="border: 0; border-radius: 12px;"
                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                loading="lazy">
            </iframe>

        </div>

        <div class="lg:col-span-4 lg:pl-6 lg:border-l lg:border-[#2b2320]">

            <p class="font-mono text-xs uppercase tracking-widest text-orange-400 mb-4">
                the soundtrack
            </p>

            <h3 class="font-display text-3xl font-bold text-[#f5efe9] mb-4">
                Forza Horizon, where all car lovers
                <span class="italic text-purple-300">started their journey.</span>
            </h3>

            <p class="text-sm text-[#a89c94] leading-relaxed mb-6">
                Every great car deserves a great soundtrack. Explore the playlist, from one of the best games ever created: FH3. My favourite song? Freedom! '15. Take a listen.</p>

            <a href="https://open.spotify.com/playlist/6hu4en3JtGLRUvsU8AXqzz"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-block px-4 py-2.5 bg-orange-400 hover:bg-orange-300 text-[#120f0e] font-mono text-xs uppercase tracking-wider font-semibold transition-colors">
                Open in Spotify →
            </a>

        </div>

    </div>

@endsection
