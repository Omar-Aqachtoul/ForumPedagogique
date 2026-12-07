<?php

namespace App\Livewire;

use App\Models\Module;
use App\Models\Tag;
use App\Models\Thread;
use App\Support\PostThrottle;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ThreadCreate extends Component
{
    public string $moduleId = '';
    public string $title = '';
    public string $body = '';
    public string $tagsText = '';

    public function mount(): void
    {
        Gate::authorize('create', Thread::class);
    }

    public function save()
    {
        Gate::authorize('create', Thread::class);

        $this->validate([
            'moduleId' => ['required', 'exists:modules,id'],
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'body' => ['required', 'string', 'min:10', 'max:10000'],
            'tagsText' => ['nullable', 'string', 'max:255'],
        ]);

        if (($wait = PostThrottle::hit(auth()->id())) !== null) {
            $this->addError('title', "Trop de messages en peu de temps. Réessayez dans {$wait} secondes.");

            return null;
        }

        $thread = Thread::create([
            'module_id' => (int) $this->moduleId,
            'user_id' => auth()->id(),
            'title' => $this->title,
            'body' => $this->body,
        ]);

        // Étiquettes séparées par des virgules : "cours, exercice"
        $tagIds = collect(explode(',', $this->tagsText))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->map(fn ($name) => ['name' => $name, 'slug' => Str::slug($name)])
            ->filter(fn ($tag) => $tag['slug'] !== '')
            ->unique('slug')
            ->take(5)
            ->map(fn ($tag) => Tag::firstOrCreate(['slug' => $tag['slug']], ['name' => $tag['name']])->id)
            ->values()
            ->all();

        $thread->tags()->sync($tagIds);

        return $this->redirectRoute('forum.threads.show', $thread, navigate: true);
    }

    public function render()
    {
        return view('livewire.thread-create', [
            'modules' => Module::orderBy('name')->get(),
        ]);
    }
}
