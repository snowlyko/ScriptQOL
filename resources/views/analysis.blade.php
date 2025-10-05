<!DOCTYPE html>
<html lang="en" data-theme="night">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScriptQOL - The Definitive Screenplay Analysis Suite</title>
    <!-- DaisyUI & Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.1/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://rsms.me/">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style>
        html { font-family: 'Inter', sans-serif; }
        @supports (font-variation-settings: normal) {
            html { font-family: 'Inter var', sans-serif; }
        }
        .tab-content {
            border-top: none;
            background-color: hsl(var(--b2)); /* Slightly different bg for tab content */
        }
        .tabs-lifted > .tab-active {
            background-color: hsl(var(--b2));
        }
        .prose h4 { margin-top: 1.25em; margin-bottom: 0.5em; }
        .prose p { margin-top: 0.25em; }
    </style>
</head>
<body class="bg-base-100">

    <div class="min-h-screen">
        <main class="py-10 md:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl text-base-content">
                        Script<span class="text-primary">QOL</span>
                    </h1>
                    <p class="mt-4 max-w-2xl mx-auto text-xl text-base-content/70">
                        The definitive analysis suite for the modern screenwriter.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:items-start">
                    <!-- Left Column: Input & Narrative Analysis -->
                    <div class="space-y-8">
                        <!-- Input Card -->
                        <div class="card bg-base-200 shadow-xl border border-base-300/50">
                             <div class="card-body">
                                 <h2 class="card-title text-2xl mb-4">Analyze Script</h2>
                                 <form action="{{ route('analysis.analyze') }}" method="POST" id="analysis-form">
                                    @csrf
                                    <div class="form-control mb-4">
                                        <textarea
                                            name="script_text"
                                            id="script_text"
                                            rows="15"
                                            class="textarea textarea-bordered h-auto text-base bg-base-300"
                                            placeholder="INT. COFFEE SHOP - DAY..."
                                        >{{ session('script_text', old('script_text')) }}</textarea>
                                    </div>
                                    <div class="card-actions justify-end">
                                        <button type="submit" class="btn btn-primary btn-block text-base">
                                            <span class="loading loading-spinner loading-sm hidden"></span>
                                            Analyze
                                        </button>
                                    </div>
                                </form>
                             </div>
                        </div>

                        <!-- Narrative Analysis Card -->
                        @if (session('results'))
                            @php $results = session('results'); @endphp
                             <div class="card bg-base-200 shadow-xl border border-base-300/50">
                                <div class="card-body">
                                    <h3 class="card-title text-2xl">Narrative Analysis</h3>
                                    
                                    <!-- AI Storyboard Image -->
                                    @if(!empty($results['analyses']['storyboard_image']))
                                        <div class="mb-6 rounded-lg overflow-hidden">
                                            <img src="data:image/png;base64,{{ $results['analyses']['storyboard_image'] }}" alt="AI Generated Storyboard" class="w-full h-auto">
                                        </div>
                                    @else
                                        <div class="skeleton w-full h-64 mb-6 flex items-center justify-center">
                                            <span class="text-base-content/50">Generating storyboard...</span>
                                        </div>
                                    @endif

                                    <!-- Three-Act Structure -->
                                    <div class="space-y-4 text-base-content/90 prose max-w-none">
                                        @php
                                            $structureText = $results['analyses']['story_structure'] ?? 'Analysis not available.';
                                            $lines = preg_split("/\r\n|\n|\r/", $structureText);
                                        @endphp
                                        @foreach($lines as $line)
                                            @php $trimmedLine = trim($line); @endphp
                                            @if(empty($trimmedLine)) @continue @endif
                                            @if(Str::startsWith($trimmedLine, ['**Act']))
                                                <h4 class="font-bold text-lg pt-2 !mb-1 text-primary">{!! preg_replace('/\*\*(.*?)\*\*/', '$1', e($trimmedLine)) !!}</h4>
                                            @elseif(Str::startsWith($trimmedLine, ['- ']))
                                                <p class="pl-4 !my-0">{{ e(Str::after($trimmedLine, '- ')) }}</p>
                                            @elseif(Str::contains($trimmedLine, ['**']))
                                                 <p class="pl-4 !my-1">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong class="text-secondary">$1</strong>', e($trimmedLine)) !!}</p>
                                            @else
                                                <p class="pl-4">{{ e($trimmedLine) }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Right Column: Scores & Breakdowns -->
                    <div class="space-y-8">
                        @if (session('results'))
                            @php $results = session('results'); @endphp
                            <!-- Scores Card -->
                            <div class="card bg-base-200 shadow-xl border border-base-300/50">
                                <div class="card-body">
                                    <h2 class="card-title text-2xl mb-6">Analysis Report</h2>
                                    <div class="space-y-6">
                                        <div>
                                            <div class="flex justify-between items-end mb-1">
                                                <span class="font-bold text-lg">Overall Score</span>
                                                <span class="font-bold text-xl text-primary">{{ $results['scores']['overall'] ?? 'N/A' }} / 10</span>
                                            </div>
                                            <progress class="progress progress-primary w-full" value="{{ ($results['scores']['overall'] ?? 0) * 10 }}" max="100"></progress>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                                            @foreach(['Formatting', 'Structure', 'Character', 'Dialogue'] as $scoreType)
                                            @php
                                                $scoreKey = strtolower($scoreType);
                                                $colorClass = ['accent', 'secondary', 'info', 'warning'][array_search($scoreType, ['Formatting', 'Structure', 'Character', 'Dialogue'])];
                                            @endphp
                                            <div>
                                                <div class="flex justify-between items-end mb-1">
                                                    <span class="font-semibold">{{ $scoreType }}</span>
                                                    <span class="font-medium text-base-content/70">{{ $results['scores'][$scoreKey] ?? 'N/A' }}</span>
                                                </div>
                                                <progress class="progress progress-{{ $colorClass }} w-full" value="{{ ($results['scores'][$scoreKey] ?? 0) * 10 }}" max="100"></progress>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Score Breakdowns Card -->
                            <div class="card bg-base-200 shadow-xl border border-base-300/50">
                                <div class="card-body">
                                    <h3 class="card-title text-2xl mb-4">Score Breakdowns</h3>
                                    <div role="tablist" class="tabs tabs-lifted tabs-lg">
                                        @foreach(['Formatting', 'Structure', 'Character', 'Dialogue'] as $key => $tabName)
                                            <input type="radio" name="score_tabs" role="tab" class="tab" aria-label="{{ $tabName }}" {{ $key == 0 ? 'checked' : '' }} />
                                            <div role="tabpanel" class="tab-content bg-base-300/50 p-6">
                                                <div class="space-y-4 text-base-content/90">
                                                     @foreach(explode("\n", $results['analyses'][strtolower($tabName)] ?? 'Analysis not available.') as $line)
                                                        @if(trim($line))
                                                            @php
                                                                $parts = explode(':', $line, 2);
                                                                $mainPoint = trim($parts[0]);
                                                                $subPoint = isset($parts[1]) ? trim($parts[1]) : '';
                                                            @endphp
                                                            <div>
                                                                <p class="font-semibold text-base-content">{{ $mainPoint }}</p>
                                                                @if($subPoint)
                                                                    <p class="pl-4 opacity-80">{{ $subPoint }}</p>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                           <div class="card bg-base-200 shadow-xl border border-base-300/50 lg:col-span-2">
                                <div class="card-body text-center py-20">
                                    <div class="mx-auto h-24 w-24 text-base-content/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                    </div>
                                    <h3 class="mt-2 font-semibold text-lg">Awaiting Script</h3>
                                    <p class="mt-1 text-base-content/70">Your advanced report will appear here once you analyze a script.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        document.getElementById('analysis-form').addEventListener('submit', function(e) {
            const button = e.target.querySelector('button[type="submit"]');
            const spinner = button.querySelector('.loading');
            if(spinner) {
                spinner.classList.remove('hidden');
                button.classList.add('btn-disabled');
                button.disabled = true;
            }
        });
    </script>
</body>
</html>

