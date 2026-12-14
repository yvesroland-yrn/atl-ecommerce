@extends('layouts.admin')
@section('title', 'Catégories')
@section('content')
<div class="grid lg:grid-cols-3 gap-6 items-start">
    <div class="card overflow-x-auto lg:col-span-2">
        <table class="tbl">
            <thead><tr><th>Ordre</th><th>Nom</th><th class="text-right">Produits</th><th></th></tr></thead>
            <tbody>
            @foreach($categories as $c)
                <tr>
                    <td colspan="2">
                        <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="flex gap-2">
                            @csrf @method('PUT')
                            <input class="input w-16!" type="number" name="position" value="{{ $c->position }}">
                            <input class="input" name="name" value="{{ $c->name }}">
                            <button class="btn-light">OK</button>
                        </form>
                    </td>
                    <td class="text-right">{{ $c->products_count }}</td>
                    <td class="text-right"><form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-sm">Supprimer</button></form></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="card p-5 space-y-3">
        @csrf
        <h2 class="font-semibold">Nouvelle catégorie</h2>
        <input class="input" name="name" placeholder="Nom" required>
        <button class="btn-primary w-full">Ajouter</button>
    </form>
</div>
@endsection
