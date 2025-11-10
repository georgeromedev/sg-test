<?php

namespace App\Models;

use Exception;

class Owner
{
    public function __construct(
        public string $title,
        public string $last_name,
        public string $first_name = '',
        public string $initial = ''
    ) {
        if (empty($this->title)) {
            throw new Exception('The title field is required.');
        }

        if (empty($this->last_name)) {
            throw new Exception("The last name field is required.");
        }
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'first_name' => $this->first_name,
            'initial' => $this->initial,
            'last_name' => $this->last_name,
        ];
    }
}
