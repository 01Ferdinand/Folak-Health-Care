// Core data types for the Folak Healthcare application

export interface Program {
  id: string;
  title: string;
  description: string;
  benefits: string[];
  targetAudience: string;
  category: 'life-skills' | 'community' | 'therapy' | 'social' | 'wellness';
  icon?: string;
}

export interface Enquiry {
  id: string;
  name: string;
  email: string;
  phone: string;
  message: string;
  programOfInterest: string;
  createdAt: string;
  status: 'new' | 'contacted' | 'resolved';
}

export interface Testimonial {
  id: string;
  name: string;
  role: string;
  content: string;
  avatar?: string;
}

export interface StaffMember {
  id: string;
  name: string;
  role: string;
  bio: string;
  image?: string;
}

export interface BlogPost {
  id: string;
  title: string;
  excerpt: string;
  content: string;
  category: string;
  publishedDate: string;
  author: string;
}
