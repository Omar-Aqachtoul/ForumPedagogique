<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Module;
use App\Models\Reply;
use App\Models\Tag;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mot de passe de tous les comptes : "password" (défini dans UserFactory)
        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@forum.test',
            'role' => Role::Admin,
        ]);

        foreach ([1, 2] as $i) {
            User::factory()->create([
                'name' => "Enseignant $i",
                'email' => "enseignant$i@forum.test",
                'role' => Role::Teacher,
            ]);
        }

        $students = collect(range(1, 5))->map(fn ($i) => User::factory()->create([
            'name' => "Étudiant $i",
            'email' => "etudiant$i@forum.test",
            'role' => Role::Student,
        ]));

        $tags = collect(['cours', 'exercice', 'examen'])->map(fn ($name) => Tag::create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]));

        $modules = collect(['Mathématiques', 'Algorithmique', 'Bases de données'])
            ->map(fn ($name) => Module::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Entraide pour le module $name.",
            ]));

        foreach ($modules as $module) {
            foreach ([1, 2] as $n) {
                $author = $students->random();

                $thread = Thread::create([
                    'module_id' => $module->id,
                    'user_id' => $author->id,
                    'title' => "Question $n en {$module->name}",
                    'body' => "Je ne comprends pas un point du cours de {$module->name}. Pouvez-vous m'aider ?",
                ]);

                $thread->tags()->attach($tags->random()->id);

                foreach ($students->where('id', '!=', $author->id)->random(2) as $replier) {
                    Reply::create([
                        'thread_id' => $thread->id,
                        'user_id' => $replier->id,
                        'body' => "Voici une explication possible, proposée par {$replier->name}.",
                    ]);
                }
            }
        }
    }
}




