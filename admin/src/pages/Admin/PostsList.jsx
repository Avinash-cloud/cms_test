import React, { useEffect } from 'react';
import AdminLayout from '../../components/AdminLayout';
import { useDispatch, useSelector } from 'react-redux';
import { fetchPosts, togglePublish } from '../../features/posts/postsSlice';
import { Link } from 'react-router-dom';
import { Edit3, PlusCircle, CheckCircle, XCircle } from 'lucide-react'; // Icons for modern design

export default function PostsList() {
  const dispatch = useDispatch();
  // Renamed 'items' to 'list' for consistency, assuming postsSlice uses { items: [] }
  const { items: posts, status } = useSelector(s => s.posts);

  useEffect(() => { 
    dispatch(fetchPosts()); 
  }, [dispatch]);

  const onToggle = async (id) => {
    // Optimistic update would be better, but sticking to re-fetch for simplicity here
    await dispatch(togglePublish(id));
    dispatch(fetchPosts()); 
  };

  return (
    <AdminLayout>
      <div className="bg-white min-h-screen p-8 sm:p-10">
        
        {/* Header and Add Button */}
        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 pb-4 border-b border-gray-200">
          <h1 className="text-3xl font-bold text-gray-900 mb-4 sm:mb-0">Blog Posts</h1>
          <Link 
            to="/admin/posts/new" 
            className="flex items-center space-x-2 px-6 py-2 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-200 ease-in-out"
          >
            <PlusCircle size={18} />
            <span>New Blog Post</span>
          </Link>
        </div>

        {/* Loading State */}
        {status === 'loading' && (
          <div className="text-center py-10 text-lg text-gray-600">Loading posts...</div>
        )}

        {/* Post Card List */}
        {status !== 'loading' && posts.length > 0 ? (
          <div className="space-y-4">
            {posts.map(p => (
              <div 
                key={p.id} 
                className="bg-white p-6 rounded-xl shadow-lg ring-1 ring-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center transition duration-300 hover:shadow-xl hover:ring-indigo-100"
              >
                
                {/* Post Info */}
                <div className="flex-1 min-w-0 mb-3 sm:mb-0">
                  <Link 
                    to={`/admin/posts/${p.id}/edit`} 
                    className="text-xl font-semibold text-gray-800 hover:text-indigo-600 transition truncate block"
                  >
                    {p.title}
                  </Link>
                  <p className="text-sm text-gray-500 mt-1">
                    {p.published_at ? `Published: ${new Date(p.published_at).toLocaleDateString()}` : 'Status: Draft'}
                  </p>
                </div>

                {/* Actions */}
                <div className="flex items-center space-x-4">
                  
                  {/* Status Badge */}
                  <span className={`px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${
                    p.is_published 
                      ? 'bg-green-100 text-green-800' 
                      : 'bg-yellow-100 text-yellow-800'
                  }`}>
                    {p.is_published ? 'LIVE' : 'DRAFT'}
                  </span>

                  {/* Toggle Button */}
                  <button 
                    onClick={() => onToggle(p.id)} 
                    className={`flex items-center space-x-1 px-3 py-1 text-sm font-medium rounded-lg transition duration-150 ${
                      p.is_published 
                        ? 'bg-red-100 text-red-700 hover:bg-red-200' 
                        : 'bg-indigo-100 text-indigo-700 hover:bg-indigo-200'
                    }`}
                  >
                    {p.is_published ? <XCircle size={16} /> : <CheckCircle size={16} />}
                    <span>{p.is_published ? 'Unpublish' : 'Publish'}</span>
                  </button>
                  
                  {/* Edit Link Button */}
                  <Link 
                    to={`/admin/blog/${p.id}/edit`} // Corrected link path to use the ID from the loop
                    className="inline-flex items-center justify-center p-2 text-indigo-600 hover:text-indigo-900 rounded-full hover:bg-indigo-50 transition duration-150"
                    title="Edit Post"
                  >
                    <Edit3 size={18} />
                  </Link>
                </div>
              </div>
            ))}
          </div>
        ) : (
          /* Empty State */
          status !== 'loading' && (
            <div className="text-center py-10 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                <p className="text-lg text-gray-500">No blog posts found.</p>
                <p className="text-sm text-gray-400">Click "New Blog Post" to create your first article.</p>
            </div>
          )
        )}
      </div>
    </AdminLayout>
  );
}