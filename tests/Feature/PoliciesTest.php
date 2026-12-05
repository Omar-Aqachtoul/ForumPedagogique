<?php

use App\Enums\Role;
use App\Enums\ThreadStatus;
use App\Models\Module;
use App\Models\Thread;

it("cache un sujet masqué aux étudiants mais pas aux enseignants ni aux admins", function () {
    $thread = makeThread(status: ThreadStatus::Hidden);

    expect(userWithRole(Role::Student)->can('view', $thread))->toBeFalse()
        ->and(userWithRole(Role::Teacher)->can('view', $thread))->toBeTrue()
        ->and(userWithRole(Role::Admin)->can('view', $thread))->toBeTrue();
});

it("réserve la modération aux enseignants et aux admins", function () {
    $thread = makeThread();

    expect(userWithRole(Role::Student)->can('moderate', $thread))->toBeFalse()
        ->and(userWithRole(Role::Teacher)->can('moderate', $thread))->toBeTrue()
        ->and(userWithRole(Role::Admin)->can('moderate', $thread))->toBeTrue();
});

it("autorise les réponses seulement sur un sujet visible", function (ThreadStatus $status, bool $allowed) {
    $thread = makeThread(status: $status);

    expect(userWithRole()->can('reply', $thread))->toBe($allowed);
})->with([
    'visible' => [ThreadStatus::Visible, true],
    'verrouillé' => [ThreadStatus::Locked, false],
    'masqué' => [ThreadStatus::Hidden, false],
]);

it("interdit de voter sur sa propre réponse", function () {
    $author = userWithRole();
    $reply = makeReply(makeThread(), $author);

    expect($author->can('vote', $reply))->toBeFalse()
        ->and(userWithRole()->can('vote', $reply))->toBeTrue();
});

it("interdit de voter sur un sujet verrouillé", function () {
    $reply = makeReply(makeThread(status: ThreadStatus::Locked));

    expect(userWithRole()->can('vote', $reply))->toBeFalse();
});

it("laisse l'auteur du sujet et les modérateurs choisir la meilleure réponse", function () {
    $author = userWithRole();
    $thread = makeThread($author);

    expect($author->can('markBestReply', $thread))->toBeTrue()
        ->and(userWithRole()->can('markBestReply', $thread))->toBeFalse()
        ->and(userWithRole(Role::Teacher)->can('markBestReply', $thread))->toBeTrue();
});

it("interdit de signaler son propre sujet", function () {
    $author = userWithRole();
    $thread = makeThread($author);

    expect($author->can('report', $thread))->toBeFalse()
        ->and(userWithRole()->can('report', $thread))->toBeTrue();
});

it("réserve la liste des signalements aux modérateurs", function () {
    expect(userWithRole()->can('viewReports', Thread::class))->toBeFalse()
        ->and(userWithRole(Role::Teacher)->can('viewReports', Thread::class))->toBeTrue();
});

it("réserve la gestion des modules à l'admin", function () {
    $module = Module::create(['name' => 'Algorithmique', 'slug' => 'algo']);

    expect(userWithRole(Role::Teacher)->can('create', Module::class))->toBeFalse()
        ->and(userWithRole(Role::Admin)->can('create', Module::class))->toBeTrue()
        ->and(userWithRole(Role::Admin)->can('update', $module))->toBeTrue();
});
