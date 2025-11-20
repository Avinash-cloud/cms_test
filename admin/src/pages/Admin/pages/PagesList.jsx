import React, { useEffect } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { fetchPages, deletePage } from '../../../features/pages/pagesSlice';
import { Link } from 'react-router-dom';
import AdminLayout from '../../../components/AdminLayout';
import { Trash2, Edit, PlusCircle } from 'lucide-react'; // Importing icons for a modern look

export default function PagesList() {
  const dispatch = useDispatch();
  const { list, status } = useSelector((s) => s.pages); // Added status for loading state

  useEffect(() => {
    dispatch(fetchPages());
  }, [dispatch]);

  const handleDelete = (id) => {
    if (window.confirm('Are you sure you want to delete this page?')) {
      dispatch(deletePage(id));
    }
  };

  return (
    <AdminLayout>
      <div className="bg-white min-h-screen p-8 sm:p-10">
        {/* Header and Add Button */}
        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 pb-4 border-b border-gray-200">
          <h1 className="text-3xl font-bold text-gray-900 mb-4 sm:mb-0">Page Management</h1>
          <Link
            to="/admin/pages/create"
            className="flex items-center space-x-2 px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-200 ease-in-out"
          >
            <PlusCircle size={18} />
            <span>Add New Page</span>
          </Link>
        </div>

        {/* Loading State */}
        {status === 'loading' && (
          <div className="text-center py-10 text-lg text-gray-600">Loading pages...</div>
        )}

        {/* Empty State */}
        {status !== 'loading' && list.length === 0 && (
          <div className="text-center py-10 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
            <p className="text-lg text-gray-500">No pages found.</p>
            <p className="text-sm text-gray-400">Click "Add New Page" to create your first page.</p>
          </div>
        )}

        {/* Pages Table */}
        {list.length > 0 && (
          <div className="overflow-x-auto shadow-xl ring-1 ring-black ring-opacity-5 sm:rounded-lg">
            <table className="min-w-full divide-y divide-gray-200">
              <thead className="bg-gray-50">
                <tr>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  <th className="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody className="bg-white divide-y divide-gray-200">
                {list.map((page, index) => (
                  <tr key={page.id} className={index % 2 === 0 ? 'bg-white hover:bg-gray-50' : 'bg-gray-50 hover:bg-gray-100'}>
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{page.id}</td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {page.title}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {page.slug}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm">
                      <span className={`px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${
                        page.is_published 
                          ? 'bg-green-100 text-green-800' 
                          : 'bg-yellow-100 text-yellow-800'
                      }`}>
                        {page.is_published ? "Published" : "Draft"}
                      </span>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-center">
                      <Link
                        to={`/admin/pages/edit/${page.id}`}
                        className="inline-flex items-center justify-center p-2 text-indigo-600 hover:text-indigo-900 rounded-full hover:bg-indigo-50 transition duration-150"
                        title="Edit Page"
                      >
                        <Edit size={18} />
                      </Link>

                      <button
                        onClick={() => handleDelete(page.id)}
                        className="inline-flex items-center justify-center p-2 text-red-600 hover:text-red-900 rounded-full hover:bg-red-50 transition duration-150 ml-2"
                        title="Delete Page"
                      >
                        <Trash2 size={18} />
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </AdminLayout>
  );
}