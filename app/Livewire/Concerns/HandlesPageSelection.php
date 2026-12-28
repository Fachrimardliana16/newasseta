<?php

namespace App\Livewire\Concerns;

trait HandlesPageSelection
{
    public function updatedSelectPage($value = null): void
    {
        $checked = $value === null ? (bool) $this->selectPage : (bool) $value;
        $this->selectPage = $checked;
        $this->selected = $checked ? array_values(array_map('strval', $this->pageIds)) : [];
    }

    public function updatedSelected($value = null): void
    {
        $selected = array_map('strval', is_array($this->selected) ? $this->selected : []);
        $pageIds = array_map('strval', $this->pageIds);

        $this->selectPage = $pageIds !== [] && array_diff($pageIds, $selected) === [];
    }

    public function updatedPage($page = null, $pageName = null): void
    {
        $this->clearSelection();
    }
}
