<?php

namespace Portailpro\PaginatorBundle\Twig;

use Portailpro\PaginatorBundle\Paginator\Paginator;

class PaginatorExtension extends \Twig_Extension
{
    public function getFunctions()
    {
        return [
            new \Twig_SimpleFunction('render_paginator', [$this, 'render'], [
                'is_safe' => ['html'],
                'needs_environment' => true,
            ]),
        ];
    }

    public function render(\Twig_Environment $twig, Paginator $paginator, $route = null, array $route_parameters = null)
    {
        return $twig->render('PortailproPaginatorBundle::paginator.html.twig', [
            'paginator' => $paginator,
            'route' => $route,
            'route_parameters' => $route_parameters,
        ]);
    }

    public function getName()
    {
        return 'portailpro_paginator_extension';
    }
}

