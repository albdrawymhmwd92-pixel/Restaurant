<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $translations = [
        'Miso glazed salmon' => ['سمك سلمون مشوي', 'الأطباق الرئيسية'],
        'Charred broccolini' => ['بروكلي مشوي بالثوم', 'الأطباق الجانبية'],
        'Burrata & heirloom tomato' => ['سلطة جبن البوراتا والطماطم', 'السلطات'],
        'Garden spritz' => ['كوكتيل فوار بالفواكه', 'المشروبات'],
        'Olive oil cake' => ['كيكة زيت الزيتون', 'الحلويات'],
    ];

    public function up(): void
    {
        $hadLegacyItems = DB::table('menu_items')
            ->whereIn('name', array_keys($this->translations))
            ->exists();

        foreach ($this->translations as $oldName => [$name, $category]) {
            DB::table('menu_items')
                ->where('name', $oldName)
                ->update(['name' => $name, 'category' => $category, 'updated_at' => now()]);
        }

        if (! $hadLegacyItems) {
            return;
        }

        $additionalItems = [
            ['name' => 'فريك بالجمبري والمشروم', 'category' => 'الأطباق الرئيسية', 'price' => 24, 'orders_today' => 19, 'image' => 'greens'],
            ['name' => 'حمص باللحم والصنوبر', 'category' => 'المقبلات', 'price' => 13, 'orders_today' => 17, 'image' => 'burrata'],
            ['name' => 'ليمونادة زهر البرتقال', 'category' => 'المشروبات', 'price' => 9, 'orders_today' => 14, 'image' => 'spritz'],
            ['name' => 'سلطة خضراء', 'category' => 'السلطات', 'price' => 10, 'orders_today' => 11, 'image' => 'salad'],
            ['name' => 'بيتزا مارغريتا', 'category' => 'الأطباق الرئيسية', 'price' => 22, 'orders_today' => 16, 'image' => 'pizza'],
            ['name' => 'شوربة عدس', 'category' => 'الشوربات', 'price' => 9, 'orders_today' => 13, 'image' => 'soup'],
            ['name' => 'دجاج مشوي بالأعشاب', 'category' => 'الأطباق الرئيسية', 'price' => 24, 'orders_today' => 9, 'image' => 'chicken'],
        ];

        foreach ($additionalItems as $item) {
            if (DB::table('menu_items')->where('name', $item['name'])->exists()) {
                continue;
            }

            DB::table('menu_items')->insert($item + [
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $reverseTranslations = [
            'سمك سلمون مشوي' => ['Miso glazed salmon', 'Mains'],
            'بروكلي مشوي بالثوم' => ['Charred broccolini', 'Sides'],
            'سلطة جبن البوراتا والطماطم' => ['Burrata & heirloom tomato', 'Starters'],
            'كوكتيل فوار بالفواكه' => ['Garden spritz', 'Drinks'],
            'كيكة زيت الزيتون' => ['Olive oil cake', 'Desserts'],
        ];

        foreach ($reverseTranslations as $name => [$oldName, $category]) {
            DB::table('menu_items')
                ->where('name', $name)
                ->update(['name' => $oldName, 'category' => $category, 'updated_at' => now()]);
        }
    }
};
