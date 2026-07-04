import React from 'react';
import './style.css';

const ScrollBar = ({ 
  items, 
  currentIndex, 
  itemsPerPage, 
  onScroll,
  onItemSelect, // Новый пропс для передачи выбранного элемента
    foodProp
}) => {
  const visibleItems = items.slice(currentIndex, currentIndex + itemsPerPage);
  const canScrollLeft = currentIndex > 0;
  const canScrollRight = currentIndex < items.length - itemsPerPage;

  // Определяем индекс центрального элемента
  const centerIndex = Math.floor(itemsPerPage / 2);

  return (
    <div className="scroll-container">
      <button
        className="scroll-arrow"
        onClick={() => onScroll('left')}
        disabled={!canScrollLeft}
      >
        ◀
      </button>
      
      <div className="items-wrapper">
        {visibleItems.map((item, index) => {
          const isCenter = index === centerIndex;
          
          // Ищем запись в массиве еды пользователя, где food_id совпадает с id предмета в меню
          const userFoodItem = foodProp?.find(f => f.food_id === item.id);
          const count = userFoodItem ? userFoodItem.quantity : 0;

          return (
            <div 
              key={item.id} 
              className={`food-card ${isCenter ? 'active' : ''}`}
              onClick={() => {
                if(isCenter && count > 0) onItemSelect(item);
              }}
            >
              <div className="food-emoji">{item.emoji}</div>
              {/* Отображаем количество */}
              <p>{count}</p>
              {isCenter && <div className="food-name">{item.name}</div>}
            </div>
          )
        })}
      </div>

      <button
        className="scroll-arrow"
        onClick={() => onScroll('right')}
        disabled={!canScrollRight}
      >
        ▶
      </button>
    </div>
  );
};

export default ScrollBar;