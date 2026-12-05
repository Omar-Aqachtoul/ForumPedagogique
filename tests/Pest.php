<?php

use App\Enums\Role;
use App\Enums\ThreadStatus;
use App\Models\Module;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class)->in('Feature');

function userWithRole(Role $role = Role::Student): User
{
    return User::factory()->create(['role' => $role]);
}

function makeThread(
    ?User $author = null,
    ThreadStatus $status = ThreadStatus::Visible,
    string $title = 'Question de test',
): Thread {
    $module = Module::firstOrCreate(['slug' => 'maths'], ['name' => 'Mathématiques']);

    $thread = Thread::create([
        'module_id' => $module->id,
        'user_id' => ($author ?? userWithRole())->id,
        'title' => $title,
        'body' => 'Un texte assez long pour le test.',
    ]);

    return $thread->forceFill(['status' => $status])->save() ? $thread : $thread;
}

function makeReply(Thread $thread, ?User $author = null): Reply
{
    return Reply::create([
        'thread_id' => $thread->id,
        'user_id' => ($author ?? userWithRole())->id,
        'body' => 'Une réponse de test.',
    ]);
}

function bestReplyIds(Thread $thread): array
{
    return Reply::where('thread_id', $thread->id)
        ->where('is_best', true)
        ->pluck('id')
        ->all();
}
