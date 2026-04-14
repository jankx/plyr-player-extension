<?php

namespace Jankx\Extensions\PlyrPlayer;

use Jankx\Extensions\AbstractExtension;

class PlyrPlayerExtension extends AbstractExtension
{
    public function init(): void
    {
    }

    public function register_hooks(): void
    {
        add_action('jankx/gutenberg/register-blocks', [$this, 'register_extension_blocks'], 10, 2);
    }

    public function register_extension_blocks($repository, $app): void
    {
        $blocks = ["PlyrPlayerBlock"];

        foreach ($blocks as $blockClass) {
            require_once __DIR__ . '/includes/Blocks/' . $blockClass . '.php';
            $fullClass = 'Jankx\Extensions\PlyrPlayer\\Blocks\\' . $blockClass;
            $block = $app->make($fullClass);
            $blockId = basename($block->getBlockId());
            $block->setBlockPath($this->get_extension_path() . '/assets/blocks/' . $blockId);
            $repository->registerBlock($block);
        }
    }
}
