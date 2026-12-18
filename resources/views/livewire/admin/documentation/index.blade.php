<div class="flex gap-6">
    {{-- TREE --}}
    <div class="w-1/3 bg-gray-800 p-4 rounded">
        <label class="text-gray-100">Dokumentacija
            <select wire:change="selectProject($event.target.value)" class="block w-full bg-gray-800">
                <option disabled @selected(!$project)>Odaberite projekt</option>
                @foreach($projects as $option)
                    <option value="{{ $option->id }}" @selected($project?->id === $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </label>
        @if($project)

        <button
            wire:click="create"
            class="mb-4 bg-blue-600 px-3 py-1 rounded text-white">
            + Nova stavka
        </button>

        <ul class="space-y-2">
            @foreach($nodes as $node)
            @include('livewire.admin.documentation.node', ['node' => $node])
            @endforeach
        </ul>
        @endif
    </div>

    {{-- FORM --}}
    @if($showModal)
    <div class="w-2/3 bg-gray-900 p-6 rounded">
        <h3 class="text-gray-100 mb-4">
            {{ $nodeId ? 'Uredi stavku' : 'Nova stavka' }}
        </h3>

        <div class="space-y-4">
            <input wire:model="name" class="w-full bg-gray-800 p-2 rounded" placeholder="Naziv">

            <select wire:model.live="type" @disabled($nodeId) class="w-full bg-gray-800 p-2 rounded">
                <option value="folder">Folder</option>
                <option value="file">Fajl</option>
            </select>

            <textarea wire:model="content" class="w-full bg-gray-800 p-2 rounded" rows="6"></textarea>

            @if($type === 'file')
            <input type="file" wire:model="file">
            @endif

            @error('name') <p role="alert">{{ $message }}</p> @enderror
            @error('file') <p role="alert">{{ $message }}</p> @enderror
            @error('type') <p role="alert">{{ $message }}</p> @enderror
            <label class="flex items-center gap-2 text-gray-100">
                <input type="checkbox" wire:model="is_public">
                Javna oznaka (prilog je uvijek privatan)
            </label>

            <div class="flex gap-2">
                <button wire:click="save" class="bg-green-600 px-4 py-2 rounded text-white">
                    Sačuvaj
                </button>
                <button wire:click="$set('showModal', false)" class="bg-red-600 px-4 py-2 rounded text-white">
                    Otkaži
                </button>
            </div>
        </div>
    </div>
    @endif

</div>