<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GroupMenuAccess;

class MenuSeeder extends Seeder
{
    /**
     * Seed group_menu_access for Super Admin using all codes from config/menu.php.
     */
    public function run(): void
    {
        $codes = $this->collectCodes(config('menu.main_menu', []));

        foreach ($codes as $code) {
            GroupMenuAccess::create([
                'group_id' => 1,
                'menu_code' => $code,
                'can_create' => true,
                'can_read' => true,
                'can_update' => true,
                'can_delete' => true,
            ]);
        }
    }

    private function collectCodes(array $menus): array
    {
        $codes = [];
        foreach ($menus as $menu) {
            $codes[] = $menu['code'];
            if (is_array($menu['sub_menu'])) {
                foreach ($menu['sub_menu'] as $child) {
                    $codes[] = $child['code'];
                }
            }
        }
        return $codes;
    }
}
