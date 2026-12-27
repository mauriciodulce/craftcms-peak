{{--
    @name Consent gate
    @desc An extendable consent gate. Embeds wait for consent when the consent banner manages them.
    @param aspectRatio Aspect ratio class. Defaults to `aspect-video`.
    @param class Add custom CSS classes.
    @param explainerAccept The text explaining that embeds will be accepted. Displayed when the consent banner is visible.
    @param explainerOpen The text explaining that the consent banner will be opened. Displayed when the consent banner is hidden.
    @slot append Content rendered after the embed (a caption, for example).
--}}
@props(['aspectRatio' => 'aspect-video', 'class' => '', 'explainerAccept' => null, 'explainerOpen' => null])
@php($consentEmbeds = \MauricioDulce\PeakSeo\Support\Trackers::gatesEmbeds())

<!-- /components/consent-gate.blade.php -->
<div @if ($consentEmbeds) x-data @endif class="{{ $class }}">
    <div @class(['relative', $aspectRatio])>
        @if ($consentEmbeds)
            <div
                x-show="!$store.consentBanner.getConsent() || !$store.consentBanner.getConsentValue('embeds')"
                class="absolute z-10 inset-0 p-6 flex justify-center items-center bg-neutral/10 text-neutral/80"
            >
                <a @click.prevent="!$store.consentBanner.getConsent() ? $store.consentBanner.accept('embeds') : $store.consentBanner.revokeConsent()" href="#" class="underline">
                    <span x-show="!$store.consentBanner.getConsent()">{{ $explainerAccept ?? \CraftCms\Cms\t('Give consent to third party embeds to view this content.', category: 'craftcms-peak-seo') }}</span>
                    <span x-show="$store.consentBanner.getConsent()">{{ $explainerOpen ?? \CraftCms\Cms\t('Open consent banner to accept embeds.', category: 'craftcms-peak-seo') }}</span>
                </a>
            </div>
            <template x-if="$store.consentBanner.getConsent() && $store.consentBanner.getConsentValue('embeds')">
                {{ $slot }}
            </template>
        @else
            {{ $slot }}
        @endif
    </div>

    {{ $append ?? '' }}
</div>
<!-- End: /components/consent-gate.blade.php -->
