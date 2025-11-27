<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Supplier;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;
use App\Policies\SupplierPolicy; 
use App\MoonShine\Resources\Supplier\Pages\SupplierIndexPage;
use App\MoonShine\Resources\Supplier\Pages\SupplierFormPage;
use App\MoonShine\Resources\Supplier\Pages\SupplierDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;

/**
 * @extends ModelResource<Supplier, SupplierIndexPage, SupplierFormPage, SupplierDetailPage>
 */
class SupplierResource extends ModelResource
{
    protected string $model = Supplier::class;

    protected string $title = 'Proveedores';

    protected ?string $policyClass = SupplierPolicy::class;

    protected function pages(): array
    {
        return [
            SupplierIndexPage::class,
            SupplierFormPage::class,
            SupplierDetailPage::class,
        ];
    }
}