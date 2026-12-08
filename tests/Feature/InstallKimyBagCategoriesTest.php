<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\PackageCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class InstallKimyBagCategoriesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_creates_five_categories_once_without_overwriting_edits(): void
    {
        $company = Company::factory()->create(['name' => config('kimy.company.name')]);
        $other = Company::factory()->create();

        $this->artisan('kimy:install-bag-categories')->assertSuccessful();
        $this->assertSame(5, $company->packageCategories()->count());
        $this->assertSame(0, $other->packageCategories()->count());
        $this->assertSame([
            'extra-large-black-bag' => 'Bolsa negra extra grande',
            'kraft-bag' => 'Bolsa kraft',
            'large-green-bag' => 'Bolsa grande verde',
            'medium-black-bag' => 'Bolsa negra mediana',
            'small-pink-bag' => 'Bolsa pequeña rosada',
        ], $company->packageCategories()->orderBy('visual_key')->pluck('name', 'visual_key')->all());

        foreach ($company->packageCategories as $category) {
            $this->assertSame('2.00', $category->price);
            $this->assertSame('2.00', $category->weekly_storage_increment);
            $this->assertSame(1, $category->storage_increment_interval_weeks);
            $this->assertTrue($category->active);
        }

        $category = $company->packageCategories->firstWhere('visual_key', 'small-pink-bag');
        $category->update(['name' => 'Nombre editado', 'price' => '9.00', 'active' => false]);
        $this->artisan('kimy:install-bag-categories')->assertSuccessful();
        $this->assertSame(5, $company->packageCategories()->count());
        $this->assertSame('Nombre editado', $category->fresh()->name);
        $this->assertSame('9.00', $category->fresh()->price);
        $this->assertFalse($category->fresh()->active);
        $this->assertSame('small-pink-bag', $category->fresh()->visual_key);
    }

    public function test_conflicting_existing_category_rolls_back_without_modification(): void
    {
        $company = Company::factory()->create(['name' => config('kimy.company.name')]);
        $existing = PackageCategory::factory()->for($company)->create(['name' => 'Bolsa kraft', 'price' => '7.00']);

        $this->artisan('kimy:install-bag-categories')->assertFailed();
        $this->assertSame(1, $company->packageCategories()->count());
        $this->assertSame('7.00', $existing->fresh()->price);
        $this->assertNull($existing->fresh()->visual_key);
    }

    public function test_explicit_company_ulid_selects_only_that_company(): void
    {
        $company = Company::factory()->create();
        $other = Company::factory()->create();
        $this->artisan('kimy:install-bag-categories', ['--company' => $company->ulid])->assertSuccessful();
        $this->assertSame(5, $company->packageCategories()->count());
        $this->assertSame(0, $other->packageCategories()->count());
        $this->artisan('kimy:install-bag-categories', ['--company' => 'not-a-company'])->assertFailed();
    }

    public function test_reception_form_exposes_visual_key_without_exposing_other_companies(): void
    {
        $company = Company::factory()->create();
        $user = User::factory()->for($company)->create();
        $this->artisan('kimy:install-bag-categories', ['--company' => $company->ulid])->assertSuccessful();
        PackageCategory::factory()->create(['name' => 'Categoría ajena', 'visual_key' => 'other-company-only']);

        $this->actingAs($user)->get(route('packages.create'))
            ->assertOk()
            ->assertSee('data-category-visual-key="small-pink-bag"', false)
            ->assertDontSee('other-company-only');
    }
}
