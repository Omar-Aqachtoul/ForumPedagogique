<?php

use App\Enums\Role;
use App\Livewire\ThreadShow;
use App\Models\Reply;
use Illuminate\Database\UniqueConstraintViolationException;
use Livewire\Livewire;

it("permet à l'auteur du sujet de marquer une meilleure réponse", function () {
    $author = userWithRole();
    $thread = makeThread($author);
    $reply = makeReply($thread);

    Livewire::actingAs($author)
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('markBest', $reply->id);

    expect(bestReplyIds($thread))->toBe([$reply->id]);
});

it("garde une seule meilleure réponse quand on en choisit une autre", function () {
    $author = userWithRole();
    $thread = makeThread($author);
    $first = makeReply($thread);
    $second = makeReply($thread);

    $page = Livewire::actingAs($author)->test(ThreadShow::class, ['thread' => $thread]);

    $page->call('markBest', $first->id);
    $page->call('markBest', $second->id);

    expect(bestReplyIds($thread))->toBe([$second->id]);
});

it("retire la meilleure réponse quand on clique une deuxième fois dessus", function () {
    $author = userWithRole();
    $thread = makeThread($author);
    $reply = makeReply($thread);

    $page = Livewire::actingAs($author)->test(ThreadShow::class, ['thread' => $thread]);

    $page->call('markBest', $reply->id);
    $page->call('markBest', $reply->id);

    expect(bestReplyIds($thread))->toBe([]);
});

it("interdit à un autre étudiant de choisir la meilleure réponse", function () {
    $thread = makeThread();
    $reply = makeReply($thread);

    Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('markBest', $reply->id)
        ->assertForbidden();

    expect(bestReplyIds($thread))->toBe([]);
});

it("permet à un enseignant de choisir la meilleure réponse", function () {
    $thread = makeThread();
    $reply = makeReply($thread);

    Livewire::actingAs(userWithRole(Role::Teacher))
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('markBest', $reply->id);

    expect(bestReplyIds($thread))->toBe([$reply->id]);
});

it("refuse en base deux meilleures réponses dans le même sujet", function () {
    $thread = makeThread();
    $first = makeReply($thread);
    $second = makeReply($thread);

    $first->forceFill(['is_best' => true])->save();

    expect(fn () => $second->forceFill(['is_best' => true])->save())
        ->toThrow(UniqueConstraintViolationException::class);
});

it("accepte une meilleure réponse dans chacun de deux sujets différents", function () {
    $first = makeReply(makeThread());
    $second = makeReply(makeThread());

    $first->forceFill(['is_best' => true])->save();
    $second->forceFill(['is_best' => true])->save();

    expect(Reply::where('is_best', true)->count())->toBe(2);
});
