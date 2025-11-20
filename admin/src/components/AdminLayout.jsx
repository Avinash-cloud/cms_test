import React from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import { logout } from '../features/auth/authSlice';
import { toast } from 'react-toastify';

export default function AdminLayout({ children }) {
  const dispatch = useDispatch();
  const navigate = useNavigate();

  const onLogout = async () => {
    await dispatch(logout());
    toast.info('Logged out');
    navigate('/login');
  };

  return (
    <div className="min-h-screen bg-liner-to-br from-gray-50 to-gray-100">
      <header className="bg-white shadow-md border-b border-gray-200">
        <div className="container mx-auto px-6 py-4">
          <div className="flex items-center justify-between">
            {/* Logo & Navigation */}
            <div className="flex items-center space-x-8">
              <Link 
                to="/admin" 
                className="text-2xl font-bold text-indigo-600 hover:text-indigo-700 transition-colors"
              >
                Admin Panel
              </Link>
              
              <nav className="hidden md:flex items-center space-x-1">
                <Link 
                  to="/admin/blog" 
                  className="px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all font-medium"
                >
                  Blogs
                </Link>
                <Link 
                  to="/admin/pages" 
                  className="px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all font-medium"
                >
                  Pages
                </Link>
                <Link 
                  to="/admin/media" 
                  className="px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all font-medium"
                >
                  Media
                </Link>
              </nav>
            </div>

            {/* Logout Button */}
            <button 
              onClick={onLogout} 
              className="px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition-all border border-red-200 hover:border-red-300"
            >
              Logout
            </button>
          </div>
        </div>
      </header>

      <main className="container mx-auto px-6 py-8">
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          {children}
        </div>
      </main>
    </div>
  );
}