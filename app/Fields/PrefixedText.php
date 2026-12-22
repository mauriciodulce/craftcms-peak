<?php

namespace App\Fields;

use CraftCms\Cms\Field\FieldContext;
use CraftCms\Cms\Field\PlainText;
use CraftCms\Cms\Ui\Contracts\Control;
use CraftCms\Cms\Ui\Controls\Text;
use CraftCms\Cms\Ui\Nodes\Field as UiField;
use CraftCms\Cms\Ui\Ui;
use CraftCms\Cms\Ui\UiContext;
use Override;

use function CraftCms\Cms\t;

/**
 * Plain text with a fixed prefix shown before the input, like the `prepend`
 * option of Statamic's Text fieldtype (used by Peak's social media handles).
 * Only the typed value is stored; the prefix is presentation.
 */
class PrefixedText extends PlainText
{
    public ?string $prefix = null;

    #[Override]
    public static function displayName(): string
    {
        return t('Prefixed Text');
    }

    #[Override]
    public function settingsUi(UiContext $context = new UiContext): Ui
    {
        return parent::settingsUi($context)->add(
            UiField::make(t('Prefix Text'))
                ->instructions(t('Text that should be shown before the input.'))
                ->control(Text::make('prefix')->value($this->prefix)),
        );
    }

    #[Override]
    public function uiControl(FieldContext $context): Control
    {
        $control = parent::uiControl($context);

        if ($control instanceof Text && filled($this->prefix)) {
            $control->prefix(t($this->prefix, category: 'site'));
        }

        return $control;
    }
}
