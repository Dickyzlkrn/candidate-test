<?php

namespace Tests\Unit\Support;

use App\Support\DashboardNavigation;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class DashboardNavigationTest extends TestCase
{
    #[DataProvider('routeSectionProvider')]
    public function test_it_resolves_only_one_active_section_for_a_route(?string $routeName, ?string $expectedSection): void
    {
        $this->assertSame($expectedSection, DashboardNavigation::activeSection($routeName));
    }

    public static function routeSectionProvider(): array
    {
        return [
            'overview route' => ['dashboard', DashboardNavigation::OVERVIEW],
            'suppliers index route' => ['suppliers.index', DashboardNavigation::SUPPLIERS],
            'supplier show route' => ['suppliers.show', DashboardNavigation::SUPPLIERS],
            'supplier create route' => ['suppliers.create', DashboardNavigation::ADD_SUPPLIER],
            'layup show route' => ['suppliers.layups.show', DashboardNavigation::SUPPLIERS],
            'import preview route' => ['suppliers.import.preview', DashboardNavigation::SUPPLIERS],
            'profile route' => ['profile.edit', DashboardNavigation::PROFILE],
            'unknown route' => ['login', null],
            'missing route' => [null, null],
        ];
    }
}
