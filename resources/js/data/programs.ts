import { Program } from '../types';

export const programs: Program[] = [
  {
    id: 'life-skills-1',
    title: 'Independent Living Skills',
    description: 'Develop essential life skills to enhance independence and confidence in daily activities. Our comprehensive program covers cooking, budgeting, personal care, and household management.',
    benefits: [
      'Learn practical cooking and meal planning',
      'Develop money management and budgeting skills',
      'Master personal care and hygiene routines',
      'Build confidence in daily living activities',
      'Enhance problem-solving abilities'
    ],
    targetAudience: 'Adults with intellectual and developmental disabilities seeking greater independence',
    category: 'life-skills',
    icon: '🏠'
  },
  {
    id: 'community-1',
    title: 'Community Engagement Program',
    description: 'Foster meaningful connections and active participation in the community through organized activities, volunteer opportunities, and social events.',
    benefits: [
      'Participate in community events and activities',
      'Build social connections and friendships',
      'Develop teamwork and collaboration skills',
      'Gain volunteer experience',
      'Increase sense of belonging and purpose'
    ],
    targetAudience: 'Individuals looking to expand their social network and community involvement',
    category: 'community',
    icon: '🤝'
  },
  {
    id: 'therapy-1',
    title: 'Therapeutic Support Services',
    description: 'Access personalized therapeutic interventions including occupational therapy, speech therapy, and behavioral support to address individual needs and goals.',
    benefits: [
      'Personalized therapy plans',
      'Professional therapeutic support',
      'Progress monitoring and goal setting',
      'Family involvement and education',
      'Holistic approach to well-being'
    ],
    targetAudience: 'Individuals requiring specialized therapeutic interventions',
    category: 'therapy',
    icon: '💚'
  },
  {
    id: 'social-1',
    title: 'Social Skills Development',
    description: 'Enhance communication, interpersonal skills, and emotional intelligence through interactive workshops, role-playing, and group activities.',
    benefits: [
      'Improve verbal and non-verbal communication',
      'Develop active listening skills',
      'Learn conflict resolution strategies',
      'Build empathy and emotional awareness',
      'Practice social etiquette in various settings'
    ],
    targetAudience: 'Adults seeking to strengthen social connections and communication abilities',
    category: 'social',
    icon: '💬'
  },
  {
    id: 'wellness-1',
    title: 'Health & Wellness Program',
    description: 'Promote physical and mental well-being through fitness activities, nutrition education, mindfulness practices, and stress management techniques.',
    benefits: [
      'Engage in adapted physical activities',
      'Learn healthy eating habits',
      'Practice mindfulness and relaxation techniques',
      'Develop stress management skills',
      'Improve overall health and quality of life'
    ],
    targetAudience: 'Individuals focused on improving physical and mental health',
    category: 'wellness',
    icon: '🌟'
  },
  {
    id: 'social-2',
    title: 'Creative Arts & Expression',
    description: 'Explore creativity and self-expression through art, music, drama, and dance. Our program provides a safe, supportive environment for artistic exploration.',
    benefits: [
      'Express emotions through creative mediums',
      'Develop fine motor skills',
      'Build self-esteem and confidence',
      'Participate in group performances and exhibitions',
      'Discover new talents and interests'
    ],
    targetAudience: 'Individuals interested in creative self-expression and artistic activities',
    category: 'social',
    icon: '🎨'
  }
];
