import React from 'react';
import { Heart, Users, Target, Award, Sparkles, Shield } from 'lucide-react';
import { Card } from '../components/Card';
import { staffMembers } from '../data/staff';

export const About: React.FC = () => {
  return (
    <div className="min-h-screen">
      {/* Hero Section */}
      <section className="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-3xl">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">About Folak Healthcare</h1>
            <p className="text-xl opacity-90 leading-relaxed">
              We are committed to creating a world where every individual, regardless of ability, has the opportunity to thrive, connect, and lead a fulfilling life.
            </p>
          </div>
        </div>
      </section>

      {/* Full Mission Statement */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
              <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Our Mission</h2>
              <div className="prose prose-lg">
                <p className="text-gray-700 mb-4">
                  Folak Healthcare is dedicated to empowering adults with intellectual and developmental disabilities through comprehensive, person-centered programs that promote independence, well-being, and social inclusion.
                </p>
                <p className="text-gray-700 mb-4">
                  We believe that every individual deserves access to quality support services that honor their unique strengths, aspirations, and potential. Our holistic approach combines therapeutic interventions, life skills development, community engagement, and creative expression to foster personal growth and meaningful connections.
                </p>
                <p className="text-gray-700">
                  Through compassionate care, evidence-based practices, and a deep commitment to dignity and respect, we create opportunities for individuals to achieve their goals, build lasting relationships, and participate fully in their communities.
                </p>
              </div>
            </div>
            <div className="bg-gradient-to-br from-emerald-100 to-blue-100 rounded-2xl p-8">
              <div className="space-y-6">
                {[
                  { icon: Target, title: 'Our Vision', text: 'A world where all individuals with disabilities live with dignity, purpose, and full inclusion.' },
                  { icon: Heart, title: 'Our Promise', text: 'To provide unwavering support, celebrate every achievement, and honor individual choice.' },
                  { icon: Sparkles, title: 'Our Approach', text: 'Person-centered, strengths-based, and rooted in respect, empowerment, and inclusion.' }
                ].map((item, index) => (
                  <div key={index} className="flex items-start space-x-4">
                    <div className="bg-white p-3 rounded-lg shadow-md">
                      <item.icon className="w-6 h-6 text-emerald-600" />
                    </div>
                    <div>
                      <h3 className="font-semibold text-gray-900 mb-1">{item.title}</h3>
                      <p className="text-gray-700 text-sm">{item.text}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Program Philosophy */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Philosophy</h2>
            <p className="text-lg text-gray-600 max-w-3xl mx-auto">
              Our approach is grounded in core principles that shape every program, interaction, and decision
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {[
              {
                icon: Users,
                title: 'Person-Centered Care',
                description: 'We recognize that each individual is unique. Our programs are tailored to personal goals, preferences, and needs, ensuring everyone receives the support that works best for them.'
              },
              {
                icon: Shield,
                title: 'Safety & Support',
                description: 'We provide a safe, nurturing environment where individuals feel valued, protected, and empowered to take healthy risks and explore new opportunities.'
              },
              {
                icon: Target,
                title: 'Goal-Oriented Growth',
                description: 'We work collaboratively to set meaningful goals and celebrate progress, no matter how small. Every achievement is a step toward greater independence.'
              },
              {
                icon: Heart,
                title: 'Compassionate Engagement',
                description: 'Our team approaches every interaction with empathy, patience, and respect, building trust and authentic relationships.'
              },
              {
                icon: Award,
                title: 'Evidence-Based Practices',
                description: 'We utilize proven methodologies and stay current with research to deliver effective, high-quality programs and interventions.'
              },
              {
                icon: Sparkles,
                title: 'Holistic Well-being',
                description: 'We address physical, emotional, social, and cognitive needs, recognizing that true wellness encompasses all aspects of life.'
              }
            ].map((item, index) => (
              <Card key={index} hover>
                <item.icon className="w-10 h-10 text-emerald-600 mb-4" />
                <h3 className="text-xl font-semibold text-gray-900 mb-3">{item.title}</h3>
                <p className="text-gray-600">{item.description}</p>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* Organization Background */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-8 text-center">Our Story</h2>
            <div className="prose prose-lg max-w-none">
              <p className="text-gray-700 mb-6">
                Founded in 2015, Folak Healthcare began with a simple yet powerful vision: to create inclusive programs where adults with intellectual and developmental disabilities could find community, purpose, and pathways to independence.
              </p>
              <p className="text-gray-700 mb-6">
                What started as a small day program serving 12 participants has grown into a comprehensive network of services supporting over 500 individuals and their families. Our expansion reflects not just organizational growth, but the trust our community has placed in our mission and approach.
              </p>
              <p className="text-gray-700 mb-6">
                Today, Folak Healthcare offers a diverse range of programs—from life skills training and therapeutic support to creative arts and community engagement—all designed to meet individuals where they are and support them on their unique journey.
              </p>
              <p className="text-gray-700">
                Our team of dedicated professionals, including therapists, counselors, life skills specialists, and support staff, brings decades of combined experience and an unwavering commitment to making a difference in the lives of those we serve.
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* Staff Overview */}
      <section className="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
            <p className="text-lg text-gray-600">
              Dedicated professionals committed to empowering lives
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {staffMembers.map((staff) => (
              <Card key={staff.id} hover className="text-center">
                <div className="w-24 h-24 bg-gradient-to-br from-emerald-400 to-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-3xl font-bold">
                  {staff.name.split(' ').map(n => n[0]).join('')}
                </div>
                <h3 className="text-lg font-semibold text-gray-900 mb-1">{staff.name}</h3>
                <p className="text-emerald-600 font-medium text-sm mb-3">{staff.role}</p>
                <p className="text-gray-600 text-sm">{staff.bio}</p>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* Call to Action */}
      <section className="py-16 bg-white">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
            Join Our Community
          </h2>
          <p className="text-lg text-gray-600 mb-8">
            Whether you're seeking support for yourself or a loved one, or interested in partnering with us, we'd love to hear from you.
          </p>
          <div className="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/contact" className="inline-block">
              <button className="px-8 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors">
                Get in Touch
              </button>
            </a>
            <a href="/programs" className="inline-block">
              <button className="px-8 py-3 border-2 border-emerald-600 text-emerald-700 rounded-lg font-medium hover:bg-emerald-50 transition-colors">
                Explore Programs
              </button>
            </a>
          </div>
        </div>
      </section>
    </div>
  );
};
