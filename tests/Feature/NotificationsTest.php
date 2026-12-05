<?php

use App\Enums\ThreadStatus;
use App\Livewire\NotificationBell;
use App\Livewire\ThreadShow;
use App\Notifications\NewReplyNotification;
use Livewire\Livewire;

it("notifie ceux qui suivent le sujet quand quelqu'un répond", function () {
    $thread = makeThread();
    $follower = userWithRole();
    $replier = userWithRole();
    $thread->followers()->attach($follower->id);

    Livewire::actingAs($replier)
        ->test(ThreadShow::class, ['thread' => $thread])
        ->set('body', 'Voici une réponse de test.')
        ->call('addReply')
        ->assertHasNoErrors();

    $notification = $follower->unreadNotifications()->first();

    expect($follower->unreadNotifications()->count())->toBe(1)
        ->and($notification->data['thread_title'])->toBe('Question de test')
        ->and($notification->data['replier_name'])->toBe($replier->name);
});

it("ne notifie ni celui qui répond ni ceux qui ne suivent pas le sujet", function () {
    $thread = makeThread();
    $replier = userWithRole();
    $stranger = userWithRole();
    $thread->followers()->attach($replier->id);

    Livewire::actingAs($replier)
        ->test(ThreadShow::class, ['thread' => $thread])
        ->set('body', 'Je réponds moi-même.')
        ->call('addReply');

    expect($replier->unreadNotifications()->count())->toBe(0)
        ->and($stranger->unreadNotifications()->count())->toBe(0);
});

it("n'envoie rien quand le sujet est verrouillé", function () {
    $thread = makeThread(status: ThreadStatus::Locked);
    $follower = userWithRole();
    $thread->followers()->attach($follower->id);

    Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread])
        ->set('body', 'Une réponse refusée.')
        ->call('addReply')
        ->assertForbidden();

    expect($follower->unreadNotifications()->count())->toBe(0);
});

it("marque la notification comme lue et ouvre le sujet depuis la cloche", function () {
    $thread = makeThread();
    $follower = userWithRole();
    $follower->notify(new NewReplyNotification(makeReply($thread)));

    $notification = $follower->unreadNotifications()->first();

    Livewire::actingAs($follower)
        ->test(NotificationBell::class)
        ->call('openNotification', $notification->id)
        ->assertRedirect(route('forum.threads.show', $thread));

    expect($follower->unreadNotifications()->count())->toBe(0);
});

it("ne laisse pas ouvrir la notification de quelqu'un d'autre", function () {
    $thread = makeThread();
    $follower = userWithRole();
    $follower->notify(new NewReplyNotification(makeReply($thread)));

    $notification = $follower->unreadNotifications()->first();

    Livewire::actingAs(userWithRole())
        ->test(NotificationBell::class)
        ->call('openNotification', $notification->id)
        ->assertNoRedirect();

    expect($follower->unreadNotifications()->count())->toBe(1);
});
