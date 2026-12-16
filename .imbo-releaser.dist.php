<?php declare(strict_types=1);

use ImboReleaser\Config;
use ImboReleaser\TagPrefix;

return new class extends Config {
    public function gitHubRepository(): ?string
    {
        return 'christeredvartsen/html-validator';
    }

    public function branch(): ?string
    {
        return 'main';
    }

    public function tagPrefix(): TagPrefix
    {
        return TagPrefix::V;
    }
};
