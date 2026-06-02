<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Independent Living Skills',
                'description' => 'Develop essential life skills to enhance independence and confidence in daily activities. Our comprehensive program covers cooking, budgeting, personal care, and household management.',
                'benefits' => [
                    'Learn practical cooking and meal planning',
                    'Develop money management and budgeting skills',
                    'Master personal care and hygiene routines',
                    'Build confidence in daily living activities',
                    'Enhance problem-solving abilities'
                ],
                'target_audience' => 'Adults with intellectual and developmental disabilities seeking greater independence',
                'category' => 'life-skills',
                'icon' => '🏠',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'Community Engagement Program',
                'description' => 'Foster meaningful connections and active participation in the community through organized activities, volunteer opportunities, and social events.',
                'benefits' => [
                    'Participate in community events and activities',
                    'Build social connections and friendships',
                    'Develop teamwork and collaboration skills',
                    'Gain volunteer experience',
                    'Increase sense of belonging and purpose'
                ],
                'target_audience' => 'Individuals looking to expand their social network and community involvement',
                'category' => 'community',
                'icon' => '🤝',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'title' => 'Therapeutic Support Services',
                'description' => 'Access personalized therapeutic interventions including occupational therapy, speech therapy, and behavioral support to address individual needs and goals.',
                'benefits' => [
                    'Personalized therapy plans',
                    'Professional therapeutic support',
                    'Progress monitoring and goal setting',
                    'Family involvement and education',
                    'Holistic approach to well-being'
                ],
                'target_audience' => 'Individuals requiring specialized therapeutic interventions',
                'category' => 'therapy',
                'icon' => '💚',
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'title' => 'Social Skills Development',
                'description' => 'Enhance communication, interpersonal skills, and emotional intelligence through interactive workshops, role-playing, and group activities.',
                'benefits' => [
                    'Improve verbal and non-verbal communication',
                    'Develop active listening skills',
                    'Learn conflict resolution strategies',
                    'Build empathy and emotional awareness',
                    'Practice social etiquette in various settings'
                ],
                'target_audience' => 'Adults seeking to strengthen social connections and communication abilities',
                'category' => 'social',
                'icon' => '💬',
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'title' => 'Health & Wellness Program',
                'description' => 'Promote physical and mental well-being through fitness activities, nutrition education, mindfulness practices, and stress management techniques.',
                'benefits' => [
                    'Engage in adapted physical activities',
                    'Learn healthy eating habits',
                    'Practice mindfulness and relaxation techniques',
                    'Develop stress management skills',
                    'Improve overall health and quality of life'
                ],
                'target_audience' => 'Individuals focused on improving physical and mental health',
                'category' => 'wellness',
                'icon' => '🌟',
                'is_active' => true,
                'display_order' => 5,
            ],
            [
                'title' => 'Creative Arts & Expression',
                'description' => 'Explore creativity and self-expression through art, music, drama, and dance. Our program provides a safe, supportive environment for artistic exploration.',
                'benefits' => [
                    'Express emotions through creative mediums',
                    'Develop fine motor skills',
                    'Build self-esteem and confidence',
                    'Participate in group performances and exhibitions',
                    'Discover new talents and interests'
                ],
                'target_audience' => 'Individuals interested in creative self-expression and artistic activities',
                'category' => 'social',
                'icon' => '🎨',
                'is_active' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }
    }
}
