<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use MoonShine\Laravel\Pages\Crud\DetailPage;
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
 * @extends DetailPage<OrderResource>
 */
class OrderDetailPage extends DetailPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Número de Pedido', 'order_number'),
            Number::make('Cantidad', 'quantity'),
            Number::make('Precio Unitario', 'unit_price'),
            Number::make('Total', 'total'),
            Select::make('Estado', 'status')
                ->options([
                    'pending' => 'Pendiente',
                    'processing' => 'En Proceso',
                    'completed' => 'Completado',
                    'cancelled' => 'Cancelado',
                ]),
            Date::make('Fecha del Pedido', 'order_date'),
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
