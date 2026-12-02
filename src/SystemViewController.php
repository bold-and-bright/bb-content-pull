<?php

namespace BB\ContentPull;

use Kirby\Cms\App;
use Kirby\Panel\Controller\View\SystemViewController as CoreSystemViewController;

/**
 * Kirby 6: the core system view is a controller class, so the update status
 * cell of this plugin is set by extending it (Kirby 5: see
 * UpdateApi::systemArea(), which wraps the view closure).
 * Only loaded on Kirby 6.
 */
class SystemViewController extends CoreSystemViewController
{
    public function plugins(): array
    {
        return $this->plugins ??= UpdateApi::decoratePlugins(parent::plugins(), App::instance());
    }
}
