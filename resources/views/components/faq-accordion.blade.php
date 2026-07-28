@props(['faqs' => []])

@if (!empty($faqs))
    <div class="mt-4 divide-y divide-black/10 rounded-2xl border border-black/10">
        @foreach ($faqs as $i => $faq)
            <div class="zw-faq-item">
                <button type="button" class="zw-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium">
                    <span>{{ $faq['question'] ?? '' }}</span>
                    <svg class="zw-faq-icon size-4 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="zw-faq-panel hidden px-5 pb-4 text-sm text-[#0F172A]/70">
                    {{ $faq['answer'] ?? '' }}
                </div>
            </div>
        @endforeach
    </div>

    @once
        @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.zw-faq-trigger').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var panel = btn.nextElementSibling;
                    var icon = btn.querySelector('.zw-faq-icon');
                    panel.classList.toggle('hidden');
                    icon.style.transform = panel.classList.contains('hidden') ? '' : 'rotate(180deg)';
                });
            });
        });
        </script>
        @endpush
    @endonce
@endif
