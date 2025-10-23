import React from 'react';
import { Helmet } from 'react-helmet-async';

const DynamicTitle = ({ title, description }) => {
  const fullTitle = title ? `${title} - Sistem Tracking Bus` : 'Sistem Tracking Bus';
  const fullDescription = description || 'Sistem Tracking Bus Real-time - Pemantauan Bus Transjakarta';


  return (
    <Helmet>
      <title>{fullTitle}</title>
      <meta name="description" content={fullDescription} />
    </Helmet>
  );
};

export default DynamicTitle;
