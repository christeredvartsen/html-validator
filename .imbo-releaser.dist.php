<?php declare(strict_types=1);

use ImboReleaser\Config;

return new class extends Config {
    public function gitHubRepository(): ?string
    {
        return 'christeredvartsen/html-validator';
    }

    public function branch(): ?string
    {
        return 'main';
    }

    protected function initialVersionString(): string
    {
        return 'v3.0.0';
    }
};
