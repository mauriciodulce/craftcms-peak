{{--
    @name Main mobile navigation
    @desc Mobile navigation, 2 levels deep, Alpine with focus trap and collapse.
--}}

<!-- /components/navigation/main-mobile.blade.php -->
<nav
    x-data="{ mobileNavOpen: false }"
    class="md:hidden"
    aria-label="{{ \CraftCms\Cms\t('Main navigation mobile', category: 'site') }}"
    x-trap.inert.noscroll.noautofocus="mobileNavOpen"
    @keyup.escape.stop.prevent="mobileNavOpen = false"
    x-cloak
>
    <button
        @click.prevent.stop="mobileNavOpen = !mobileNavOpen"
        class="fixed bottom-0 right-0 z-30 flex items-center justify-center w-16 h-16 mr-8 text-xs font-bold text-white mb-safe rounded-sm bg-primary"
        :aria-label="mobileNavOpen ? @js(\CraftCms\Cms\t('Close navigation', category: 'site')) : @js(\CraftCms\Cms\t('Open navigation', category: 'site'))"
        :aria-expanded="mobileNavOpen"
        x-text="mobileNavOpen ? @js(\CraftCms\Cms\t('Close', category: 'site')) : @js(\CraftCms\Cms\t('Menu', category: 'site'))"
    ></button>

    <div
        class="fixed inset-0 z-20 pt-8 px-8 pb-12 flex flex-col justify-end bg-white"
        x-show="mobileNavOpen"
        x-transition.origin.bottom.right
    >
        <ul class="flex flex-col py-2 gap-y-4 overflow-auto">
            @foreach ($mainNavigation as $item)
                @php($hasChildren = ! empty($item['children']))
                <li
                    @if ($hasChildren)
                        x-data="{ subnavOpen: $root.querySelector('[aria-current=page]') ? true : false }"
                        @focusin.window="!$refs.subnav.contains($event.target) && (subnavOpen = false)"
                    @endif
                    class="leading-none"
                >
                    <a
                        @class([
                            'w-full py-2 flex items-center gap-x-1 text-lg font-bold hover:text-primary',
                            'text-primary' => $item['isCurrent'] || $item['isParent'],
                            'text-neutral' => ! ($item['isCurrent'] || $item['isParent']),
                        ])
                        @if ($hasChildren)
                            href="#"
                            @click.prevent="subnavOpen = !subnavOpen"
                            @click.outside="subnavOpen = false"
                            :aria-label="subnavOpen ? @js(\CraftCms\Cms\t('Close sub navigation', category: 'site')) : @js(\CraftCms\Cms\t('Open sub navigation', category: 'site'))"
                            :aria-expanded="subnavOpen"
                        @else
                            href="{{ $item['url'] ?? '#' }}"
                            @if ($item['target']) target="{{ $item['target'] }}" @endif
                        @endif
                        @if ($item['isCurrent']) aria-current="page" @endif
                    >
                        <span>{{ $item['title'] }}</span>
                        @if ($hasChildren)
                            <div :class="{ 'scale-y-[-1]': subnavOpen }" class="motion-safe:transition-transform">
                                <x-svg name="chevron_down" class="w-2 ml-1 overflow-visible stroke-current text-neutral" />
                            </div>
                        @endif
                    </a>

                    @if ($hasChildren)
                        <ul x-show="subnavOpen" x-ref="subnav" class="flex flex-col items-stretch gap-y-2" x-collapse>
                            @foreach ($item['children'] as $child)
                                <li @class(['mt-2' => $loop->first])>
                                    <a
                                        @class([
                                            'block py-2 whitespace-nowrap font-bold hover:text-primary',
                                            'text-primary' => $child['isCurrent'],
                                            'text-neutral' => ! $child['isCurrent'],
                                        ])
                                        href="{{ $child['url'] ?? '#' }}"
                                        @if ($child['target']) target="{{ $child['target'] }}" @endif
                                        @if ($child['isCurrent']) aria-current="page" @endif
                                    >
                                        {{ $child['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</nav>
<!-- End: /components/navigation/main-mobile.blade.php -->
