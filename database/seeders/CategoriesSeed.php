<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'الهواتف الذكية',
                'description' => 'أحدث الموديلات من الهواتف الذكية بأنظمة أندرويد و iOS، مع تقنيات متطورة وشاشات عالية الجودة.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
            [
                'name' => 'أجهزة الكمبيوتر واللابتوبات',
                'description' => 'لابتوبات وأجهزة مكتبية قوية تناسب العمل، الدراسة، والألعاب الإلكترونية.',
                'image_path' => 'assets/img/categories/laptops.jpg',
            ],
            [
                'name' => 'الأجهزة اللوحية (تابلت)',
                'description' => 'أجهزة لوحية عملية وأنيقة لتجربة تصفح ودراسة وترفيه أسهل.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
            [
                'name' => 'ملحقات الكمبيوتر',
                'description' => 'لوحات مفاتيح، فأرات، سماعات، وملحقات تقنية لتحسين تجربة استخدامك.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
            [
                'name' => 'الشاشات',
                'description' => 'شاشات كمبيوتر وتلفاز عالية الدقة تناسب العمل والألعاب ومشاهدة الأفلام بجودة استثنائية.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
            [
                'name' => 'السماعات والأجهزة الصوتية',
                'description' => 'سماعات بلوتوث، سماعات رأس، وسماعات محيطية تمنحك تجربة صوت نقية وغامرة.',
                'image_path' => 'assets/img/categories/audio.jpg',
            ],
            [
                'name' => 'الكاميرات والإكسسوارات',
                'description' => 'كاميرات تصوير احترافية وكاميرات أكشن مع إكسسواراتها لتوثيق أجمل لحظاتك.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
            [
                'name' => 'الأجهزة القابلة للارتداء (Wearables)',
                'description' => 'ساعات ذكية وأساور إلكترونية لمتابعة لياقتك وصحتك مع اتصال دائم بالهاتف.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
            [
                'name' => 'ألعاب الفيديو وأجهزتها',
                'description' => 'أحدث أجهزة الألعاب مع وحدات التحكم والألعاب الأكثر طلبًا.',
                'image_path' => 'assets\img\categories/labtop.jpg',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

    }
}
