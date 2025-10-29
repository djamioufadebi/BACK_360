<?php

namespace App\Observers;

use Modules\TaskManagement\Entities\Section;

class SectionObserver
{
    /**
     * Handle the Section "created" event.
     */
   public function saving(Section $section): void
    {
        $allCompleted = $section->tasks()
            ->where('is_completed', true)
            ->count() === $section->tasks()->count();
        if ($allCompleted && ! $section->is_completed) {
            $section->is_completed = true;
            $section->completed_at = now();
        } elseif (! $allCompleted && $section->is_completed) {
            $section->is_completed = false;
            $section->completed_at = null;
        }
    }

   
}
