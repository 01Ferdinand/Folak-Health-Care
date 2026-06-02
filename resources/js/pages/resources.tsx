import React from 'react';
import { BookOpen, Calendar, User, ExternalLink, Download, Video, FileText } from 'lucide-react';
import { Card } from '../components/Card';
import { blogPosts } from '../data/blog';

export const Resources: React.FC = () => {
  return (
    <div className="min-h-screen">
      {/* Hero Section */}
      <section className="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-3xl">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">Resources & Learning</h1>
            <p className="text-xl opacity-90 leading-relaxed">
              Explore articles, guides, and resources about disability support, well-being, and social development.
            </p>
          </div>
        </div>
      </section>

      {/* Blog Posts */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="mb-12">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">Latest Articles</h2>
            <p className="text-gray-600">Insights and information to support your journey</p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {blogPosts.map((post) => (
              <Card key={post.id} hover className="flex flex-col">
                <div className="mb-4">
                  <span className="inline-block px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
                    {post.category}
                  </span>
                </div>
                <h3 className="text-xl font-bold text-gray-900 mb-3">{post.title}</h3>
                <p className="text-gray-600 mb-4 flex-grow">{post.excerpt}</p>
                <div className="flex items-center justify-between text-sm text-gray-500 pt-4 border-t">
                  <div className="flex items-center space-x-2">
                    <User className="w-4 h-4" />
                    <span>{post.author}</span>
                  </div>
                  <div className="flex items-center space-x-2">
                    <Calendar className="w-4 h-4" />
                    <span>{new Date(post.publishedDate).toLocaleDateString()}</span>
                  </div>
                </div>
                <button className="mt-4 text-emerald-600 font-medium hover:text-emerald-700 transition-colors flex items-center">
                  Read More <BookOpen className="ml-2 w-4 h-4" />
                </button>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* Resource Categories */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="mb-12 text-center">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">Resource Library</h2>
            <p className="text-gray-600">Helpful materials for participants, families, and caregivers</p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <Card hover className="text-center">
              <div className="bg-emerald-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <FileText className="w-8 h-8 text-emerald-600" />
              </div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">Program Guides</h3>
              <p className="text-gray-600 text-sm mb-4">Detailed information about each program we offer</p>
              <button className="text-emerald-600 font-medium hover:text-emerald-700 transition-colors flex items-center justify-center mx-auto">
                <Download className="w-4 h-4 mr-1" />
                Download
              </button>
            </Card>

            <Card hover className="text-center">
              <div className="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <Video className="w-8 h-8 text-blue-600" />
              </div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">Video Tutorials</h3>
              <p className="text-gray-600 text-sm mb-4">Watch helpful videos about our services</p>
              <button className="text-emerald-600 font-medium hover:text-emerald-700 transition-colors flex items-center justify-center mx-auto">
                <ExternalLink className="w-4 h-4 mr-1" />
                Watch Now
              </button>
            </Card>

            <Card hover className="text-center">
              <div className="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <BookOpen className="w-8 h-8 text-purple-600" />
              </div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">Family Handbook</h3>
              <p className="text-gray-600 text-sm mb-4">Essential guide for families and caregivers</p>
              <button className="text-emerald-600 font-medium hover:text-emerald-700 transition-colors flex items-center justify-center mx-auto">
                <Download className="w-4 h-4 mr-1" />
                Download
              </button>
            </Card>

            <Card hover className="text-center">
              <div className="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <Calendar className="w-8 h-8 text-orange-600" />
              </div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">Event Calendar</h3>
              <p className="text-gray-600 text-sm mb-4">Upcoming events and activities</p>
              <button className="text-emerald-600 font-medium hover:text-emerald-700 transition-colors flex items-center justify-center mx-auto">
                <ExternalLink className="w-4 h-4 mr-1" />
                View Calendar
              </button>
            </Card>
          </div>
        </div>
      </section>

      {/* External Resources */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="mb-12">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">Helpful External Resources</h2>
            <p className="text-gray-600">Trusted organizations and resources for additional support</p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            {[
              {
                name: 'National Association for Developmental Disabilities',
                description: 'Advocacy, research, and resources for individuals with developmental disabilities',
                url: '#'
              },
              {
                name: 'Family Support Network',
                description: 'Peer support and educational resources for families and caregivers',
                url: '#'
              },
              {
                name: 'Disability Rights Advocacy',
                description: 'Legal advocacy and rights information for individuals with disabilities',
                url: '#'
              },
              {
                name: 'Community Living Alliance',
                description: 'Resources for independent living and community integration',
                url: '#'
              }
            ].map((resource, index) => (
              <Card key={index} hover>
                <div className="flex items-start justify-between">
                  <div className="flex-1">
                    <h3 className="text-lg font-semibold text-gray-900 mb-2">{resource.name}</h3>
                    <p className="text-gray-600 text-sm mb-4">{resource.description}</p>
                  </div>
                  <ExternalLink className="w-5 h-5 text-emerald-600 flex-shrink-0 ml-4" />
                </div>
                <a
                  href={resource.url}
                  className="text-emerald-600 font-medium hover:text-emerald-700 transition-colors text-sm"
                >
                  Visit Website →
                </a>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ Section */}
      <section className="py-16 bg-white">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="mb-12 text-center">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
            <p className="text-gray-600">Quick answers to common questions</p>
          </div>

          <div className="space-y-6">
            {[
              {
                question: 'What ages do your programs serve?',
                answer: 'Our programs are designed for adults aged 18 and older with intellectual and developmental disabilities.'
              },
              {
                question: 'How do I enroll in a program?',
                answer: 'Start by submitting an enquiry through our contact form. Our team will schedule an initial consultation to discuss your needs and create a personalized plan.'
              },
              {
                question: 'Are your programs covered by insurance?',
                answer: 'Many of our programs are covered by various insurance plans and funding sources. We work with families to explore all available options and will help navigate the funding process.'
              },
              {
                question: 'What is your staff-to-participant ratio?',
                answer: 'We maintain low ratios to ensure personalized attention and quality care. Ratios vary by program but typically range from 1:3 to 1:6.'
              },
              {
                question: 'Can family members visit during program hours?',
                answer: 'Yes! We encourage family involvement and welcome visits. We also host regular family events and provide updates on progress and achievements.'
              }
            ].map((faq, index) => (
              <Card key={index}>
                <h3 className="text-lg font-semibold text-gray-900 mb-3">{faq.question}</h3>
                <p className="text-gray-600">{faq.answer}</p>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-3xl font-bold text-gray-900 mb-6">
            Have More Questions?
          </h2>
          <p className="text-lg text-gray-600 mb-8">
            Our team is always happy to provide more information and answer your questions.
          </p>
          <a href="/contact" className="inline-block">
            <button className="px-8 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors">
              Contact Us
            </button>
          </a>
        </div>
      </section>
    </div>
  );
};
