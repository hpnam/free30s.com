<?php

namespace Database\Seeders;

use App\Models\BoosterService;
use App\Models\Platform;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkspaceDemoSeeder extends Seeder
{
    public function run(): void
    {
        $platforms = [
            'tiktok' => [
                'name' => 'TikTok',
                'description' => 'Dịch vụ tăng trưởng TikTok: view, follow, tym, bình luận.',
                'featured_image' => 'https://cdn.baolike.vn/platforms/tiktok.png',
                'categories' => [
                    [
                        'name' => 'TikTok Followers',
                        'code' => 'tt_followers',
                        'description' => 'Tăng follower tài khoản cá nhân/doanh nghiệp.',
                        'services' => [
                            [
                                'name' => 'TikTok Followers Global',
                                'code' => 'TT-FOLLOW-GLB',
                                'unit_price' => 0.35,
                                'description' => 'Follower quốc tế, tốc độ nhanh, an toàn.',
                            ],
                            [
                                'name' => 'TikTok Followers Vietnam',
                                'code' => 'TT-FOLLOW-VN',
                                'unit_price' => 0.52,
                                'description' => 'Follower Việt Nam, chất lượng cao, giữ ổn định.',
                            ],
                        ],
                    ],
                    [
                        'name' => 'TikTok Views',
                        'code' => 'tt_views',
                        'description' => 'Tăng view video giúp lên xu hướng.',
                        'services' => [
                            [
                                'name' => 'TikTok Video Views Turbo',
                                'code' => 'TT-VIEW-TURBO',
                                'unit_price' => 0.08,
                                'description' => 'View tốc độ cực nhanh, phù hợp livestream và chiến dịch ngắn.',
                            ],
                            [
                                'name' => 'TikTok Video Views Retention',
                                'code' => 'TT-VIEW-RET',
                                'unit_price' => 0.12,
                                'description' => 'View giữ lại lâu hơn, tăng tỉ lệ đề xuất.',
                            ],
                        ],
                    ],
                ],
            ],
            'facebook' => [
                'name' => 'Facebook',
                'description' => 'Fanpage, like, comment và livestrean boost cho Facebook.',
                'featured_image' => 'https://cdn.baolike.vn/platforms/facebook.png',
                'categories' => [
                    [
                        'name' => 'Fanpage Likes',
                        'code' => 'fb_page_likes',
                        'description' => 'Tăng like Fanpage nhanh chóng.',
                        'services' => [
                            [
                                'name' => 'Fanpage Likes Global',
                                'code' => 'FB-LIKE-GLB',
                                'unit_price' => 0.19,
                                'description' => 'Like quốc tế, tốc độ ổn định.',
                            ],
                            [
                                'name' => 'Fanpage Likes Vietnam',
                                'code' => 'FB-LIKE-VN',
                                'unit_price' => 0.27,
                                'description' => 'Like người Việt, uy tín cho thương hiệu nội địa.',
                            ],
                        ],
                    ],
                    [
                        'name' => 'Livestream Viewers',
                        'code' => 'fb_live',
                        'description' => 'Tăng người xem livestream giúp tăng tương tác.',
                        'services' => [
                            [
                                'name' => 'Facebook Live Viewers Stable',
                                'code' => 'FB-LIVE-STB',
                                'unit_price' => 0.45,
                                'description' => 'Giữ người xem ổn định trong suốt buổi live.',
                            ],
                        ],
                    ],
                    [
                        'name' => 'Post Likes',
                        'code' => 'fb_post_likes',
                        'description' => 'Tăng lượt like cho bài viết/bài quảng cáo trên Facebook.',
                        'services' => [
                            [
                                'name' => 'SV1 - Facebook Post Likes Max Speed',
                                'code' => 'FB-POSTLIKE-SV1',
                                'unit_price' => 0.11,
                                'description' => 'Like bài viết tốc độ cao, phù hợp các chiến dịch lan toả nhanh.',
                            ],
                            [
                                'name' => 'SV2 - Facebook Post Likes Steady',
                                'code' => 'FB-POSTLIKE-SV2',
                                'unit_price' => 0.14,
                                'description' => 'Like lên đều đặn trong 24h, hạn chế tụt.',
                            ],
                            [
                                'name' => 'SV3 - Facebook Post Likes Premium VN',
                                'code' => 'FB-POSTLIKE-SV3',
                                'unit_price' => 0.21,
                                'description' => 'Like người Việt chất lượng cao, hạn chế checkpoint nội dung quảng cáo.',
                            ],
                        ],
                    ],
                ],
            ],
            'youtube' => [
                'name' => 'YouTube',
                'description' => 'Lượt xem, đăng ký và tương tác cho kênh YouTube.',
                'featured_image' => 'https://cdn.baolike.vn/platforms/youtube.png',
                'categories' => [
                    [
                        'name' => 'YouTube Views',
                        'code' => 'yt_views',
                        'description' => 'View giữ thời lượng, phù hợp bật kiếm tiền.',
                        'services' => [
                            [
                                'name' => 'YouTube Views Retention 2 phút',
                                'code' => 'YT-VIEW-120S',
                                'unit_price' => 0.30,
                                'description' => 'View giữ 120s, geotarget đa quốc gia.',
                            ],
                        ],
                    ],
                    [
                        'name' => 'YouTube Subscribers',
                        'code' => 'yt_sub',
                        'description' => 'Tăng số người đăng ký kênh.',
                        'services' => [
                            [
                                'name' => 'YouTube Subscribers Worldwide',
                                'code' => 'YT-SUB-GLB',
                                'unit_price' => 0.65,
                                'description' => 'Sub ổn định, giảm tối thiểu.',
                            ],
                        ],
                    ],
                ],
            ],
            'instagram' => [
                'name' => 'Instagram',
                'description' => 'Follower, like và story view cho Instagram.',
                'featured_image' => 'https://cdn.baolike.vn/platforms/instagram.png',
                'categories' => [
                    [
                        'name' => 'Instagram Followers',
                        'code' => 'ig_followers',
                        'description' => 'Follower nữ, follower quốc tế.',
                        'services' => [
                            [
                                'name' => 'Instagram Followers Female',
                                'code' => 'IG-FOLLOW-FEM',
                                'unit_price' => 0.48,
                                'description' => 'Follower nữ đẹp, phù hợp shop thời trang.',
                            ],
                            [
                                'name' => 'Instagram Followers Global',
                                'code' => 'IG-FOLLOW-GLB',
                                'unit_price' => 0.32,
                                'description' => 'Follower mix quốc tế, tốc độ nhanh.',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($platforms as $platformKey => $platformData) {
            $platform = Platform::updateOrCreate(
                ['code' => Str::upper($platformKey)],
                [
                    'name' => $platformData['name'],
                    'description' => $platformData['description'],
                    'featured_image' => $platformData['featured_image'],
                ]
            );

            foreach ($platformData['categories'] as $categoryData) {
                $category = ServiceCategory::updateOrCreate(
                    ['code' => $categoryData['code']],
                    [
                        'platform_id' => $platform->id,
                        'name' => $categoryData['name'],
                        'description' => $categoryData['description'],
                        'featured_image' => $platform->featured_image,
                    ]
                );

                foreach ($categoryData['services'] as $serviceData) {
                    $service = BoosterService::updateOrCreate(
                        ['code' => $serviceData['code']],
                        [
                            'name' => $serviceData['name'],
                            'unit_price' => $serviceData['unit_price'],
                            'description' => $serviceData['description'],
                            'featured_image' => $platform->featured_image,
                            'operation_mode' => 'automation',
                            'status' => 'enable',
                            'tags' => ['demo', $platformData['name']],
                            'validation_config' => [],
                            'api_config' => [],
                        ]
                    );

                    $category->boosterServices()->syncWithoutDetaching($service->id);
                }
            }
        }
    }
}
