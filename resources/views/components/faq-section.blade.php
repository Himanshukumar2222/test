@props(['faq' => []])
<section class="mt-8">
    <h2 class="mb-3 text-2xl font-bold">Frequently Asked Questions</h2>
    <div class="space-y-3">
        @foreach($faq as $item)
            <details class="rounded border bg-white p-4">
                <summary class="cursor-pointer font-medium">{{ $item['q'] }}</summary>
                <p class="mt-2 text-slate-600">{{ $item['a'] }}</p>
            </details>
        @endforeach
    </div>
</section>
