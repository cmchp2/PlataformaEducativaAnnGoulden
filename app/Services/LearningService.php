<?php

namespace App\Services;

use App\Models\User;
use App\Models\Topic;
use App\Models\TopicProgress;

class LearningService
{
    public function initializeProgress(User $user)
    {
        $topics = Topic::all();
        $subjects = $topics->pluck('subject')->unique();

        foreach ($subjects as $subject) {
            $firstTopicInSubject = $topics->where('subject', $subject)->sortBy('id')->first();
            if ($firstTopicInSubject) {
                TopicProgress::updateOrCreate(
                    ['user_id' => $user->id, 'topic_id' => $firstTopicInSubject->id],
                    ['status' => 'disponible']
                );
            }
        }

        // Asegurarse de que el resto de temas existen para el usuario
        foreach ($topics as $topic) {
            TopicProgress::firstOrCreate(
                ['user_id' => $user->id, 'topic_id' => $topic->id],
                // El estado por defecto es 'bloqueado'
            );
        }
    }

    public function unlockNextTopic(User $user, Topic $completedTopic)
    {
        // 1. Marcar el tema actual como completado
        TopicProgress::where('user_id', $user->id)
            ->where('topic_id', $completedTopic->id)
            ->update(['status' => 'completado']);

        // 2. Encontrar el siguiente tema en la misma asignatura
        $nextTopic = Topic::where('subject', $completedTopic->subject)
            ->where('id', ' > ', $completedTopic->id)
            ->orderBy('id', 'asc')
            ->first();

        // 3. Si existe, cambiar su estado a disponible
        if ($nextTopic) {
            TopicProgress::where('user_id', $user->id)
                ->where('topic_id', $nextTopic->id)
                ->update(['status' => 'disponible']);
        }
    }
}