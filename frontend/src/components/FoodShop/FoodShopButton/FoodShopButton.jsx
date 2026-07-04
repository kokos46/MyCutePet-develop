import React from 'react';
export const FoodShopButton = ({ onClick, isSelected }) => {
    return (
      <button
        className={`foodShopButton ${isSelected ? 'active' : ''}`}
        onClick={onClick}
        
        
      >
        {isSelected}
      </button>
    );
  };
//werwer