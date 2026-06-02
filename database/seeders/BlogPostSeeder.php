<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'The Importance of Social Inclusion for Adults with Disabilities',
                'excerpt' => 'Discover how meaningful social connections can transform lives and promote well-being for individuals with intellectual and developmental disabilities.',
                'content' => '<p>Social inclusion is fundamental to quality of life for all individuals, but it holds particular significance for adults with intellectual and developmental disabilities. Research consistently shows that meaningful social connections contribute to better mental health, increased independence, and overall life satisfaction.</p>

<h2>Understanding Social Inclusion</h2>
<p>Social inclusion goes beyond simply being present in a community—it means being valued, respected, and actively participating in social activities. For individuals with disabilities, this can include:</p>
<ul>
<li>Forming genuine friendships</li>
<li>Participating in community events</li>
<li>Contributing through volunteer work</li>
<li>Engaging in recreational activities</li>
</ul>

<h2>Benefits of Social Inclusion</h2>
<p>The positive impacts of social inclusion are far-reaching and include improved self-esteem, reduced isolation, enhanced communication skills, and a greater sense of belonging and purpose.</p>

<p>At Folak Healthcare, we design our programs with social inclusion at the forefront, creating opportunities for meaningful connections and community participation.</p>',
                'category' => 'Social Development',
                'author' => 'Dr. Emily Rodriguez',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => '5 Ways to Support Independence in Daily Living',
                'excerpt' => 'Learn practical strategies to help adults with disabilities build confidence and skills for independent living.',
                'content' => '<p>Independence looks different for everyone, and that\'s perfectly okay. What matters most is supporting individuals to achieve their personal best in daily living activities.</p>

<h2>1. Start with Assessment</h2>
<p>Understanding current capabilities and setting realistic goals is the foundation of any independence plan. Work with professionals to identify strengths and areas for growth.</p>

<h2>2. Break Tasks Into Steps</h2>
<p>Complex activities become manageable when broken down into smaller, achievable steps. Use visual aids and checklists to support learning.</p>

<h2>3. Provide Consistent Routines</h2>
<p>Routines create structure and predictability, making it easier to master daily living skills. Consistency is key to building independence.</p>

<h2>4. Celebrate Progress</h2>
<p>Every achievement, no matter how small, deserves recognition. Positive reinforcement builds confidence and motivation.</p>

<h2>5. Allow Time and Patience</h2>
<p>Learning new skills takes time. Be patient and allow individuals to work at their own pace without pressure or judgment.</p>

<p>Our Independent Living Skills program at Folak Healthcare incorporates all these principles to help participants achieve greater autonomy.</p>',
                'category' => 'Life Skills',
                'author' => 'Maria Santos',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Mental Wellness Strategies for Caregivers',
                'excerpt' => 'Self-care tips and mental health resources for family members and caregivers supporting individuals with disabilities.',
                'content' => '<p>Caring for others requires caring for yourself first. Caregiver burnout is real, and prioritizing your own mental wellness isn\'t selfish—it\'s essential.</p>

<h2>Recognize the Signs of Burnout</h2>
<p>Common signs include exhaustion, irritability, withdrawal from social activities, changes in sleep patterns, and feeling overwhelmed or hopeless.</p>

<h2>Practice Self-Care Daily</h2>
<p>Even small acts of self-care make a difference:</p>
<ul>
<li>Take short breaks throughout the day</li>
<li>Maintain hobbies and interests</li>
<li>Stay connected with friends and family</li>
<li>Get adequate sleep and nutrition</li>
<li>Exercise regularly, even if just a short walk</li>
</ul>

<h2>Seek Support</h2>
<p>You don\'t have to do this alone. Join caregiver support groups, connect with other families, and don\'t hesitate to ask for help when needed.</p>

<h2>Set Boundaries</h2>
<p>It\'s okay to say no and set limits. Healthy boundaries protect both you and the person you\'re caring for.</p>

<h2>Access Professional Support</h2>
<p>Consider counseling or therapy to process emotions and develop coping strategies. Many organizations offer resources specifically for caregivers.</p>

<p>Remember: Taking care of yourself enables you to provide better care for your loved one.</p>',
                'category' => 'Well-being',
                'author' => 'David Lee',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }
    }
}
