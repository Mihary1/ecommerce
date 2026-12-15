<?php

function page(string $vue, array $donnees = []): void
{
    Flight::set('flight.views.path', __DIR__ . '/views');

    $categories = $donnees['categories'] ?? [];

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}
