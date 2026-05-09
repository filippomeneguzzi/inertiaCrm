<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match($this) {
            self::Todo => 'Da fare',
            self::InProgress => 'In corso',
            self::Done => 'Completata',
        };
    }
}
