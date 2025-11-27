<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use App\Http\Requests\OrderRequest;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;  // ← ESTE
use MoonShine\UI\Components\Layout\Box;
use App\Models\Customer;  // ← AGREGAR
use App\Models\Product;   // ← AGREGAR
use Throwable;

/**
 * @extends FormPage<OrderResource>
 */
class OrderFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Número de Pedido', 'order_number')->required(),
                
                Select::make('Cliente', 'customer_id')
                    ->options(Customer::pluck('name', 'id')->toArray())
                    ->required(),
                
                Select::make('Producto', 'product_id')
                    ->options(Product::pluck('name', 'id')->toArray())
                    ->required(),
                
                Number::make('Cantidad', 'quantity')->required()->min(1),
                Number::make('Precio Unitario', 'unit_price')->required()->min(0)->step(0.01),
                Number::make('Total', 'total')->required()->min(0)->step(0.01),
                
                Select::make('Estado', 'status')
                    ->options([
                        'pending' => 'Pendiente',
                        'processing' => 'En Proceso',
                        'completed' => 'Completado',
                        'cancelled' => 'Cancelado',
                    ])
                    ->default('pending')
                    ->required(),
                
                Date::make('Fecha del Pedido', 'order_date')->required(),
            ]),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function formButtons(): ListOf
    {
        return parent::formButtons();
    }

protected function rules(DataWrapperContract $item): array
{
    $request = new OrderRequest();
    $request->setRouteResolver(function () use ($item) {
        return app('router')->current()->setParameter('order', $item);
    });
    return $request->rules();
}

    protected function modifyFormComponent(FormBuilderContract $component): FormBuilderContract
    {
        return $component;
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