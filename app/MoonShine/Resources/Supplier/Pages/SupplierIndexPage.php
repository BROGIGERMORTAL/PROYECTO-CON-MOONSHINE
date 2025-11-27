<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Supplier\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use App\MoonShine\Resources\Supplier\SupplierResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Switcher;
use MoonShine\Support\ListOf;
use Throwable;

/**
 * @extends IndexPage<SupplierResource>
 */
class SupplierIndexPage extends IndexPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
protected function fields(): iterable
{
    return [
        ID::make()->sortable(),
        Text::make('Nombre', 'name')->sortable(),
        Email::make('Email', 'email'),
        Text::make('Teléfono', 'phone'),  // ← Esta línea está bien
        Switcher::make('Activo', 'active'),
    ];
}

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function topLayer(): array
    {
        return [
            ...parent::topLayer()
        ];
    }

    protected function mainLayer(): array
    {
        return [
            ...parent::mainLayer()
        ];
    }

    protected function bottomLayer(): array
    {
        return [
            ...parent::bottomLayer()
        ];
    }
}
