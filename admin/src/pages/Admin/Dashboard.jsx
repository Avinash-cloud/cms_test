import React from 'react';
import AdminLayout from '../../components/AdminLayout';

export default function Dashboard() {
  return (
    <AdminLayout>
      <h1 className="text-2xl font-bold mb-4">Dashboard</h1>
      <p>Welcome to the admin panel.</p>
    </AdminLayout>
  );
}
