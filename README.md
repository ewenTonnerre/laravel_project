# Laravel Project

## Installation

`composer require`

`alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'`

`sail up -d`

## Ajouter un package

Il est nécessaire une première fois de faire un composer require pour avoir sail. Mais une fois que le docker est lancé avec sail, il faut ajouter et mettre à jour les dépendances en utilisant :

`sail composer require`

`sail composer update`

## Laravel Telescope

localhost:8000/telescope

Monitoring requests, payload, responses, cache...

## Laravel Horizon

localhost:8000/horizon

Monitoring des jobs et metrics

## Laravel Pulse

localhost:8000/pulse

Monitoring des jobs et queries qui sont lentes. Voir un total des exceptions.
