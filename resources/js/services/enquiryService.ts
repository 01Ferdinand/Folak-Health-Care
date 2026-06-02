import { Enquiry } from '../types';

// Mock database storage using localStorage
const STORAGE_KEY = 'folak_enquiries';

export const enquiryService = {
  // Submit a new enquiry
  submitEnquiry: async (enquiryData: Omit<Enquiry, 'id' | 'createdAt' | 'status'>): Promise<Enquiry> => {
    // Simulate API delay
    await new Promise(resolve => setTimeout(resolve, 500));

    const newEnquiry: Enquiry = {
      ...enquiryData,
      id: `enq_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`,
      createdAt: new Date().toISOString(),
      status: 'new'
    };

    // Get existing enquiries
    const enquiries = enquiryService.getEnquiries();
    enquiries.push(newEnquiry);

    // Save to localStorage
    localStorage.setItem(STORAGE_KEY, JSON.stringify(enquiries));

    // In a real app, this would send an email notification
    console.log('New enquiry submitted:', newEnquiry);

    return newEnquiry;
  },

  // Get all enquiries (admin function)
  getEnquiries: (): Enquiry[] => {
    const stored = localStorage.getItem(STORAGE_KEY);
    return stored ? JSON.parse(stored) : [];
  },

  // Update enquiry status (admin function)
  updateEnquiryStatus: async (id: string, status: Enquiry['status']): Promise<void> => {
    await new Promise(resolve => setTimeout(resolve, 300));

    const enquiries = enquiryService.getEnquiries();
    const index = enquiries.findIndex(e => e.id === id);

    if (index !== -1) {
      enquiries[index].status = status;
      localStorage.setItem(STORAGE_KEY, JSON.stringify(enquiries));
    }
  },

  // Delete enquiry (admin function)
  deleteEnquiry: async (id: string): Promise<void> => {
    await new Promise(resolve => setTimeout(resolve, 300));

    const enquiries = enquiryService.getEnquiries();
    const filtered = enquiries.filter(e => e.id !== id);
    localStorage.setItem(STORAGE_KEY, JSON.stringify(filtered));
  }
};
