<?php

namespace Core\Controller;

use stdClass;
use Twig\Environment;

abstract class RootController
{
    public array $context = [];
    public int $status = 200;
    public string $content = "";
    public array $headers = [];
    function __construct(
        protected stdClass &$config,
        protected stdClass &$database,
        protected Environment &$twig
    ) {}

    protected function render(?string $name = null)
    {
        if ($name == null)
            return null;
        return $this->twig->render($name, $this->context);
    }
}
