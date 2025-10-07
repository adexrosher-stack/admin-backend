<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Carbon\Carbon;

class BlogPostSeeder extends Seeder
{
    public function run()
    {
        $posts = [
            
            [
                'title' => 'A critical treatment of Christology in the works of Calvin',
                'date' => Carbon::createFromFormat('F d, Y', 'April 28, 2024')->toDateString(),
                'author' => 'Dr. Esckindr Tadesse',
                'category' => 'Article',
                'description' => 'Reflection on Calvin’s Christological summary in Institutes of Christian Religion.',
                'image' => '/images/programs/Calvin2.jpg',
                'image_source' => 'istock',
                'content' => "<div class='article-content'> ... full HTML content here ... </div>",
            ],

            [
                'title' => 'AIIS Receives New Research Grant',
                'date' => Carbon::createFromFormat('F d, Y', 'May 10, 2024')->toDateString(),
                'author' => 'AIIS Admin',
                'category' => 'News',
                'description' => 'AIIS secures a new grant to support theology and philosophy research.',
                'image' => '/images/programs/research_grant.jpg',
                'image_source' => 'pexels',
                'content' => "<div class='news-content'>AIIS announces new academic partnerships...</div>",
            ],

            // 🎉 Event
            [
                'title' => 'Annual Theology Conference 2024',
                'date' => Carbon::createFromFormat('F d, Y', 'June 22, 2024')->toDateString(),
                'author' => 'Event Committee',
                'category' => 'Events',
                'description' => 'Join theologians and scholars for our 2024 annual conference.',
                'image' => '/images/programs/conference.jpg',
                'image_source' => 'unsplash',
                'content' => "<div class='event-content'>Conference schedule and speakers...</div>",
            ],

           
            [
                'title' => 'Faith and Scholarship: A Modern Dialogue',
                'date' => Carbon::createFromFormat('F d, Y', 'July 12, 2024')->toDateString(),
                'author' => 'Dr. Miriam Desta',
                'category' => 'Blogs',
                'description' => 'A reflective blog on integrating academic excellence and faith.',
                'image' => 'https://ik.imagekit.io/Ashara/public/images/Clients/The%20Director.jpeg?updatedAt=1755244199684',
                'image_source' => 'pexels',
                'content' => "<div class='blog-content'>Exploring the harmony between faith and reason...</div>",
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
