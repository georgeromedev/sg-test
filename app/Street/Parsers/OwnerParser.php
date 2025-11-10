<?php

namespace App\Street\Parsers;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use App\Models\Owner;

class OwnerParser
{
    protected array $titles = [
        "Mr",
        "Mrs",
        "Mister",
        "Dr",
        "Ms",
        "Prof"
    ];

    protected array $nameSeparators = ['and', '&'];

    public function parseString(string $string)
    {
        $owners = collect();
        // first lets clean up the string
        $string = $this->cleanString($string);
        // split the string if there are multiple owners
        $multipleOwners = $this->hasMultipleOwners($string);
        if ($multipleOwners) {
            // split the string via the name separators
            $owners = $this->splitOwners($string);
        } else {
            $owners->push(['string' => $string]);
        }
        // split the owners strings into words so we can process them individually
        $owners = $owners->map(function ($owner) {
            $owner['words'] = Str::of(trim($owner['string']))->split('/[\s,]+/');
            return $owner;
        });

        // get the titles for each owner
        $owners = $owners->map(function ($owner) {
            if (in_array($owner['words'][0], $this->titles)) {
                $owner['title'] = $owner['words'][0];
                // lets get rid of the title as we no longer need it
                unset($owner['words'][0]);
                return $owner;
            }
        });

        // get the last name for each owner
        $owners = $owners->map(function ($owner, $key) use ($owners) {
            // count the words
            $wordCount = count($owner['words']);
            // if there is only 2 left then use the last item
            if (($owner['words']->count() <= 2)) {
                $owner['last_name'] = $owner['words']->last();
            }
            // if there are 0 then get the surname from the next person in the list
            if ($owner['words']->count() == 0) {
                $owner['last_name'] = $owners[$key + 1]['words']->last();
            }
            // lets get rid of the surname as we no longer need it
            unset($owner['words'][count($owner['words'])]);
            return $owner;
        });
        // get the first name and initial of each owner
        $owners = $owners->map(function ($owner, $key) use ($owners) {
            // if there are any words left then lets use them as the first name
            if (count($owner['words']) > 0) {
                $owner['first_name'] = $owner['words']->first();
                $owner['initial'] = substr($owner['first_name'], 0, 1);
            }
            // if there are no words left and there is one in the next owner then use that also sent the initial
            if (count($owner['words']) == 0) {
                if (isset($owners[$key + 1]) && $owners[$key + 1]['words']->count() > 0) {
                    $owner['first_name'] = $owners[$key + 1]['words']->first();
                    $owner['initial'] = substr($owner['first_name'], 0, 1);
                } else {
                    $owner['first_name'] = '';
                    $owner['initial'] = '';
                }
            }
            return $owner;
        });
        $models = collect();
        $owners->each(function ($owner) use ($models) {
            return $models->push((new Owner($owner['title'], $owner['last_name'], $owner['first_name'], $owner['initial'])));
        });

        return $models;
    }

    public function cleanString(string $string): string
    {
        // an array of items/characters to remove
        $removals = [
            '.'
        ];

        return Str::remove($removals, $string);
    }

    public function hasMultipleOwners(string $string): bool
    {
        return Str::contains($string, $this->nameSeparators);
    }

    public function splitOwners(string $string): Collection
    {
        $owners = collect();
        foreach ($this->nameSeparators as $sep) {
            if (Str::contains($string, $sep)) {
                // split at the separator
                $splitString = Str::of($string)->split("/$sep/");
                foreach ($splitString as $str) {
                    $owners->push(['string' => $str]);
                }
            }
        }

        return $owners;
    }
}
