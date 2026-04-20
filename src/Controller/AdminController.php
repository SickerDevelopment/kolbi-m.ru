<?php

namespace Core\Controller;

class AdminController extends RootController
{
    public function main()
    {
        $this->context["title"] = "Панель управления";
        $this->context["file"] = "pages/admin_home.twig";
        $this->content = $this->twig->render("admin.twig", $this->context);
    }
    public function login()
    {
        $this->context["title"] = "Авторизация в Панель управления";
        $this->context["file"] = "pages/admin_login.twig";
        $this->context["styles"] = ["admin_login.css"];
        $this->content = $this->twig->render("admin_empty.twig", $this->context);
    }
}
