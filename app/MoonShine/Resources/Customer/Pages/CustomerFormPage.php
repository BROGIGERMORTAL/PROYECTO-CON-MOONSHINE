<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Customer\Pages;

use App\Http\Requests\CustomerRequest;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use App\MoonShine\Resources\Customer\CustomerResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Components\Layout\Box;
use Throwable;

/**
 * @extends FormPage<CustomerResource>
 */
class CustomerFormPage extends FormPage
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
                Email::make('Email', 'email')->required(),
                Text::make('Teléfono', 'phone'),
                Textarea::make('Dirección', 'address'),
                Date::make('Fecha de Nacimiento', 'birth_date'),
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
    $request = new CustomerRequest();
    $request->setRouteResolver(function () use ($item) {
        return app('router')->current()->setParameter('customer', $item);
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