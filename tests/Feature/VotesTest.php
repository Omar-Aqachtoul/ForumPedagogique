<?php

use App\Enums\ThreadStatus;
use App\Livewire\ThreadShow;
use App\Models\Vote;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Livewire\Livewire;

it("enregistre un vote, le change, puis l'annule", function () {
    $thread = makeThread();
    $reply = makeReply($thread);
    $voter = userWithRole();

    $page = Livewire::actingAs($voter)->test(ThreadShow::class, ['thread' => $thread]);

    $page->call('vote', $reply->id, 1);
    expect(Vote::count())->toBe(1)
        ->and(Vote::first()->value)->toBe(1);

    $page->call('vote', $reply->id, -1);
    expect(Vote::count())->toBe(1)
        ->and(Vote::first()->value)->toBe(-1);

    $page->call('vote', $reply->id, -1);
    expect(Vote::count())->toBe(0);
});

it("interdit de voter sur sa propre réponse", function () {
    $author = userWithRole();
    $thread = makeThread();
    $reply = makeReply($thread, $author);

    Livewire::actingAs($author)
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('vote', $reply->id, 1)
        ->assertForbidden();

    expect(Vote::count())->toBe(0);
});

it("interdit de voter sur un sujet verrouillé", function () {
    $thread = makeThread(status: ThreadStatus::Locked);
    $reply = makeReply($thread);

    Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('vote', $reply->id, 1)
        ->assertForbidden();

    expect(Vote::count())->toBe(0);
});

it("refuse une valeur de vote autre que 1 ou -1", function () {
    $thread = makeThread();
    $reply = makeReply($thread);

    Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('vote', $reply->id, 5)
        ->assertStatus(422);

    expect(Vote::count())->toBe(0);
});

it("refuse en base un deuxième vote du même utilisateur sur la même réponse", function () {
    $reply = makeReply(makeThread());
    $voter = userWithRole();

    Vote::create(['user_id' => $voter->id, 'reply_id' => $reply->id, 'value' => 1]);

    expect(fn () => Vote::create(['user_id' => $voter->id, 'reply_id' => $reply->id, 'value' => -1]))
        ->toThrow(UniqueConstraintViolationException::class);
});

it("refuse en base une valeur de vote autre que 1 ou -1", function () {
    $reply = makeReply(makeThread());

    expect(fn () => Vote::create(['user_id' => userWithRole()->id, 'reply_id' => $reply->id, 'value' => 5]))
        ->toThrow(QueryException::class);
});
