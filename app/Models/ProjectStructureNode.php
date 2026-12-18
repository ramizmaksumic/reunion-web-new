<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStructureNode extends Model
{
    protected $hidden = ['file_path'];

    // Only server-generated paths belonging to this project are eligible.
    public function attachmentPath(): ?string
    {
        return preg_match('~^'.$this->project_id.'/[A-Za-z0-9]{40}(?:[.][A-Za-z0-9]+)?$~D', $this->file_path ?? '')
            ? $this->file_path : null;
    }

    protected $fillable = [
        'project_id',
        'parent_id',
        'type',
        'name',
        'description',
        'is_public',
        'order',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('order');
    }
}
