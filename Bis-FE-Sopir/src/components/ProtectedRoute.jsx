import React from 'react';
import { Navigate } from 'react-router-dom';

const ProtectedRoute = ({ children }) => {
  const token = localStorage.getItem('token');
  const user = localStorage.getItem('user');

  if (!token || !user) {
    // Redirect ke login jika belum login
    return <Navigate to="/login" replace />;
  }

    try {
      const userData = JSON.parse(user);
      // Pastikan user adalah sopir (bisa 'sopir' atau 'supir')
      if (userData.role !== 'sopir' && userData.role !== 'supir') {
        return <Navigate to="/login" replace />;
      }
    } catch (error) {
      // Jika error parsing, redirect ke login
      return <Navigate to="/login" replace />;
    }

  return children;
};

export default ProtectedRoute;
