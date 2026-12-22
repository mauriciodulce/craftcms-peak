<?php

namespace App\View\Composers;

use App\Support\Navigation;
use CraftCms\Cms\Entry\Elements\Entry;
use Illuminate\View\View;

/**
 * Shares site-wide data with the layout views (header, footer, navigation).
 *
 * Replaces dulce-site's `global-variables.twig`. Queries run once per request
 * and return empty values while the sections don't exist yet.
 */
class LayoutComposer
{
    public function compose(View $view): void
    {
        $view->with([
            'configuration' => $this->configuration(),
            'browserAppearance' => $this->browserAppearance(),
            'socialMedia' => $this->socialMedia(),
            'mainNavigation' => $this->mainNavigation(),
        ]);
    }

    private function configuration(): ?Entry
    {
        return once(fn () => Entry::find()->section('configuration')->one());
    }

    private function browserAppearance(): ?Entry
    {
        return once(fn () => Entry::find()->section('browserAppearance')->one());
    }

    /**
     * Accounts from the `socialMedia` single, as Peak's `social_media` global
     * builds them: the platform's prefix followed by the handle.
     *
     * @return list<array{type: string, url: string}>
     */
    private function socialMedia(): array
    {
        return once(function (): array {
            $prefixes = [
                'email' => 'mailto:',
                'facebook' => 'https://www.facebook.com/',
                'github' => 'https://www.github.com/',
                'instagram' => 'https://www.instagram.com/',
                'linkedin' => 'https://www.linkedin.com/',
                'mastodon' => '',
                'pinterest' => 'https://www.pinterest.com/',
                'vimeo' => 'https://www.vimeo.com/',
                'x' => 'https://x.com/',
                'youtube' => 'https://www.youtube.com/',
            ];

            $accounts = Entry::find()->section('socialMedia')->one()?->socialMediaSection?->socialMedia?->all() ?? [];
            $handle = fn (Entry $account) => $account->{$account->getType()->handle . 'Handle'};

            return array_values(array_map(fn (Entry $account) => [
                'type' => $account->getType()->handle,
                'url' => ($prefixes[$account->getType()->handle] ?? '') . $handle($account),
            ], array_filter($accounts, fn (Entry $account) => filled($handle($account)))));
        });
    }

    /**
     * Two-level navigation from the `mainNavigation` structure section,
     * normalized to arrays so the views stay free of field logic.
     *
     * @return list<array{title: string, url: ?string, target: ?string, isCurrent: bool, isParent: bool, children: list<array>}>
     */
    private function mainNavigation(): array
    {
        return once(function (): array {
            $items = Entry::find()
                ->section('mainNavigation')
                ->level(1)
                ->with(['children'])
                ->all();

            return array_map(fn (Entry $item) => $this->navItem($item), $items);
        });
    }

    private function navItem(Entry $item): array
    {
        $link = $item->navLink ?? null;
        $url = $link?->getUrl() ?: null;

        $children = array_map(
            fn (Entry $child) => $this->navItem($child),
            $item->getChildren()->all(),
        );

        $isCurrent = Navigation::isCurrent($url);

        return [
            'title' => $item->title,
            'url' => $url,
            'target' => $link?->target,
            'isCurrent' => $isCurrent,
            'isParent' => ! $isCurrent && collect($children)->contains(fn (array $child) => $child['isCurrent']),
            'children' => $children,
        ];
    }
}
