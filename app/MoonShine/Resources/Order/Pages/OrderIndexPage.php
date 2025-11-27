<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Relationships\BelongsTo;
use App\MoonShine\Resources\Customer\CustomerResource;
use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Support\ListOf;
use Throwable;

/**
 * @extends IndexPage<OrderResource>
 */
class OrderIndexPage extends IndexPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
protected function fields(): iterable
{
    return [
        ID::make()->sortable(),
        Text::make('Número de Pedido', 'order_number')->sortable(),
        Number::make('Cantidad', 'quantity'),
        Number::make('Total', 'total'),
        Select::make('Estado', 'status')
            ->options([
                'pending' => 'Pendiente',
                'processing' => 'En Proceso',
                'completed' => 'Completado',
                'cancelled' => 'Cancelado',
            ]),
        Date::make('Fecha del Pedido', 'order_date')->sortable(),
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