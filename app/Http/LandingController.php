<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            'features'     => $this->features(),
            'steps'        => $this->steps(),
            'stats'        => $this->stats(),
            'products'     => $this->products(),
            'testimonials' => $this->testimonials(),
        ]);
    }

    /* ─── Features ──────────────────────────────────────────── */
    private function features(): array
    {
        return [
            [
                'icon'        => '🛒',
                'title'       => 'Product Marketplace',
                'description' => 'List, discover, and purchase fresh urban produce directly from women-led farms. No middlemen, fair prices, faster delivery.',
            ],
            [
                'icon'        => '🔍',
                'title'       => 'Traceability System',
                'description' => 'Track every product from seed to sale with a full digital audit trail — farm location, certification date, transit status, and more.',
            ],
            [
                'icon'        => '👩',
                'title'       => 'Women Empowerment Tools',
                'description' => 'Access financial training, peer mentorship networks, micro-loan referrals, and business analytics built for women entrepreneurs.',
            ],
            [
                'icon'        => '📱',
                'title'       => 'Mobile-Friendly Access',
                'description' => 'Fully optimised for low-bandwidth smartphones. List products, track orders, and get paid from anywhere — even offline.',
            ],
        ];
    }

    /* ─── How It Works ──────────────────────────────────────── */
    private function steps(): array
    {
        return [
            [
                'icon'        => '📝',
                'title'       => 'Women List Products',
                'description' => 'Women entrepreneurs create a free profile and list their produce with photos, pricing, and farm details in under 5 minutes.',
            ],
            [
                'icon'        => '🧑‍💻',
                'title'       => 'Buyers Browse & Order',
                'description' => 'Conscious buyers discover traceable, locally grown food. Browse by location, crop type, or certification and place orders instantly.',
            ],
            [
                'icon'        => '📦',
                'title'       => 'Track the Journey',
                'description' => 'Every order gets a live traceability dashboard — from farm harvest through quality check to last-mile delivery confirmation.',
            ],
        ];
    }

    /* ─── Impact Stats ──────────────────────────────────────── */
    private function stats(): array
    {
        return [
            [
                'emoji'   => '👩‍🌾',
                'raw'     => 2400,
                'suffix'  => '+',
                'display' => '2400+',
                'label'   => 'Women Supported',
                'sub'     => 'Across 6 East African cities',
            ],
            [
                'emoji'   => '🌾',
                'raw'     => 340,
                'suffix'  => '+',
                'display' => '340+',
                'label'   => 'Urban Farms',
                'sub'     => 'Registered and verified',
            ],
            [
                'emoji'   => '🚚',
                'raw'     => 18500,
                'suffix'  => '+',
                'display' => '18500+',
                'label'   => 'Deliveries Made',
                'sub'     => 'With 98% on-time rate',
            ],
            [
                'emoji'   => '💰',
                'raw'     => 2.4,
                'suffix'  => 'x',
                'display' => '2.4x',
                'label'   => 'Average Income Rise',
                'sub'     => 'Vs pre-platform earnings',
            ],
        ];
    }

    /* ─── Products ──────────────────────────────────────────── */
    private function products(): array
    {
        return [
            [
                'name'          => 'Organic Amaranth Leaves',
                'category'      => 'Leafy Greens',
                'origin'        => 'Kinondoni, DSM',
                'image'         => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600&q=80',
                'seller'        => 'Mama Grace Msomi',
                'seller_avatar' => 'https://randomuser.me/api/portraits/women/44.jpg',
                'price'         => 3500,
                'unit'          => 'bunch',
                'badge'         => 'Organic',
            ],
            [
                'name'          => 'Fresh Tomatoes — Cherry Mix',
                'category'      => 'Vegetables',
                'origin'        => 'Temeke, DSM',
                'image'         => 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=600&q=80',
                'seller'        => 'Fatuma Ally',
                'seller_avatar' => 'https://randomuser.me/api/portraits/women/55.jpg',
                'price'         => 5000,
                'unit'          => 'kg',
                'badge'         => 'Seasonal',
            ],
            [
                'name'          => 'Moringa Powder (Dried)',
                'category'      => 'Superfoods',
                'origin'        => 'Ubungo, DSM',
                'image'         => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80',
                'seller'        => 'Salma Juma',
                'seller_avatar' => 'https://randomuser.me/api/portraits/women/63.jpg',
                'price'         => 12000,
                'unit'          => '200g',
                'badge'         => 'New',
            ],
            [
                'name'          => 'Tilapia — Live & Fresh',
                'category'      => 'Aquaculture',
                'origin'        => 'Ilala, DSM',
                'image'         => 'https://images.unsplash.com/photo-1598511757337-fe2cafc31ba0?w=600&q=80',
                'seller'        => 'Zawadi Mushi',
                'seller_avatar' => 'https://randomuser.me/api/portraits/women/72.jpg',
                'price'         => 9500,
                'unit'          => 'kg',
                'badge'         => 'Fresh',
            ],
        ];
    }

    /* ─── Testimonials ──────────────────────────────────────── */
    private function testimonials(): array
    {
        return [
            [
                'quote'           => 'Before AgriHer I sold vegetables at the roadside for a fraction of their value. Now I reach 200+ customers a week and my daughters are back in school. This platform changed everything.',
                'name'            => 'Mama Grace Msomi',
                'role'            => 'Urban Farmer',
                'location'        => 'Kinondoni, Dar es Salaam',
                'avatar'          => 'https://randomuser.me/api/portraits/women/44.jpg',
                'income_increase' => '180%',
            ],
            [
                'quote'           => 'The traceability feature gives my restaurant customers the confidence they want. They scan a code and see exactly who grew the greens on their plate. It\'s a competitive edge I\'d never have without AgriHer.',
                'name'            => 'Chef Amina Rashid',
                'role'            => 'Restaurant Owner & Buyer',
                'location'        => 'Masaki, Dar es Salaam',
                'avatar'          => 'https://randomuser.me/api/portraits/women/55.jpg',
                'income_increase' => '95%',
            ],
            [
                'quote'           => 'The training hub taught me how to price properly and negotiate. I now run a small cooperative of 12 women. AgriHer didn\'t just give me a marketplace — it gave me business confidence.',
                'name'            => 'Zawadi Mushi',
                'role'            => 'Cooperative Leader',
                'location'        => 'Ilala, Dar es Salaam',
                'avatar'          => 'https://randomuser.me/api/portraits/women/72.jpg',
                'income_increase' => '220%',
            ],
        ];
    }
}
