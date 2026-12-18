<li class="text-gray-100" wire:key="documentation-{{ $node->id }}">
    <button type="button" wire:click="edit({{ $node->id }})">{{ $node->name }}</button>
    @if($node->type === 'folder')
        <button type="button" wire:click="create({{ $node->id }})">+ Stavka</button>
    @elseif($node->attachmentPath())
        <a class="underline" href="{{ route('projects.documentation.download', [$project, $node]) }}">Preuzmi prilog</a>
    @endif
    <button type="button" wire:click="delete({{ $node->id }})" wire:confirm="Obrisati stavku i njene podstavke?">Obriši</button>
    @if($node->children->isNotEmpty())
        <ul class="ml-4">
            @foreach($node->children as $child)
                @include('livewire.admin.documentation.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
