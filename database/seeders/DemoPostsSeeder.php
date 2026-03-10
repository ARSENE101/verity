<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Reaction;
use App\Models\PostComment;

class DemoPostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo users if they don't exist
        $users = [];
        
        $demoUsers = [
            ['name' => 'Alex Chen', 'email' => 'alex@demo.com'],
            ['name' => 'Sarah Mitchell', 'email' => 'sarah@demo.com'],
            ['name' => 'Marcus Johnson', 'email' => 'marcus@demo.com'],
            ['name' => 'Emma Rodriguez', 'email' => 'emma@demo.com'],
            ['name' => 'David Kim', 'email' => 'david@demo.com'],
        ];

        foreach ($demoUsers as $userData) {
            $users[] = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => bcrypt('password'),
                    'reputation_score' => rand(50, 500),
                    'cases_created' => rand(5, 30),
                    'cases_won' => rand(2, 15),
                ]
            );
        }

        // Realistic debate posts
        $posts = [
            // Opinions
            [
                'type' => 'opinion',
                'content' => 'Remote work is more productive than office work for most knowledge workers. The flexibility outweighs the collaboration benefits.',
                'user' => $users[0],
            ],
            [
                'type' => 'opinion',
                'content' => 'Electric vehicles will not replace combustion engines until battery technology improves by at least 3x.',
                'user' => $users[1],
            ],
            [
                'type' => 'opinion',
                'content' => 'Social media algorithms are designed to maximize engagement, not user wellbeing. This is fundamentally broken.',
                'user' => $users[2],
            ],
            
            // Predictions
            [
                'type' => 'prediction',
                'content' => 'AI will replace 40% of white-collar jobs within the next 5 years, starting with customer service and data entry.',
                'user' => $users[3],
            ],
            [
                'type' => 'prediction',
                'content' => 'Bitcoin will hit $150,000 by end of 2026. The institutional adoption is only just beginning.',
                'user' => $users[4],
            ],
            [
                'type' => 'prediction',
                'content' => 'Universal Basic Income will be implemented in at least 3 major countries by 2030 due to automation pressure.',
                'user' => $users[0],
            ],
            
            // Facts (verifiable claims)
            [
                'type' => 'fact',
                'content' => 'The average person spends 2.5 hours per day on social media, which equals 38 days per year.',
                'user' => $users[1],
            ],
            [
                'type' => 'fact',
                'content' => 'Renewable energy now accounts for 30% of global electricity generation, up from 20% five years ago.',
                'user' => $users[2],
            ],
            [
                'type' => 'fact',
                'content' => 'Studies show that 4-day work weeks increase productivity by 20% while reducing employee burnout by 40%.',
                'user' => $users[3],
            ],
            
            // More opinions for variety
            [
                'type' => 'opinion',
                'content' => 'The education system is outdated. We should focus on teaching critical thinking and practical skills instead of memorization.',
                'user' => $users[4],
            ],
            [
                'type' => 'opinion',
                'content' => 'Privacy is dead in the digital age. We need to accept surveillance as the new normal or live off-grid.',
                'user' => $users[0],
            ],
            [
                'type' => 'opinion',
                'content' => 'Climate change action is too slow. We need radical policy changes now, not incremental improvements.',
                'user' => $users[1],
            ],
            [
                'type' => 'prediction',
                'content' => 'Lab-grown meat will be cheaper than traditional meat within 3 years and will dominate the market by 2035.',
                'user' => $users[2],
            ],
            [
                'type' => 'fact',
                'content' => 'Remote workers save an average of $4,000 per year on commuting, food, and clothing costs.',
                'user' => $users[3],
            ],
            [
                'type' => 'opinion',
                'content' => 'Subscription services are getting out of hand. The average household pays $273/month for streaming, software, and services.',
                'user' => $users[4],
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::create([
                'user_id' => $postData['user']->id,
                'content' => $postData['content'],
                'type' => $postData['type'],
                'status' => 'normal',
                'created_at' => now()->subHours(rand(1, 72)),
            ]);

            // Add random reactions
            $numReactions = rand(5, 50);
            for ($i = 0; $i < $numReactions; $i++) {
                $randomUser = $users[array_rand($users)];
                $reactionType = ['agree', 'disagree', 'hype'][rand(0, 2)];
                
                // Avoid duplicate reactions
                if (!Reaction::where('post_id', $post->id)->where('user_id', $randomUser->id)->exists()) {
                    Reaction::create([
                        'post_id' => $post->id,
                        'user_id' => $randomUser->id,
                        'type' => $reactionType,
                    ]);
                }
            }

            // Add some comments
            $numComments = rand(2, 10);
            for ($i = 0; $i < $numComments; $i++) {
                $randomUser = $users[array_rand($users)];
                $stances = ['supports', 'refutes', 'neutral'];
                $stance = $stances[rand(0, 2)];
                
                $commentTexts = [
                    'supports' => [
                        'I completely agree with this take.',
                        'This is backed by research. Well said.',
                        'Finally someone said it!',
                        'Great point. More people need to see this.',
                    ],
                    'refutes' => [
                        'I disagree. The data doesn\'t support this.',
                        'This is misleading. Here\'s why...',
                        'Correlation does not equal causation.',
                        'This ignores key factors.',
                    ],
                    'neutral' => [
                        'Interesting perspective. Need to see more evidence.',
                        'Can you provide sources?',
                        'What about the counterarguments?',
                        'This is more nuanced than it seems.',
                    ],
                ];
                
                PostComment::create([
                    'post_id' => $post->id,
                    'user_id' => $randomUser->id,
                    'content' => $commentTexts[$stance][array_rand($commentTexts[$stance])],
                    'stance' => $stance,
                    'created_at' => now()->subHours(rand(1, 48)),
                ]);
            }
        }

        $this->command->info('✅ Created ' . count($posts) . ' demo posts with reactions and comments!');
    }
}
