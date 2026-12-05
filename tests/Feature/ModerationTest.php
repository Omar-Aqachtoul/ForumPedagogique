<?php

use App\Enums\Role;
use App\Enums\ThreadStatus;
use App\Livewire\ReportList;
use App\Livewire\ThreadShow;
use App\Models\Reply;
use App\Models\Report;
use Livewire\Livewire;

// ---- Les passages d'un état à l'autre ----

it("respecte le tableau des passages permis", function (ThreadStatus $from, ThreadStatus $to, bool $allowed) {
    expect($from->canBecome($to))->toBe($allowed);
})->with([
    'visible vers masqué' => [ThreadStatus::Visible, ThreadStatus::Hidden, true],
    'visible vers verrouillé' => [ThreadStatus::Visible, ThreadStatus::Locked, true],
    'masqué vers visible' => [ThreadStatus::Hidden, ThreadStatus::Visible, true],
    'masqué vers verrouillé' => [ThreadStatus::Hidden, ThreadStatus::Locked, false],
    'verrouillé vers visible' => [ThreadStatus::Locked, ThreadStatus::Visible, true],
    'verrouillé vers masqué' => [ThreadStatus::Locked, ThreadStatus::Hidden, true],
    'visible vers visible' => [ThreadStatus::Visible, ThreadStatus::Visible, false],
    'masqué vers masqué' => [ThreadStatus::Hidden, ThreadStatus::Hidden, false],
    'verrouillé vers verrouillé' => [ThreadStatus::Locked, ThreadStatus::Locked, false],
]);

it("change l'état avec hide, reveal, lock et unlock", function () {
    $thread = makeThread();

    $thread->hide();
    expect($thread->fresh()->status)->toBe(ThreadStatus::Hidden);

    $thread->reveal();
    expect($thread->fresh()->status)->toBe(ThreadStatus::Visible);

    $thread->lock();
    expect($thread->fresh()->status)->toBe(ThreadStatus::Locked);

    $thread->unlock();
    expect($thread->fresh()->status)->toBe(ThreadStatus::Visible);
});

it("refuse un passage interdit et garde l'état", function () {
    $thread = makeThread(status: ThreadStatus::Hidden);

    expect(fn () => $thread->lock())
        ->toThrow(DomainException::class, 'Passage impossible de masque à verrouille.');

    expect($thread->fresh()->status)->toBe(ThreadStatus::Hidden);
});

// ---- La modération dans l'interface ----

it("laisse un enseignant masquer puis verrouiller un sujet", function () {
    $thread = makeThread();

    $page = Livewire::actingAs(userWithRole(Role::Teacher))
        ->test(ThreadShow::class, ['thread' => $thread]);

    $page->call('changeStatus', 'masque');
    expect($thread->fresh()->status)->toBe(ThreadStatus::Hidden);

    $page->call('changeStatus', 'visible')->call('changeStatus', 'verrouille');
    expect($thread->fresh()->status)->toBe(ThreadStatus::Locked);
});

it("refuse la modération à un étudiant", function () {
    $thread = makeThread();

    Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('changeStatus', 'masque')
        ->assertForbidden();

    expect($thread->fresh()->status)->toBe(ThreadStatus::Visible);
});

it("affiche une erreur pour un passage interdit sans changer l'état", function () {
    $thread = makeThread(status: ThreadStatus::Hidden);

    Livewire::actingAs(userWithRole(Role::Teacher))
        ->test(ThreadShow::class, ['thread' => $thread])
        ->call('changeStatus', 'verrouille')
        ->assertHasErrors('status');

    expect($thread->fresh()->status)->toBe(ThreadStatus::Hidden);
});

it("répond 403 à un étudiant qui ouvre un sujet masqué", function () {
    $thread = makeThread(status: ThreadStatus::Hidden);

    $this->actingAs(userWithRole())
        ->get(route('forum.threads.show', $thread))
        ->assertForbidden();

    $this->actingAs(userWithRole(Role::Teacher))
        ->get(route('forum.threads.show', $thread))
        ->assertOk();
});

it("cache les sujets masqués dans la liste des étudiants", function () {
    makeThread(status: ThreadStatus::Hidden, title: 'Sujet secret');

    $this->actingAs(userWithRole())
        ->get(route('forum.index'))
        ->assertOk()
        ->assertDontSee('Sujet secret');

    $this->actingAs(userWithRole(Role::Teacher))
        ->get(route('forum.index'))
        ->assertOk()
        ->assertSee('Sujet secret');
});

it("interdit de répondre sur un sujet verrouillé", function () {
    $thread = makeThread(status: ThreadStatus::Locked);

    Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread])
        ->set('body', 'Je réponds quand même.')
        ->call('addReply')
        ->assertForbidden();

    expect(Reply::count())->toBe(0);
});

// ---- Les signalements ----

it("crée un seul signalement par utilisateur et par sujet", function () {
    $thread = makeThread();

    $page = Livewire::actingAs(userWithRole())
        ->test(ThreadShow::class, ['thread' => $thread]);

    $page->set('reason', 'Contenu inapproprié')->call('report')->assertHasNoErrors();
    $page->set('reason', 'Encore une fois')->call('report');

    expect(Report::where('thread_id', $thread->id)->count())->toBe(1);
});

it("interdit de signaler son propre sujet", function () {
    $author = userWithRole();
    $thread = makeThread($author);

    Livewire::actingAs($author)
        ->test(ThreadShow::class, ['thread' => $thread])
        ->set('reason', 'Mon propre sujet')
        ->call('report')
        ->assertForbidden();

    expect(Report::count())->toBe(0);
});

it("réserve la page des signalements aux modérateurs", function () {
    $this->actingAs(userWithRole())
        ->get(route('forum.reports'))
        ->assertForbidden();

    $this->actingAs(userWithRole(Role::Teacher))
        ->get(route('forum.reports'))
        ->assertOk();
});

it("permet à un enseignant de marquer un signalement comme traité", function () {
    $thread = makeThread();
    $report = $thread->reports()->create([
        'user_id' => userWithRole()->id,
        'reason' => 'Contenu inapproprié',
    ]);
    $teacher = userWithRole(Role::Teacher);

    Livewire::actingAs($teacher)
        ->test(ReportList::class)
        ->call('resolve', $report->id);

    $report->refresh();

    expect($report->resolved_at)->not->toBeNull()
        ->and($report->resolved_by)->toBe($teacher->id);
});
