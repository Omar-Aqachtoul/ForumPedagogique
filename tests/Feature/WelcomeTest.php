<?php

it("présente le forum aux visiteurs avec les liens de connexion et d'inscription", function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(__('Educational Forum'))
        ->assertSee(route('login'))
        ->assertSee(route('register'));
});

it("propose d'ouvrir le forum à un utilisateur connecté", function () {
    $this->actingAs(userWithRole())
        ->get('/')
        ->assertOk()
        ->assertSee(route('forum.index'))
        ->assertSee(__('Open the forum'));
});

it("affiche la page d'accueil en français quand la langue est le français", function () {
    app()->setLocale('fr');

    $this->get('/')
        ->assertOk()
        ->assertSee('Forum pédagogique')
        ->assertSee('Se connecter');
});

it("affiche la page d'accueil en anglais quand la langue est l'anglais", function () {
    app()->setLocale('en');

    $this->get('/')
        ->assertOk()
        ->assertSee('Educational Forum')
        ->assertSee('Log in');
});
