PortailproPaginatorBundle
=========================

Bundle Symfony permettant la mise en place simple et rapide de la pagination

Installation
------------

```javascript
// composer.json
{
    "require": {
        // ...
        "portailpro/paginator-bundle": "^1.0"
    },
    "repositories": [
        {
            "type": "vcs",
            "url": "git@git.portailpro.net:portailpro/paginator-bundle.git"
        }
    ]
}
```

```bash
composer require portailpro/paginator-bundle
```

```php
// app/AppKernel.php
class AppKernel extends Kernel
{
    public function registerBundles()
    {
        $bundles = [
            // ...
            new Portailpro\PaginatorBundle\PortailproPaginatorBundle(),
        ];
    }
}
```

Utilisation
-----------

Dans le controller :

```php
<?php

namespace AppBundle/Controller;

// ...

class ArticleController extends Controller
{
    /**
     * @Route("/articles/{category_id}/{page}", name="list_articles")
     */
    public function listAction(Category $category, $page = 1)
    {
        // $query_category est un objet de type \Doctrine\ORM\Query
        $query_category = $this->get('category.query')->getQuery();

        $articles = $this
            ->get('portailpro.paginator')
            ->setCurrentPage($page)
            ->setQuery($query_category)
        ;

        $this->render('article/index.html.twig', [
            'articles' => $articles,
            'category' => $category,
        ]);
    }
}
```

Dans le template : 

```html
    <!-- Cas d'une route ne prenant aucun parametre -->
    {{ render_paginator(articles, 'list_articles') }}

    <!-- Cas d'une route avec des paramètres -->
     {{ render_paginator(articles, 'list_articles', {'category_id': category.id}) }}
```

Configuration avancée
---------------------

Il est possible de configurer le bundle. Voici la liste des options disponibles :

* ```portailpro.paginator.max_items_per_page```: Le nombre d'éléments à afficher par page
* ```portailpro.paginator.page_parameter_name```: Le nom de l'argument définisant le numéro de page dans l'URL

Ces paramètres sont globaux et affectent l'ensemble des appels au service Paginator.

Si vous avez besoin de définir plus précisément ces données, il est possible lors de l'appel au 
service de surdéfinir ces paramètres globaux.

```php
// ...

    $articles = $this
        ->get('portailpro.paginator')
        ->setCurrentPage($page)
        // limiter à 5 éléments par page
        ->setLimit(5)
        // l'argument définisant le numéro de page dans l'URL est 'p'
        ->setPageParameterName('p')
        // Définition d'un routing par défaut : il sera alors
        // possible d'appeller le render_paginator sans les arguments de routing
        ->setRouting('new_list_article', [
            'category_id' => $category->getId(),
        ])
        ->setQuery($query_category)
    ;


// ...
```

