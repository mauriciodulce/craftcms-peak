{{--
    @name Toolbar
    @desc The toolbar component displaying debug information in the local environment.
    @param entry Optional current entry; shows an edit link for logged-in users.
--}}
@props(['entry' => null])

<!-- /components/layout/toolbar.blade.php -->
@if (app()->isLocal())
    @php($editUrl = $currentUser && $entry ? $entry->getCpEditUrl() : null)
    <aside
        class="fixed z-50 bottom-1 right-1 flex text-xs divide-x divide-white shadow-sm divide-solid motion-safe:transition-opacity hover:opacity-100 has-[button:focus,a:focus]:opacity-100"
        x-show="!toolbarTrashed"
        x-data="{
            toolbarVisible: $persist(true).as('toolbarVisible'),
            toolbarTrashed: $persist(false).using(sessionStorage).as('toolbarTrashed')
        }"
        x-ref="toolbar"
        :class="{ 'opacity-100': toolbarVisible, 'opacity-0': !toolbarVisible }"
        x-cloak
    >
        <span title="Current Tailwind breakpoint" class="flex items-center p-2 space-x-1 text-yellow-800 bg-yellow-200">
            <x-svg name="breakpoint" class="w-4 h-4 fill-current" />
            <span class="breakpoint"></span>
        </span>

        @if ($editUrl)
            <a href="{{ $editUrl }}" title="Edit entry in CP" aria-label="Edit entry in CP" target="_blank" class="flex items-center p-2 space-x-1 text-gray-800 bg-gray-200 hover:bg-gray-300">
                <x-svg name="edit" class="w-4 h-4 fill-current" />
                <span>Edit</span>
            </a>
        @endif

        <button
            @click="toolbarVisible = !toolbarVisible"
            title="Toggle toolbar visibility" aria-label="Toggle toolbar visibility" class="flex items-center justify-center px-2 text-gray-800 bg-gray-200 hover:bg-gray-300"
        >
            <div x-show="!toolbarVisible">
                <x-svg name="invisible" class="w-5 h-5 fill-current" />
            </div>
            <div x-show="toolbarVisible">
                <x-svg name="visible" class="w-5 h-5 fill-current" />
            </div>
        </button>

        <button
            @click="toolbarTrashed = true"
            title="Remove toolbar for the duration of the current session" aria-label="Remove toolbar for the duration of the current session" class="flex items-center justify-center px-2 bg-gray-200 hover:bg-gray-300"
        >
            <x-svg name="trash" class="w-4 h-4 text-yellow-800 stroke-current" />
        </button>
    </aside>
@endif
<!-- End: /components/layout/toolbar.blade.php -->
