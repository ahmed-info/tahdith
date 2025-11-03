<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Model\Section;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(6);
$imageNumber = $this->faker->numberBetween(1, 50);
    $imagePath = "articles/images/image-{$imageNumber}.jpg";
        return [
            'title' => $title,
            'content' => $this->faker->paragraphs(5, true),
            'image' => $imagePath,
            'image_path' => $imagePath,
            'video_path' => $this->faker->optional(0.3)->url(),
            'image_thumbnail' => $this->faker->optional(0.7)->imageUrl(300, 200, 'news', true),
            'video_thumbnail' => $this->faker->optional(0.3)->imageUrl(300, 200, 'video', true),
            'media_metadata' => $this->faker->optional(0.5)->passthrough(
                json_encode([
                    'width' => $this->faker->numberBetween(600, 1920),
                    'height' => $this->faker->numberBetween(400, 1080),
                    'duration' => $this->faker->numberBetween(30, 300),
                    'format' => $this->faker->randomElement(['mp4', 'avi', 'mov'])
                ])
            ),
            'count_views' => $this->faker->numberBetween(0, 10000),
            'section_id' =>$this->faker->numberBetween(7, 11),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * إعدادات إضافية للـ Factory
     */
    public function configure()
    {
        return $this->afterMaking(function ($article) {
            // عمليات إضافية بعد إنشاء المقال
        })->afterCreating(function ($article) {
            // عمليات إضافية بعد حفظ المقال في قاعدة البيانات
        });
    }

    /**
     * حالة للمقالات ذات الصور فقط
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => $this->faker->imageUrl(800, 600, 'news', true),
            'image_path' => 'articles/images/' . Str::random(10) . '.jpg',
            'video_path' => null,
        ]);
    }

    /**
     * حالة للمقالات ذات الفيديو فقط
     */
    public function withVideo(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => null,
            'video_path' => 'articles/videos' . Str::random(10) . '.mp4',
            'video_thumbnail' => $this->faker->imageUrl(300, 200, 'video', true),
        ]);
    }

    /**
     * حالة للمقالات الشائعة
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'count_views' => $this->faker->numberBetween(5000, 50000),
        ]);
    }

    /**
     * حالة لمقالات قسم معين
     */
    public function forSection($sectionId): static
    {
        return $this->state(fn (array $attributes) => [
            'section_id' => $sectionId,
        ]);
    }
}
