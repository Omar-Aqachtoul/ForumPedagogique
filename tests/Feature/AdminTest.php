<?php

use App\Enums\Role;
use App\Livewire\AdminModules;
use App\Livewire\AdminUsers;
use App\Models\Module;
use Livewire\Livewire;

it("réserve les écrans d'administration aux admins", function (string $route) {
    $this->actingAs(userWithRole())
        ->get(route($route))
        ->assertForbidden();

    $this->actingAs(userWithRole(Role::Teacher))
        ->get(route($route))
        ->assertForbidden();

    $this->actingAs(userWithRole(Role::Admin))
        ->get(route($route))
        ->assertOk();
})->with(['forum.admin.modules', 'forum.admin.users']);

// ---- Les modules ----

it("permet à un admin de créer un module", function () {
    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminModules::class)
        ->set('name', 'Réseaux')
        ->set('description', 'Entraide en réseaux')
        ->call('addModule')
        ->assertHasNoErrors();

    $module = Module::where('slug', 'reseaux')->first();

    expect($module)->not->toBeNull()
        ->and($module->name)->toBe('Réseaux');
});

it("refuse un module dont l'identifiant existe déjà", function () {
    Module::create(['name' => 'Réseaux', 'slug' => 'reseaux']);

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminModules::class)
        ->set('name', 'RESEAUX')
        ->call('addModule')
        ->assertHasErrors('name');

    expect(Module::count())->toBe(1);
});

it("permet à un admin de renommer un module", function () {
    $module = Module::create(['name' => 'Algorithmique', 'slug' => 'algo']);

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminModules::class)
        ->call('startEdit', $module->id)
        ->assertSet('editName', 'Algorithmique')
        ->set('editName', 'Algorithmique avancée')
        ->call('saveEdit')
        ->assertHasNoErrors()
        ->assertSet('editingId', null);

    expect($module->fresh()->name)->toBe('Algorithmique avancée')
        ->and($module->fresh()->slug)->toBe('algo');
});

it("supprime un module vide", function () {
    $module = Module::create(['name' => 'Vide', 'slug' => 'vide']);

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminModules::class)
        ->call('removeModule', $module->id);

    expect(Module::find($module->id))->toBeNull();
});

it("refuse de supprimer un module qui contient des sujets", function () {
    $thread = makeThread();

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminModules::class)
        ->call('removeModule', $thread->module_id)
        ->assertHasErrors('remove');

    expect(Module::find($thread->module_id))->not->toBeNull();
});

// ---- Les rôles des utilisateurs ----

it("permet à un admin de changer le rôle d'un utilisateur", function () {
    $student = userWithRole();

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminUsers::class)
        ->call('changeRole', $student->id, 'teacher');

    expect($student->fresh()->role)->toBe(Role::Teacher);
});

it("donne les droits d'un enseignant à un étudiant promu", function () {
    $student = userWithRole();
    $thread = makeThread();

    expect($student->can('moderate', $thread))->toBeFalse();

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminUsers::class)
        ->call('changeRole', $student->id, 'teacher');

    expect($student->fresh()->can('moderate', $thread))->toBeTrue();
});

it("interdit à un admin de changer son propre rôle", function () {
    $admin = userWithRole(Role::Admin);

    Livewire::actingAs($admin)
        ->test(AdminUsers::class)
        ->call('changeRole', $admin->id, 'student')
        ->assertForbidden();

    expect($admin->fresh()->role)->toBe(Role::Admin);
});

it("refuse un rôle inconnu", function () {
    $student = userWithRole();

    Livewire::actingAs(userWithRole(Role::Admin))
        ->test(AdminUsers::class)
        ->call('changeRole', $student->id, 'patron')
        ->assertStatus(422);

    expect($student->fresh()->role)->toBe(Role::Student);
});
