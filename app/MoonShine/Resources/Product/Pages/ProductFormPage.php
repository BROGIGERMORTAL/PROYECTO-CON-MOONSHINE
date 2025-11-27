<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use App\Http\Requests\ProductRequest;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;  // ← AGREGAR ESTE
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Components\Layout\Box;
use App\Models\Category;  // ← AGREGAR ESTE
use App\Models\Supplier;  // ← AGREGAR ESTE
use Throwable;

/**
 * @extends FormPage<ProductResource>
 */
class ProductFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Nombre', 'name')->required(),
                Text::make('SKU', 'sku')->required(),
                Textarea::make('Descripción', 'description'),
                Number::make('Precio', 'price')->required()->min(0)->step(0.01),
                Number::make('Stock', 'stock')->required()->min(0),
                
                Select::make('Categoría', 'category_id')
                    ->options(Category::pluck('name', 'id')->toArray())
                    ->required(),
                
                Select::make('Proveedor', 'supplier_id')
                    ->options(Supplier::pluck('name', 'id')->toArray())
                    ->required(),
                
                Switcher::make('Activo', 'active')->default(true),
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
    $request = new ProductRequest();
    $request->setRouteResolver(function () use ($item) {
        return app('router')->current()->setParameter('product', $item);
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