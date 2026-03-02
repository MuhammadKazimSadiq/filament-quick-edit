<?php

namespace MuhammadKazimSadiq\FilamentQuickEdit\Actions;

use Filament\Forms\Components\Field;

trait HasQuickFields
{
    protected array $selectedFields = [];

    protected array $excludedFields = [];

    protected bool $onlyRequiredFields = false;

    public function selectFields(array $fields): static
    {
        $this->selectedFields = $fields;

        return $this;
    }

    public function excludeFields(array $fields): static
    {
        $this->excludedFields = $fields;

        return $this;
    }

    public function onlyRequiredFields(bool $condition = true): static
    {
        $this->onlyRequiredFields = $condition;

        return $this;
    }

    public function getSelectedFields(): array
    {
        return $this->selectedFields;
    }

    public function getExcludedFields(): array
    {
        return $this->excludedFields;
    }

    public function getOnlyRequiredFields(): bool
    {
        return $this->onlyRequiredFields;
    }

    protected function extractQuickFields(array $components): array
    {
        $fieldsToKeep = [];
        $selectedFields = $this->getSelectedFields();
        $excludedFields = $this->getExcludedFields();
        $onlyRequiredFields = $this->getOnlyRequiredFields();

        $extract = function (array $components) use (&$extract, &$fieldsToKeep, $selectedFields, $excludedFields, $onlyRequiredFields) {
            foreach ($components as $component) {
                if ($component instanceof Field) {
                    $name = $component->getName();

                    $shouldKeep = false;

                    if (empty($selectedFields) && ! $onlyRequiredFields) {
                        $shouldKeep = true;
                    }

                    if (! empty($selectedFields) && in_array($name, $selectedFields)) {
                        $shouldKeep = true;
                    }

                    if ($onlyRequiredFields && $component->isRequired()) {
                        $shouldKeep = true;
                    }

                    if (! empty($excludedFields) && in_array($name, $excludedFields)) {
                        $shouldKeep = false;
                    }

                    if ($shouldKeep) {
                        $fieldsToKeep[] = $component;
                    }
                } elseif (method_exists($component, 'getChildComponents')) {
                    $extract($component->getChildComponents());
                }
            }
        };

        $extract($components);

        return $fieldsToKeep;
    }
}
