<?php

use App\Enums\Role;
use App\Livewire\NotificationBell;
use App\Livewire\ThreadCreate;
use App\Livewire\ThreadShow;
use App\Models\Module;
use App\Models\Reply;
use App\Models\Thread;
use App\Notifications\NewReplyNotification;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

// ---- M1: thread page security ----

it('prevents the thread from being modified through the browser', function () {
    $thread = makeThread();

    expect(fn () => Livewire::actingAs(userWithRole(Role::Teacher))
        ->test(ThreadShow::class, ['thread' => $thread])
        ->set('thread.title', 'Hacked title'))
        ->toThrow(CannotUpdateLockedPropertyException::class);

    expect($thread->fresh()->title)->toBe('Test question');
});

// ---- M2: hidden threads are not shown in notifications ----

it('hides notifications for a thread that becomes hidden', function () {
    $thread = makeThread(title: 'Confidential thread');
    $follower = userWithRole();

    $follower->notify(
        new NewReplyNotification(makeReply($thread))
    );

    Livewire::actingAs($follower)
        ->test(NotificationBell::class)
        ->assertSee('Confidential thread');

    $thread->hide();

    Livewire::actingAs($follower)
        ->test(NotificationBell::class)
        ->assertDontSee('Confidential thread')
        ->assertSee('No new notifications.');
});

// ---- M3: posting rate limits ----

it('limits the number of replies created per minute', function () {
    $thread = makeThread();

    $page = Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread]);

    foreach (range(1, 10) as $i) {
        $page
            ->set('body', "Reply number $i")
            ->call('addReply')
            ->assertHasNoErrors();
    }

    $page
        ->set('body', 'One reply too many')
        ->call('addReply')
        ->assertHasErrors('body');

    expect(
        Reply::where('thread_id', $thread->id)->count()
    )->toBe(10);
});

it('limits the number of threads created per minute', function () {
    $module = Module::create([
        'name' => 'Networks',
        'slug' => 'networks',
    ]);

    $page = Livewire::actingAs(userWithRole())
        ->test(ThreadCreate::class)
        ->set('moduleId', (string) $module->id)
        ->set('title', 'A valid title')
        ->set('body', 'This text is long enough to be valid.');

    foreach (range(1, 10) as $i) {
        $page
            ->call('save')
            ->assertHasNoErrors();
    }

    $page
        ->call('save')
        ->assertHasErrors('title');

    expect(Thread::count())->toBe(10);
});

// ---- M4 and M5: responsive interface ----

it('provides the Forum link in desktop and mobile menus', function () {
    $html = $this
        ->actingAs(userWithRole())
        ->get(route('forum.index'))
        ->getContent();

    expect(
        substr_count($html, 'href="'.route('forum.index').'"')
    )->toBeGreaterThanOrEqual(2);
});

it('displays the notification bell in desktop and mobile menus', function () {
    $html = $this
        ->actingAs(userWithRole())
        ->get(route('forum.index'))
        ->getContent();

    expect(
        substr_count($html, 'aria-label="Notifications"')
    )->toBeGreaterThanOrEqual(2);
});

it('uses suitable margins on small screens', function () {
    $this
        ->actingAs(userWithRole())
        ->get(route('forum.index'))
        ->assertOk()
        ->assertSee('px-4 sm:px-6 lg:px-8', false);
});

// ---- M6: English interface ----

it('displays dates in English', function () {
    $thread = makeThread();

    $thread
        ->forceFill(['created_at' => now()->subHours(3)])
        ->save();

    $this
        ->actingAs(userWithRole())
        ->get(route('forum.index'))
        ->assertSee('3 hours ago');
});

it('displays validation errors in English', function () {
    Livewire::actingAs(userWithRole())
        ->test(ThreadCreate::class)
        ->call('save')
        ->assertSee('The title field is required.');
});

it('welcomes the user with their role and a forum link', function () {
    $teacher = userWithRole(Role::Teacher);

    $this
        ->actingAs($teacher)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee($teacher->name)
        ->assertSee('Teacher')
        ->assertSee('Open the forum');
});
