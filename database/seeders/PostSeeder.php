<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Why we roast a little lighter when the weather turns',
                'category' => 'Roasting', 'roast' => 'light', 'days' => 2,
                'excerpt' => 'Cooler, damper days change how beans behave on the drum. Here is what we adjust and why the cup tastes brighter for it.',
                'body' => "Roasting is a conversation between the bean and the room. When the air is cooler and wetter, the drum loses heat differently, and a profile that worked in summer can come out flat.\n\nSo we shorten the development time a little and stop earlier. The result is a cup with more fruit and a cleaner finish, which is what most of our regulars end up reaching for on grey mornings.\n\nIf you want to try the difference, ask for the same coffee brewed two ways at the bar. We are happy to pour a small taste of each.",
            ],
            [
                'title' => 'A better pour-over in four small changes',
                'category' => 'Brewing', 'roast' => 'medium', 'days' => 9,
                'excerpt' => 'You do not need new gear. Grind a touch finer, rinse the filter, pour in stages, and keep the water just off the boil.',
                'body' => "Most bitter pour-overs come down to water that is too hot or a grind that is too fine for the pour. Start by letting the kettle rest for thirty seconds after it boils.\n\nRinse your paper filter with hot water before you add coffee. It removes the papery taste and warms the brewer, so the first pour behaves like the rest.\n\nPour in three stages instead of one long stream. A short bloom, a main pour, and a gentle top-up give you an even extraction and a sweeter finish.",
            ],
            [
                'title' => 'Meet the farm behind our house blend',
                'category' => 'Sourcing', 'roast' => 'green', 'days' => 16,
                'excerpt' => 'A short story about the growers we buy from every year, and what a fair price changes for them and for your cup.',
                'body' => "Our house blend starts with a small group of growers we have bought from for several seasons. Buying from the same people year after year lets us talk about the harvest before it happens.\n\nWe pay above the commodity price and agree on it before the crop is picked. That gives the farm room to invest in drying beds and better processing, which you can taste in the finished coffee.\n\nEvery bag has the farm and harvest printed on the label, so you can follow the coffee back to where it grew.",
            ],
            [
                'title' => 'Espresso at home without the gear spiral',
                'category' => 'Brewing', 'roast' => 'dark', 'days' => 23,
                'excerpt' => 'Three habits matter more than the machine: fresh beans, a consistent dose, and tasting every shot before you change anything.',
                'body' => "It is easy to spend a lot on equipment and still pull sour shots. Before you upgrade anything, weigh your dose and your output on a cheap scale and write the numbers down.\n\nChange one thing at a time. If the shot runs fast and tastes sharp, grind finer. If it crawls and tastes bitter, grind coarser. Taste, adjust, repeat.\n\nFresh beans make the biggest difference of all. Aim to use a bag within a few weeks of its roast date, and keep it sealed and away from the light.",
            ],
            [
                'title' => 'What first crack sounds like',
                'category' => 'Roasting', 'roast' => 'medium', 'days' => 31,
                'excerpt' => 'Mid-roast, the beans start to pop like kernels. That sound tells us where the flavour is heading.',
                'body' => "Partway through a roast, moisture and gas build up inside the bean until it cracks audibly. It sounds a lot like popcorn, and it is one of the clearest signals we get on the drum.\n\nFirst crack marks the point where the coffee becomes drinkable. What we do in the minutes after it decides whether the cup leans bright and fruity or deep and chocolatey.\n\nCome by on a roasting day and stand near the drum. It is much easier to understand once you have heard it yourself.",
            ],
            [
                'title' => 'Milk, ranked by how well it steams',
                'category' => 'Cafe', 'roast' => 'light', 'days' => 40,
                'excerpt' => 'We test every milk on our menu. Here is how dairy and plant-based options behave under the steam wand.',
                'body' => "Whole milk is the benchmark because its fat and protein hold a glossy microfoam. If you like latte art, it is the easiest place to start.\n\nOat milks made for baristas come closest among the plant-based options. They stretch well and stay sweet, but they are less forgiving if you overheat them.\n\nWhatever you choose, stop steaming around the point where the pitcher is too warm to hold for long. Past that, milk loses sweetness fast.",
            ],
        ];

        foreach ($posts as $p) {
            Post::updateOrCreate(
                ['slug' => str($p['title'])->slug()->toString()],
                [
                    'title' => $p['title'],
                    'excerpt' => $p['excerpt'],
                    'body' => $p['body'],
                    'roast' => $p['roast'],
                    'category' => $p['category'],
                    'published_at' => now()->subDays($p['days']),
                ]
            );
        }
    }
}
