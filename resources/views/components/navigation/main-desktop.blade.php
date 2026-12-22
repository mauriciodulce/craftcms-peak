{{--
    @name Main desktop navigation
    @desc Desktop navigation, 2 levels deep, Alpine for the subnav.
--}}

<!-- /components/navigation/main-desktop.blade.php -->
<nav class="hidden md:block" aria-label="{{ \CraftCms\Cms\t('Main navigation desktop', category: 'site') }}">
    <ul class="flex flex-wrap items-center gap-x-8">
        @foreach ($mainNavigation as $item)
            @php($hasChildren = ! empty($item['children']))
            <li
                @if ($hasChildren)
                    x-data="{ subnavOpen: false }"
                    @keyup.escape.stop.prevent="subnavOpen = false"
                    @focusin.window="!$refs.subnav.contains($event.target) && (subnavOpen = false)"
                @endif
                class="relative leading-none"
            >
                <a
                    @class([
                        'flex items-center font-bold text-sm hover:text-primary',
                        'text-primary' => $item['isCurrent'] || $item['isParent'],
                        'text-neutral' => ! ($item['isCurrent'] || $item['isParent']),
                    ])
                    @if ($hasChildren)
                        href="#"
                        @click.prevent="subnavOpen = !subnavOpen"
                        :aria-label="subnavOpen ? @js(\CraftCms\Cms\t('Close sub navigation', category: 'site')) : @js(\CraftCms\Cms\t('Open sub navigation', category: 'site'))"
                        :aria-expanded="subnavOpen"
                    @else
                        href="{{ $item['url'] ?? '#' }}"
                        @if ($item['target']) target="{{ $item['target'] }}" @endif
                    @endif
                    @if ($item['isCurrent']) aria-current="page" @endif
                >
                    {{ $item['title'] }}
                    @if ($hasChildren)
                        <div :class="{ 'scale-y-[-1]': subnavOpen }" class="motion-safe:transition-transform">
                            <x-svg name="chevron_down" class="w-2 ml-1 overflow-visible stroke-current text-neutral" />
                        </div>
                    @endif
                </a>

                @if ($hasChildren)
                    <ul
                        x-show="subnavOpen"
                        x-ref="subnav"
                        class="absolute right-0 mt-2 -ml-3 py-2 px-3 bg-white border border-neutral/10 rounded-sm shadow-sm"
                        @click.outside="subnavOpen = false"
                        x-transition
                        x-cloak
                    >
                        @foreach ($item['children'] as $child)
                            <li>
                                <a
                                    @class([
                                        'whitespace-nowrap py-2 block text-xs font-bold hover:text-primary',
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
</nav>
<!-- End: /components/navigation/main-desktop.blade.php -->
