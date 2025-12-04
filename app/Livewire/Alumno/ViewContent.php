<?php

namespace App\Livewire\Alumno;

use App\Models\Content;
use App\Models\Topic;
use Livewire\Component;

class ViewContent extends Component
{
    public Topic $topic;
    public ?Content $content = null;

    public function mount(Topic $topic)
    {
        $this->topic = $topic;
        $this->content = Content::where('topic_id', $topic->id)->first();
    }

    public function render()
    {
        return view('livewire.alumno.view-content', [
            'topic' => $this->topic,
            'content' => $this->content,
        ])->layout('layouts.app');
    }
}
