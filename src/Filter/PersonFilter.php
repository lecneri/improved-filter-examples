<?php

namespace App\Filter;

use Lecneri\ImprovedFilter\Filter\AbstractFilter;
use Lecneri\ImprovedFilter\Enum\FilterSupportedTypes;

class PersonFilter extends AbstractFilter
{
    public function configureFilter(): void
    {
        $this->addMappedTerm('nome', 'name', [
            FilterSupportedTypes::STRING,
        ]);
        $this->addMappedTerm('idade', 'age', [
            FilterSupportedTypes::INTEGER,
        ]);

        $this->addPropertyToFreeTermSearch('name');
    }
}
