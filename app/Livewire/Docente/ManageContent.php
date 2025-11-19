<?php

namespace App\Livewire\Docente;

use Livewire\Component;
use App\Models\Content;
use App\Models\Topic;
use Illuminate\Support\Facades\Auth;

class ManageContent extends Component
{
    public $contents, $topics;
    public $title, $body, $topic_id, $content_id;
    public $isOpen = 0;

    protected $rules = [
        'title' => 'required|string|max:255',
        'body' => 'required|string',
        'topic_id' => 'required|exists:topics,id',
    ];

    public function mount()
    {
        $this->loadContents();
        $this->loadTopics();
    }

    public function loadContents()
    {
        $this->contents = Content::where('user_id', Auth::id())->latest()->get();
    }

    public function loadTopics()
    {
        $teacher = Auth::user();
        $assignedGrades = $teacher->assignments()->pluck('grade')->unique();
        $this->topics = Topic::whereIn('grade_level', $assignedGrades)->orderBy('name')->get();
    }

    public function create()
    {
        $this->resetForm();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function resetForm()
    {
        $this->title = '';
        $this->body = '';
        $this->topic_id = '';
        $this->content_id = null;
    }

    public function save()
    {
        $this->validate();

        Content::updateOrCreate(['id' => $this->content_id], [
            'title' => $this->title,
            'body' => $this->body,
            'topic_id' => $this->topic_id,
            'user_id' => Auth::id(),
        ]);

        session()->flash('message', 
            $this->content_id ? 'Contenido actualizado exitosamente.' : 'Contenido creado exitosamente.');

        $this->closeModal();
        $this->resetForm();
        $this->loadContents();
    }

    public function edit($id)
    {
        $content = Content::findOrFail($id);
        // Authorization check
        if ($content->user_id !== Auth::id()) {
            abort(403);
        }

        $this->content_id = $id;
        $this->title = $content->title;
        $this->body = $content->body;
        $this->topic_id = $content->topic_id;

        $this->openModal();
    }

    public function delete($id)
    {
        $content = Content::findOrFail($id);
        // Authorization check
        if ($content->user_id !== Auth::id()) {
            abort(403);
        }
        
        $content->delete();
        session()->flash('message', 'Contenido eliminado exitosamente.');
        $this->loadContents();
    }

    public function render()
    {
        return view('livewire.docente.manage-content')
            ->layout('layouts.app');
    }
}