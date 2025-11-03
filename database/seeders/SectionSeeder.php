<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Section;
class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = ['السياسة', 'الرياضة', 'الاقتصاد', 'الفن', 'التكنولوجيا'];
        $descriptions = [
            'تابع آخر التطورات والأخبار في عالم السياسة والمستجدات الإقليمية والدولية، وتحليلات لأبرز القضايا السياسية محليًا وعالميًا.', 
            'تابع آخر الأخبار والتطورات في عالم الرياضة والبطولات المحلية والعالمية، وكن على اطلاع دائم بنتائج المباريات وتحليلات الأداء وأبرز الأحداث الرياضية.', 
            'تابع آخر التطورات والأخبار في عالم الاقتصاد والأسواق المالية والمستجدات الاقتصادية المحلية والعالمية', 
            'تابع آخر الأخبار والتطورات في عالم الفن والثقافة، وكن على اطلاع دائم بأحدث المعارض والفعاليات الفنية والأدبية.', 
            'تابع آخر الأخبار والتطورات في عالم التكنولوجيا والابتكار، وكن على اطلاع دائم بأحدث المنتجات والتوجهات التكنولوجية.'
        ];

        foreach ($sections as $index => $section) {
            Section::firstOrCreate(['title' => $section, 'description' => $descriptions[$index]]);
        }
    }
}
