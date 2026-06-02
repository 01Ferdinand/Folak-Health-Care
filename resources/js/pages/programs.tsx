import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { CheckCircle, Filter } from 'lucide-react';
import { Card } from '../components/Card';
import { Button } from '../components/Button';
import { programs } from '../data/programs';
import { Program } from '../types';

export const Programs: React.FC = () => {
  const [selectedCategory, setSelectedCategory] = useState<string>('all');

  const categories = [
    { value: 'all', label: 'All Programs' },
    { value: 'life-skills', label: 'Life Skills' },
    { value: 'community', label: 'Community' },
    { value: 'therapy', label: 'Therapy' },
    { value: 'social', label: 'Social' },
    { value: 'wellness', label: 'Wellness' }
  ];

  const filteredPrograms = selectedCategory === 'all' 
    ? programs 
    : programs.filter(p => p.category === selectedCategory);

  return (
    <div className="min-h-screen">
      {/* Hero Section */}
      <section className="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-3xl">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">Our Programs & Services</h1>
            <p className="text-xl opacity-90 leading-relaxed">
              Comprehensive programs designed to support independence, well-being, and meaningful social connections for adults with intellectual and developmental disabilities.
            </p>
          </div>
        </div>
      </section>

      {/* Filter Section */}
      <section className="bg-white border-b sticky top-20 z-40 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
          <div className="flex items-center justify-between flex-wrap gap-4">
            <div className="flex items-center space-x-2 text-gray-700">
              <Filter className="w-5 h-5" />
              <span className="font-medium">Filter by Category:</span>
            </div>
            <div className="flex flex-wrap gap-2">
              {categories.map((category) => (
                <button
                  key={category.value}
                  onClick={() => setSelectedCategory(category.value)}
                  className={`px-4 py-2 rounded-lg font-medium transition-colors ${
                    selectedCategory === category.value
                      ? 'bg-emerald-600 text-white'
                      : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                  }`}
                >
                  {category.label}
                </button>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Programs Grid */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <p className="text-gray-600">
              Showing {filteredPrograms.length} {filteredPrograms.length === 1 ? 'program' : 'programs'}
            </p>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {filteredPrograms.map((program) => (
              <ProgramCard key={program.id} program={program} />
            ))}
          </div>

          {filteredPrograms.length === 0 && (
            <div className="text-center py-12">
              <p className="text-gray-600 text-lg">No programs found in this category.</p>
            </div>
          )}
        </div>
      </section>

      {/* How It Works */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How to Get Started</h2>
            <p className="text-lg text-gray-600">Simple steps to begin your journey with us</p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
            {[
              { step: '1', title: 'Submit Enquiry', description: 'Fill out our contact form with your information and program interests' },
              { step: '2', title: 'Initial Consultation', description: 'Meet with our team to discuss needs, goals, and available programs' },
              { step: '3', title: 'Personalized Plan', description: 'Receive a tailored program plan designed specifically for you' },
              { step: '4', title: 'Begin Program', description: 'Start your journey toward independence and community connection' }
            ].map((item, index) => (
              <div key={index} className="text-center">
                <div className="w-16 h-16 bg-gradient-to-br from-emerald-500 to-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                  {item.step}
                </div>
                <h3 className="text-lg font-semibold text-gray-900 mb-2">{item.title}</h3>
                <p className="text-gray-600 text-sm">{item.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
            Ready to Join a Program?
          </h2>
          <p className="text-lg text-gray-600 mb-8">
            Our team is here to help you find the perfect program for your needs and goals.
          </p>
          <Link to="/contact">
            <Button size="lg">
              Contact Us Today
            </Button>
          </Link>
        </div>
      </section>
    </div>
  );
};

const ProgramCard: React.FC<{ program: Program }> = ({ program }) => {
  return (
    <Card hover className="h-full flex flex-col">
      <div className="flex items-start justify-between mb-4">
        <div className="text-5xl">{program.icon}</div>
        <span className="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
          {program.category.replace('-', ' ').toUpperCase()}
        </span>
      </div>
      
      <h3 className="text-2xl font-bold text-gray-900 mb-3">{program.title}</h3>
      <p className="text-gray-600 mb-6">{program.description}</p>
      
      <div className="mb-6">
        <h4 className="font-semibold text-gray-900 mb-3">Key Benefits:</h4>
        <ul className="space-y-2">
          {program.benefits.map((benefit, index) => (
            <li key={index} className="flex items-start text-sm text-gray-700">
              <CheckCircle className="w-4 h-4 text-emerald-600 mr-2 mt-0.5 flex-shrink-0" />
              <span>{benefit}</span>
            </li>
          ))}
        </ul>
      </div>
      
      <div className="mb-6 p-4 bg-blue-50 rounded-lg">
        <h4 className="font-semibold text-gray-900 mb-2 text-sm">Target Audience:</h4>
        <p className="text-gray-700 text-sm">{program.targetAudience}</p>
      </div>
      
      <div className="mt-auto">
        <Link to="/contact" className="block">
          <Button className="w-full">Apply / Enquire</Button>
        </Link>
      </div>
    </Card>
  );
};
