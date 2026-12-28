@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $coupons = $data['coupons'] ?? [];
    $title = $data['title'] ?? ($block['label'] ?? ($messages['page_block_promo_codes'] ?? 'Promo codes'));
    $description = $data['description'] ?? null;
@endphp

<section aria-label="{{ $title }}">
    @include('frontend.components.section-heading', [
        'title' => $title,
        'subtitle' => $description,
    ])

    @if (count($coupons) === 0)
        <p class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">{{ $messages['promo_no_codes'] ?? 'No active promo codes right now.' }}</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($coupons as $coupon)
                @php
                    $code = (string) ($coupon['code'] ?? '');
                    $type = $coupon['type'] ?? null;
                    $value = (int) ($coupon['value'] ?? 0);
                    $minSubtotal = $coupon['min_subtotal_formatted'] ?? null;
                    $maxDiscount = $coupon['max_discount_formatted'] ?? null;
                    $expiresLabel = $coupon['expires_label'] ?? null;

                    if (! empty($coupon['free_shipping'])) {
                        $offer = $messages['promo_free_shipping'] ?? 'Free shipping';
                    } elseif ($type === 'percent') {
                        $offer = __('frontend.promo_percent', ['value' => $value]);
                    } else {
                        $offer = __('frontend.promo_fixed', ['amount' => \App\Support\Price::format($value)]);
                    }
                @endphp

                <article
                    class="relative flex h-full flex-col overflow-hidden rounded-xl border-2 border-dashed border-brand-red/40 bg-white p-5 shadow-sm"
                    x-data="{
                        copied: false,
                        copy(text) {
                            const done = () => {
                                this.copied = true;
                                setTimeout(() => { this.copied = false; }, 2000);
                            };
                            const fallback = () => {
                                const area = document.createElement('textarea');
                                area.value = text;
                                area.setAttribute('readonly', 'readonly');
                                area.style.position = 'absolute';
                                area.style.left = '-9999px';
                                document.body.appendChild(area);
                                area.select();
                                try { document.execCommand('copy'); } catch (e) {}
                                document.body.removeChild(area);
                                done();
                            };
                            if (navigator.clipboard && window.isSecureContext) {
                                navigator.clipboard.writeText(text).then(done).catch(fallback);
                            } else {
                                fallback();
                            }
                        }
                    }"
                >
                    <span class="absolute -right-6 -top-6 h-16 w-16 rounded-full bg-brand-gold/20" aria-hidden="true"></span>

                    <p class="text-sm font-extrabold uppercase tracking-wide text-brand-red">{{ $offer }}</p>

                    <div class="mt-3 rounded-lg border border-dashed border-brand-red/50 bg-red-50/60 px-3 py-2.5 text-center">
                        <span class="block select-all break-all text-xl font-black tracking-wider text-brand-navy">{{ $code }}</span>
                    </div>

                    <button
                        type="button"
                        class="mt-3 inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-brand-red px-3 py-2 text-xs font-bold uppercase tracking-wide text-white transition-colors hover:bg-brand-red-dark"
                        @click="copy(@js($code))"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="9" y="9" width="13" height="13" rx="2" />
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                        </svg>
                        <span x-text="copied ? @js($messages['promo_copied'] ?? 'Copied') : @js($messages['promo_copy'] ?? 'Copy code')">{{ $messages['promo_copy'] ?? 'Copy code' }}</span>
                    </button>
                    <span class="sr-only" role="status" aria-live="polite" x-text="copied ? @js($messages['promo_copied'] ?? 'Copied') : ''"></span>

                    @if ($minSubtotal || $maxDiscount || $expiresLabel)
                        <div class="mt-3 space-y-1 border-t border-slate-100 pt-3 text-xs text-slate-500">
                            <p class="font-bold uppercase tracking-wide text-slate-600">{{ $messages['promo_conditions'] ?? 'Conditions' }}</p>
                            @if ($minSubtotal)
                                <p>{{ __('frontend.promo_min_order', ['amount' => $minSubtotal]) }}</p>
                            @endif
                            @if ($maxDiscount)
                                <p>{{ __('frontend.promo_max_discount', ['amount' => $maxDiscount]) }}</p>
                            @endif
                            @if ($expiresLabel)
                                <p>{{ __('frontend.promo_expires', ['date' => $expiresLabel]) }}</p>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
