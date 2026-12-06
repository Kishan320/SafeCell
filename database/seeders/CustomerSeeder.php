<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = $this->seedUsersAndAddresses();
        $this->seedWishlists($users);
        $this->seedCarts($users);
    }

    /**
     * Seed admin and customer accounts along with shipping addresses.
     *
     * @return array<string, User>
     */
    private function seedUsersAndAddresses(): array
    {
        $passwordHash = Hash::make('password');
        $usersByEmail = [];

        $admin = User::updateOrCreate(
            ['email' => 'admin@safecell.com'],
            [
                'name' => 'SafeCell Admin',
                'phone' => '+91 98765 43210',
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now()->subMonths(3),
                'password' => $passwordHash,
            ]
        );
        $usersByEmail[$admin->email] = $admin;

        $customersData = [
            [
                'email' => 'customer@safecell.com',
                'name' => 'Aarav Sharma',
                'phone' => '+91 91234 56789',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => 'Flat 402, Lotus Grandeur, Bandra West',
                        'address_line_2' => 'Near Hill Road',
                        'city' => 'Mumbai',
                        'state' => 'Maharashtra',
                        'postal_code' => '400050',
                        'is_default' => true,
                    ],
                    [
                        'address_type' => 'work',
                        'address_line_1' => 'Level 7, Enam Sambhav, C-20 G Block, BKC',
                        'address_line_2' => 'Bandra East',
                        'city' => 'Mumbai',
                        'state' => 'Maharashtra',
                        'postal_code' => '400051',
                        'is_default' => false,
                    ],
                ],
            ],
            [
                'email' => 'ananya.verma@example.com',
                'name' => 'Ananya Verma',
                'phone' => '+91 98201 44512',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => '18, 12th Main Road, Indiranagar',
                        'address_line_2' => 'HAL 2nd Stage',
                        'city' => 'Bengaluru',
                        'state' => 'Karnataka',
                        'postal_code' => '560038',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'rohan.kapoor@example.com',
                'name' => 'Rohan Kapoor',
                'phone' => '+91 98112 77823',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => 'B-44, Greater Kailash Part I',
                        'address_line_2' => 'Near M Block Market',
                        'city' => 'New Delhi',
                        'state' => 'Delhi',
                        'postal_code' => '110048',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'meera.iyer@example.com',
                'name' => 'Meera Iyer',
                'phone' => '+91 98450 33190',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => '24, Boat Club Road, RA Puram',
                        'address_line_2' => null,
                        'city' => 'Chennai',
                        'state' => 'Tamil Nadu',
                        'postal_code' => '600028',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'vikram.nair@example.com',
                'name' => 'Vikram Nair',
                'phone' => '+91 98952 61204',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => 'Villa 12, Waterfront Enclave, Panampilly Nagar',
                        'address_line_2' => 'Ernakulam',
                        'city' => 'Kochi',
                        'state' => 'Kerala',
                        'postal_code' => '682036',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'priya.deshmukh@example.com',
                'name' => 'Priya Deshmukh',
                'phone' => '+91 97654 22819',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => 'Flat 901, Marvel Albero, Koregaon Park',
                        'address_line_2' => 'Lane 7',
                        'city' => 'Pune',
                        'state' => 'Maharashtra',
                        'postal_code' => '411001',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'kabir.malhotra@example.com',
                'name' => 'Kabir Malhotra',
                'phone' => '+91 99104 88371',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => 'Tower C-1402, DLF The Crest, Sector 54',
                        'address_line_2' => 'Golf Course Road',
                        'city' => 'Gurugram',
                        'state' => 'Haryana',
                        'postal_code' => '122002',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'diya.patel@example.com',
                'name' => 'Diya Patel',
                'phone' => '+91 98250 19402',
                'status' => 'active',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => '7, Gulmohar Greens, Satellite Road',
                        'address_line_2' => 'Prahlad Nagar',
                        'city' => 'Ahmedabad',
                        'state' => 'Gujarat',
                        'postal_code' => '380015',
                        'is_default' => true,
                    ],
                ],
            ],
            [
                'email' => 'siddharth.rao@example.com',
                'name' => 'Siddharth Rao',
                'phone' => '+91 98860 55411',
                'status' => 'inactive',
                'addresses' => [
                    [
                        'address_type' => 'home',
                        'address_line_1' => 'Plot 52, Jubilee Hills Road No. 36',
                        'address_line_2' => null,
                        'city' => 'Hyderabad',
                        'state' => 'Telangana',
                        'postal_code' => '500033',
                        'is_default' => true,
                    ],
                ],
            ],
        ];

        foreach ($customersData as $index => $cData) {
            $addresses = $cData['addresses'];
            unset($cData['addresses']);

            $user = User::updateOrCreate(
                ['email' => $cData['email']],
                [
                    'name' => $cData['name'],
                    'phone' => $cData['phone'],
                    'role' => 'customer',
                    'status' => $cData['status'],
                    'email_verified_at' => now()->subDays(40 - ($index * 3)),
                    'password' => $passwordHash,
                ]
            );

            foreach ($addresses as $addr) {
                UserAddress::updateOrCreate(
                    ['user_id' => $user->id, 'address_type' => $addr['address_type']],
                    [
                        'name' => $user->name,
                        'phone' => $user->phone,
                        'email' => $user->email,
                        'address_line_1' => $addr['address_line_1'],
                        'address_line_2' => $addr['address_line_2'],
                        'city' => $addr['city'],
                        'state' => $addr['state'],
                        'postal_code' => $addr['postal_code'],
                        'country' => 'India',
                        'is_default' => $addr['is_default'],
                    ]
                );
            }

            $usersByEmail[$user->email] = $user;
        }

        return $usersByEmail;
    }

    /**
     * Seed wishlist entries for demo customers.
     *
     * @param  array<string, User>  $users
     */
    private function seedWishlists(array $users): void
    {
        $productsBySlug = Product::pluck('id', 'slug')->all();

        $wishlistAssignments = [
            'customer@safecell.com' => [
                'safecell-cellular-barrier-recovery-serum',
                'safecell-15-vitamin-c-ferulic-radiance-elixir',
                'safecell-invisible-fluid-sunscreen-spf-50-pa',
                'safecell-everyday-radiant-glass-skin-discovery-kit',
            ],
            'ananya.verma@example.com' => [
                'safecell-03-retinol-bakuchiol-youth-serum',
                'safecell-multi-hyaluronic-dewy-moisture-cream',
                'safecell-ceramide-lip-butter-rescue-balm',
            ],
            'meera.iyer@example.com' => [
                'safecell-under-eye-peptide-brightening-gel',
                'safecell-organic-squalane-rosehip-glow-facial-oil',
            ],
            'priya.deshmukh@example.com' => [
                'safecell-peptide-firming-body-milk',
                'safecell-peptide-sheer-rose-lip-cheek-tint-balm',
            ],
        ];

        foreach ($wishlistAssignments as $email => $slugs) {
            $user = $users[$email] ?? null;
            if (! $user) {
                continue;
            }

            foreach ($slugs as $slug) {
                $productId = $productsBySlug[$slug] ?? null;
                if (! $productId) {
                    continue;
                }

                Wishlist::firstOrCreate([
                    'user_id' => $user->id,
                    'product_id' => $productId,
                ]);
            }
        }
    }

    /**
     * Seed active shopping carts for authenticated customers and a guest session.
     *
     * @param  array<string, User>  $users
     */
    private function seedCarts(array $users): void
    {
        $products = Product::all()->keyBy('slug');

        $customerCarts = [
            'customer@safecell.com' => [
                ['slug' => 'safecell-cellular-barrier-recovery-serum', 'quantity' => 1],
                ['slug' => 'safecell-ceramide-lip-butter-rescue-balm', 'quantity' => 2],
            ],
            'ananya.verma@example.com' => [
                ['slug' => 'safecell-15-vitamin-c-ferulic-radiance-elixir', 'quantity' => 1],
                ['slug' => 'safecell-invisible-fluid-sunscreen-spf-50-pa', 'quantity' => 1],
            ],
            'diya.patel@example.com' => [
                ['slug' => 'safecell-amino-acid-gentle-foaming-face-wash', 'quantity' => 1],
            ],
        ];

        foreach ($customerCarts as $email => $items) {
            $user = $users[$email] ?? null;
            if (! $user) {
                continue;
            }

            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
            $this->syncCartItems($cart, $items, $products);
        }

        $guestCart = Cart::firstOrCreate(['session_id' => 'guest-demo-session-001']);
        $this->syncCartItems($guestCart, [
            ['slug' => 'safecell-10-niacinamide-zinc-clarifying-serum', 'quantity' => 1],
            ['slug' => 'safecell-cica-calm-oil-free-water-gel', 'quantity' => 1],
        ], $products);
    }

    /**
     * Populate items into the given cart idempotently.
     *
     * @param  array<int, array{slug: string, quantity: int}>  $items
     * @param  Collection<string, Product>  $products
     */
    private function syncCartItems(Cart $cart, array $items, Collection $products): void
    {
        foreach ($items as $item) {
            $product = $products->get($item['slug']);
            if (! $product) {
                continue;
            }

            CartItem::updateOrCreate(
                [
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'variant_id' => null,
                ],
                [
                    'quantity' => $item['quantity'],
                    'price' => $product->final_price,
                ]
            );
        }
    }
}
