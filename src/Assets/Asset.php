<?php

namespace TailPress\Framework\Assets;

class Asset
{
    public function __construct(
        public string $path,
        public array $dependencies = [],
        public array|bool|null $args = null
    ) {
        //
    }

    public function path()
    {
        return $this->path;
    }

    public function dependencies()
    {
        return $this->dependencies;
    }

    public function args(): array|bool|null
    {
        return $this->args;
    }
}
