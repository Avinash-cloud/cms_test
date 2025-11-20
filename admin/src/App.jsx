import React, { useEffect } from 'react';
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import LoginPage from './pages/LoginPage';
import Dashboard from './pages/Admin/Dashboard';
import PostsList from './pages/Admin/PostsList';
import PostEditor from './pages/Admin/PostEditor';
import PagesList from './pages/Admin/pages/PagesList';
import PageEditor from './pages/Admin/pages/PageEditor';
import MediaManager from './pages/Admin/MediaManager';
import ProtectedRoute from './components/ProtectedRoute';
import { useDispatch } from 'react-redux';
import { fetchMe } from './features/auth/authSlice';


export default function App() {
  const dispatch = useDispatch();

  useEffect(() => {
    dispatch(fetchMe());
  }, [dispatch]);

  return (
    <BrowserRouter>
      <Routes>
        <Route path="/login" element={<LoginPage />} />

        <Route path="/" element={
          <ProtectedRoute>
            <Dashboard />
          </ProtectedRoute>
        } />

        <Route path="/admin" element={
          <ProtectedRoute>
            <Dashboard />
          </ProtectedRoute>
        } />

        <Route path="/admin/blog" element={
          <ProtectedRoute>
            <PostsList />
          </ProtectedRoute>
        } />

        <Route path="/admin/blog/new" element={
          <ProtectedRoute>
            <PostEditor />
          </ProtectedRoute>
        } />

        <Route path="/admin/blog/:id/edit" element={
          <ProtectedRoute>
            <PostEditor />
          </ProtectedRoute>
        } />

        <Route
          path="/admin/pages"
          element={
            <ProtectedRoute>
              <PagesList />
            </ProtectedRoute>
          }
        />

        <Route
          path="/admin/pages/create"
          element={
            <ProtectedRoute>
              <PageEditor />
            </ProtectedRoute>
          }
        />

        <Route
          path="/admin/pages/edit/:id"
          element={
            <ProtectedRoute>
              <PageEditor />
            </ProtectedRoute>
          }
        />

        <Route path="/admin/media" element={
          <ProtectedRoute>
            <MediaManager />
          </ProtectedRoute>
        } />

        <Route path="*" element={<div>Not Found</div>} />
      </Routes>
    </BrowserRouter>
  );
}
