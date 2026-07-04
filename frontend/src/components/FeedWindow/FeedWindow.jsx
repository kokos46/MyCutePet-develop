import { CrystalCountShow } from "../CrystalCountShow/CrystalCountShow.jsx";
import './style.css';
import React, { useState, useEffect } from 'react';
import ScrollBar from './ScrollBar.jsx';
import useGameStore from "../../store.js";
import api from '../../api.js'

// Элементы меню
import backgroundFeedWindow from "../../assets/feed/backfroun(no animations).png"

export function FeedWindow() {
    const [currentIndex, setCurrentIndex] = useState(0);
    const itemsPerPage = 1;

    const petSkins = useGameStore((store) => store.petSkins);
    const foodProp = useGameStore((store) => store.userFood);
    const pet_id = useGameStore((store) => store.pet.id);
    const user_id = useGameStore((store) => store.user.id);
    const fetchFood = useGameStore((store) => store.fetchFood);
    const petSleep = useGameStore((store) => store.pet.sleep);

    const [foodItems] = useState([
        { id: 1, name: 'Яблоко', emoji: '🍎', food_id: 1 },
        { id: 2, name: 'Тыква', emoji: '🎃', food_id: 2 },
        { id: 3, name: 'Стейк', emoji: '🥩', food_id: 3 },
    ]);

    const handleScroll = (direction) => {
        setCurrentIndex(prev => {
            if (direction === 'left' && prev > 0) return prev - 1;
            if (direction === 'right' && prev < foodItems.length - itemsPerPage) return prev + 1;
            return prev;
        });
    };

    const handleFeed = async (item) => {
        await api.post("/pets/feed",
            {
                "pet_id": pet_id,
                "user_id": user_id,
                "food_id": item.food_id
            }
        );

        await fetchFood(user_id);
        console.log(item);
    };

    return (
        <div className="feed-window-container" style={{backgroundImage: `url(${backgroundFeedWindow})`}}>
            <div className="petSprite">
                {!petSleep && <img src={petSkins.bonemaster || null} alt="Питомец"/>}
            </div>

            <div className="food-scroll-section">
                <ScrollBar
                    items={foodItems}
                    currentIndex={currentIndex}
                    itemsPerPage={itemsPerPage}
                    onScroll={handleScroll}
                    onItemSelect={handleFeed}// Кормим при клике на центральный элемент
                    foodProp={foodProp || []}
                />
            </div>
        </div>
    );
}
