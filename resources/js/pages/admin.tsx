import React, { useState, useEffect } from 'react';
import { Trash2, CheckCircle, Clock, Mail, Phone, MessageSquare, Calendar } from 'lucide-react';
import { Card } from '../components/Card';
import { Button } from '../components/Button';
import { enquiryService } from '../services/enquiryService';
import { Enquiry } from '../types';

export const Admin: React.FC = () => {
  const [enquiries, setEnquiries] = useState<Enquiry[]>([]);
  const [filter, setFilter] = useState<'all' | 'new' | 'contacted' | 'resolved'>('all');
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    loadEnquiries();
  }, []);

  const loadEnquiries = () => {
    setIsLoading(true);
    const data = enquiryService.getEnquiries();
    setEnquiries(data.sort((a, b) => new Date(b.createdAt).getTime() - new Date(a.createdAt).getTime()));
    setIsLoading(false);
  };

  const handleStatusUpdate = async (id: string, status: Enquiry['status']) => {
    await enquiryService.updateEnquiryStatus(id, status);
    loadEnquiries();
  };

  const handleDelete = async (id: string) => {
    if (window.confirm('Are you sure you want to delete this enquiry?')) {
      await enquiryService.deleteEnquiry(id);
      loadEnquiries();
    }
  };

  const filteredEnquiries = filter === 'all' 
    ? enquiries 
    : enquiries.filter(e => e.status === filter);

  const stats = {
    total: enquiries.length,
    new: enquiries.filter(e => e.status === 'new').length,
    contacted: enquiries.filter(e => e.status === 'contacted').length,
    resolved: enquiries.filter(e => e.status === 'resolved').length
  };

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <div className="bg-gradient-to-r from-emerald-600 to-blue-600 text-white py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h1 className="text-3xl md:text-4xl font-bold mb-2">Admin Dashboard</h1>
          <p className="text-lg opacity-90">Manage enquiries and track communications</p>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {/* Stats */}
        <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <Card>
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-600 text-sm mb-1">Total Enquiries</p>
                <p className="text-3xl font-bold text-gray-900">{stats.total}</p>
              </div>
              <Mail className="w-10 h-10 text-gray-400" />
            </div>
          </Card>

          <Card className="cursor-pointer hover:shadow-lg transition-shadow" onClick={() => setFilter('new')}>
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-600 text-sm mb-1">New</p>
                <p className="text-3xl font-bold text-orange-600">{stats.new}</p>
              </div>
              <Clock className="w-10 h-10 text-orange-400" />
            </div>
          </Card>

          <Card className="cursor-pointer hover:shadow-lg transition-shadow" onClick={() => setFilter('contacted')}>
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-600 text-sm mb-1">Contacted</p>
                <p className="text-3xl font-bold text-blue-600">{stats.contacted}</p>
              </div>
              <Phone className="w-10 h-10 text-blue-400" />
            </div>
          </Card>

          <Card className="cursor-pointer hover:shadow-lg transition-shadow" onClick={() => setFilter('resolved')}>
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-600 text-sm mb-1">Resolved</p>
                <p className="text-3xl font-bold text-emerald-600">{stats.resolved}</p>
              </div>
              <CheckCircle className="w-10 h-10 text-emerald-400" />
            </div>
          </Card>
        </div>

        {/* Filter Buttons */}
        <div className="mb-6 flex flex-wrap gap-2">
          {['all', 'new', 'contacted', 'resolved'].map((status) => (
            <button
              key={status}
              onClick={() => setFilter(status as typeof filter)}
              className={`px-4 py-2 rounded-lg font-medium transition-colors capitalize ${
                filter === status
                  ? 'bg-emerald-600 text-white'
                  : 'bg-white text-gray-700 hover:bg-gray-100'
              }`}
            >
              {status}
            </button>
          ))}
        </div>

        {/* Enquiries List */}
        <div className="space-y-4">
          {isLoading ? (
            <Card>
              <p className="text-center text-gray-600">Loading enquiries...</p>
            </Card>
          ) : filteredEnquiries.length === 0 ? (
            <Card>
              <p className="text-center text-gray-600">No enquiries found</p>
            </Card>
          ) : (
            filteredEnquiries.map((enquiry) => (
              <Card key={enquiry.id} className="hover:shadow-lg transition-shadow">
                <div className="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                  <div className="flex-1">
                    <div className="flex items-start justify-between mb-4">
                      <div>
                        <div className="flex items-center space-x-3 mb-2">
                          <h3 className="text-xl font-semibold text-gray-900">{enquiry.name}</h3>
                          <StatusBadge status={enquiry.status} />
                        </div>
                        <div className="flex flex-wrap gap-4 text-sm text-gray-600">
                          <div className="flex items-center space-x-1">
                            <Mail className="w-4 h-4" />
                            <span>{enquiry.email}</span>
                          </div>
                          <div className="flex items-center space-x-1">
                            <Phone className="w-4 h-4" />
                            <span>{enquiry.phone}</span>
                          </div>
                          <div className="flex items-center space-x-1">
                            <Calendar className="w-4 h-4" />
                            <span>{new Date(enquiry.createdAt).toLocaleString()}</span>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div className="mb-3">
                      <p className="text-sm font-medium text-gray-700 mb-1">Program of Interest:</p>
                      <p className="text-gray-900">{enquiry.programOfInterest}</p>
                    </div>

                    <div>
                      <p className="text-sm font-medium text-gray-700 mb-1 flex items-center">
                        <MessageSquare className="w-4 h-4 mr-1" />
                        Message:
                      </p>
                      <p className="text-gray-700 bg-gray-50 p-3 rounded-lg">{enquiry.message}</p>
                    </div>
                  </div>

                  <div className="flex lg:flex-col gap-2">
                    {enquiry.status === 'new' && (
                      <Button
                        size="sm"
                        variant="secondary"
                        onClick={() => handleStatusUpdate(enquiry.id, 'contacted')}
                      >
                        Mark Contacted
                      </Button>
                    )}
                    {enquiry.status === 'contacted' && (
                      <Button
                        size="sm"
                        onClick={() => handleStatusUpdate(enquiry.id, 'resolved')}
                      >
                        Mark Resolved
                      </Button>
                    )}
                    {enquiry.status === 'resolved' && (
                      <Button
                        size="sm"
                        variant="outline"
                        onClick={() => handleStatusUpdate(enquiry.id, 'new')}
                      >
                        Reopen
                      </Button>
                    )}
                    <Button
                      size="sm"
                      variant="outline"
                      onClick={() => handleDelete(enquiry.id)}
                      className="border-red-300 text-red-600 hover:bg-red-50"
                    >
                      <Trash2 className="w-4 h-4" />
                    </Button>
                  </div>
                </div>
              </Card>
            ))
          )}
        </div>
      </div>
    </div>
  );
};

const StatusBadge: React.FC<{ status: Enquiry['status'] }> = ({ status }) => {
  const styles = {
    new: 'bg-orange-100 text-orange-700',
    contacted: 'bg-blue-100 text-blue-700',
    resolved: 'bg-emerald-100 text-emerald-700'
  };

  return (
    <span className={`px-3 py-1 rounded-full text-xs font-semibold ${styles[status]}`}>
      {status.charAt(0).toUpperCase() + status.slice(1)}
    </span>
  );
};
