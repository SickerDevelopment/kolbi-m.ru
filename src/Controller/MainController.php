<?php

namespace Core\Controller;

class MainController extends RootController
{
    public function main()
    {
        $this->context["title"] = "Главная";
        $this->context["file"] = "pages/home.twig";
        $this->content = $this->twig->render("main.twig", $this->context);
    }
}
