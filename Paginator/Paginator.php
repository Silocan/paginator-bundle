<?php

namespace Portailpro\PaginatorBundle\Paginator;

use Doctrine\ORM\Query;
use Doctrine\ORM\Tools\Pagination\Paginator as DoctrinePaginator;
use Symfony\Component\Routing\RouterInterface;

class Paginator implements \Iterator
{
    const LIMIT = 10;

    /**
     * @var RouterInterface l'objet de routing
     */
    private $router;

    /**
     * @var int la limite sur le nombre de résultat
     */
    private $limit;

    /**
     * @var string le nom du parameter de gestion des pages
     */
    private $page_parameter_name;

    /**
     * @var Query La requête à paginer
     */
    private $query;

    /**
     * @var DoctrinePaginator Le paginator de doctrine
     */
    private $doctrine_paginator;

    /**
     * @var \ArrayIterator L'iterator de doctrine
     */
    private $iterator;

    /**
     * @var int la page courante
     */
    private $current_page = 1;

    /**
     * @var int le nombre total de résultat
     */
    private $count;

    /**
     * @var null la route à utiliser pour la pagination
     */
    private $route = null;

    /**
     * @var array les arguments de la route à utiliser pour la pagination
     */
    private $route_parameters = [];

    /**
     * @param RouterInterface $router l'objet de routing
     * @param int $limit la limite sur le nombre de résultat
     * @param string $page_parameter_name le nom du parameter de gestion des pages
     */
    public function __construct(RouterInterface $router, $limit = self::LIMIT, $page_parameter_name = 'page')
    {
        $this->router = $router;
        $this->limit = $limit;
        $this->page_parameter_name = $page_parameter_name;
    }

    /**
     * Initialisation de la requête à paginer
     * @param Query $query
     * @return $this
     */
    public function setQuery(Query $query)
    {
        $this->query = $query;
        return $this;
    }

    /**
     * Défini la page courante
     * @param int $current_page
     * @return $this
     */
    public function setCurrentPage($current_page)
    {
        $this->current_page = (int)$current_page;
        return $this;
    }

    /**
     * Défini le nombre limit d'élément par page
     * @param int $limit
     * @return $this
     */
    public function setLimit($limit)
    {
        $this->limit = (int)$limit;
        return $this;
    }

    /**
     * Défini le nom du parameter de gestion des pages
     * @param string $page_parameter_name
     * @return $this
     */
    public function setPageParameterName($page_parameter_name)
    {
        $this->page_parameter_name = $page_parameter_name;
        return $this;
    }

    /**
     * Define the default routing parameters
     *
     * @param $route
     * @param array $route_parameters
     * @return $this
     */
    public function setRouting($route, array $route_parameters = [])
    {
        $this->route = $route;
        $this->route_parameters = $route_parameters;
        return $this;
    }

    /**
     * Retourne le nombre d'élément au total de la requête
     * @return int
     */
    public function count()
    {
        $this->initQuery();
        return $this->count;
    }

    /**
     * Retourne la page courante
     * @return int
     */
    public function currentPage()
    {
        return $this->current_page;
    }

    /**
     * Retourne le nombre total de page disponible
     * @return int
     */
    public function nbPages()
    {
        return (int)ceil($this->count() / $this->limit);
    }

    /**
     * Indique si l'on est sur la première page
     * @return bool
     */
    public function isFirstPage()
    {
        return 1 === $this->current_page;
    }

    /**
     * Indique si l'on est sur la dernière page
     * @return bool
     */
    public function isLastPage()
    {
        return $this->nbPages() === $this->current_page;
    }

    /**
     * @param int $page le numéro de la page voulu
     * @param string|null $route la route de destination
     * @param array $route_parameters les arguments supplémentaire de la route de destination
     * @param bool $absolute indique si l'on souhaite une URL absolue
     * @return string l'URL voulue
     * @throws \InvalidArgumentException si la route et la route par défault ne sont pas définie
     */
    public function getRoute($page, $route = null, array $route_parameters = null, $absolute = false)
    {
        if (null === $route) {
            if (null === $this->route) {
                throw new \InvalidArgumentException('route must be define');
            }

            $route = $this->route;
        }

        if (null === $route_parameters) {
            $route_parameters = $this->route_parameters;
        }

        $route_parameters[$this->page_parameter_name] = (int)$page;

        return $this->router->generate($route, $route_parameters, $absolute);
    }

    public function getFirstRoute($route = null, array $route_parameters = null, $absolute = false)
    {
        return $this->getRoute(1, $route, $route_parameters, $absolute);
    }

    public function getLastRoute($route = null, array $route_parameters = null, $absolute = false)
    {
        return $this->getRoute($this->nbPages(), $route, $route_parameters, $absolute);
    }

    public function getPreviousRoute($route = null, array $route_parameters = null, $absolute = false)
    {
        return $this->getRoute($this->current_page - 1, $route, $route_parameters, $absolute);
    }

    public function getNextRoute($route = null, array $route_parameters = null, $absolute = false)
    {
        return $this->getRoute($this->current_page + 1, $route, $route_parameters, $absolute);
    }

    /**
     * Initialise le paginator de Doctrine
     */
    private function initQuery()
    {
        if (null !== $this->doctrine_paginator) {
            return;
        }

        $this->query
            ->setFirstResult(($this->current_page - 1) * $this->limit)
            ->setMaxResults($this->limit)
        ;

        $this->doctrine_paginator = new DoctrinePaginator($this->query);
        $this->count = $this->doctrine_paginator->count();
        $this->iterator = $this->doctrine_paginator->getIterator();
    }

    //
    // Méthodes de l'itérateur
    //

    /**
     * @return mixed
     */
    public function current()
    {
        $this->initQuery();
        return $this->iterator->current();
    }

    /**
     * @return mixed
     */
    public function key()
    {
        $this->initQuery();
        return $this->iterator->key();
    }

    /**
     * @return void
     */
    public function next()
    {
        $this->initQuery();
        $this->iterator->next();
    }

    /**
     * @return void
     */
    public function rewind()
    {
        $this->initQuery();
        $this->iterator->rewind();
    }

    /**
     * @return bool
     */
    public function valid()
    {
        $this->initQuery();
        return $this->iterator->valid();
    }
}
