<?php

namespace App\Livewire\Admin\Documentation;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?Project $project = null;

    #[Locked]
    public $nodes = [];

    // forma
    #[Locked]
    public $nodeId = null;
    #[Locked]
    public $parent_id = null;
    public $type = 'folder';
    public $name = '';
    public $content = '';
    public $file;
    public $is_public = false;
    public $order = 0;

    public $showModal = false;

    protected $rules = [
        'name' => 'required|string|min:2|max:255',
        'type' => 'required|in:folder,file',
        'content' => 'nullable|string',
        'file' => 'nullable|prohibited_unless:type,file|file|max:10240',
    ];

    public function boot()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    public function mount(?Project $project = null)
    {
        if ($project?->exists) {
            $this->project = $project;
            $this->loadNodes();
        }
    }

    public function selectProject(int $id)
    {
        $this->project = Project::findOrFail($id);
        $this->resetForm();
        $this->showModal = false;
        $this->loadNodes();
    }

    private function loadNodes()
    {
        $this->nodes = $this->project->structureNodes()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('order')
            ->get();
    }

    public function create(?int $parentId = null)
    {
        $this->resetForm();
        $this->parent_id = $parentId === null ? null
            : $this->project->structureNodes()->where('type', 'folder')->findOrFail($parentId)->id;
        $this->showModal = true;
    }

    public function edit(int $id)
    {
        $this->resetForm();
        $node = $this->project->structureNodes()->findOrFail($id);

        $this->nodeId = $node->id;
        $this->parent_id = $node->parent_id;
        $this->type = $node->type;
        $this->name = $node->name;
        $this->content = $node->description;
        $this->is_public = $node->is_public;
        $this->order = $node->order;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        abort_unless($this->project?->exists, 404);
        $node = $this->nodeId
            ? $this->project->structureNodes()->findOrFail($this->nodeId)
            : $this->project->structureNodes()->make(['parent_id' => $this->parent_id]);

        if ($node->exists && $node->type !== $this->type) {
            $this->addError('type', 'Nije moguće promijeniti vrstu postojeće stavke.');
            return;
        }

        $old = $node->attachmentPath();
        $new = $this->file?->store((string) $this->project->id, 'documentation');
        try {
            $node->fill([
                'type' => $this->type,
                'name' => $this->name,
                'description' => $this->content,
                'is_public' => $this->is_public,
                'order' => $this->order,
            ]);
            if ($new) {
                $node->file_path = $new;
            }
            $node->saveOrFail();
        } catch (\Throwable $exception) {
            if ($new) {
                Storage::disk('documentation')->delete($new);
            }
            throw $exception;
        }

        if ($new && $old && $old !== $new) {
            DB::afterCommit(fn () => Storage::disk('documentation')->delete($old));
        }

        $this->showModal = false;
        $this->resetForm();
        $this->loadNodes();
    }

    public function delete(int $id)
    {
        $project = $this->project;
        DB::transaction(function () use ($project, $id) {
            $node = $project->structureNodes()->lockForUpdate()->findOrFail($id);
            // SQL cascades do not dispatch model events for descendants.
            $paths = [];
            $level = collect([$node]);
            while ($level->isNotEmpty()) {
                foreach ($level as $item) {
                    if ($path = $item->attachmentPath()) {
                        $paths[] = $path;
                    }
                }
                $level = $project->structureNodes()->whereIn('parent_id', $level->pluck('id'))->get();
            }
            $node->delete();
            if ($paths) {
                DB::afterCommit(fn () => Storage::disk('documentation')->delete($paths));
            }
        });
        $this->loadNodes();
    }

    private function resetForm()
    {
        $this->reset([
            'nodeId',
            'parent_id',
            'type',
            'name',
            'content',
            'file',
            'is_public',
            'order',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.documentation.index', [
            'projects' => Project::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
