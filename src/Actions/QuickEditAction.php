<?php

namespace MuhammadKazimSadiq\FilamentQuickEdit\Actions;

use Filament\Actions\EditAction;

class QuickEditAction extends EditAction
{
    use HasQuickFields;

    public static function getDefaultName(): ?string
    {
        return 'quick-edit';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->modal();

        $this->url(null);

        $this->form(function (QuickEditAction $action, \Livewire\Component $livewire): array {
            if (method_exists($livewire, 'form')) {
                $schema = $livewire->form(\Filament\Schemas\Schema::make($livewire));
            } elseif (method_exists($livewire, 'getResource')) {
                $schema = $livewire::getResource()::form(\Filament\Schemas\Schema::make($livewire));
            } else {
                return [];
            }

            return $action->extractQuickFields($schema->getComponents());
        });
    }
}
