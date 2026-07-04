import React from "react";

import './style.css'
import useGameStore from "../../store";

// Not Toggled
import foodButton from '../../assets/status_buttons/food_button.png'
import shopButton from '../../assets/status_buttons/shop_button.png'
import sleepButton from '../../assets/status_buttons/sleep_button.png'
import gamesButton from '../../assets/status_buttons/play_button.png'

// Toggled
import foodToggledButton from '../../assets/togled_status_buttons/food_button_togled.png'
import shopToggledButton from '../../assets/togled_status_buttons/shop_button_togled.png'
import sleepToggledButton from '../../assets/togled_status_buttons/sleep_button_togled.png'
import gamesToggledButton from '../../assets/togled_status_buttons/play_button_togled.png'

export function BottomMenuBar(){
    const currentButton = useGameStore((store) => store.currentPage);
    const setCurrentPage = useGameStore((store) => store.setCurrentPage);

    const handleClick = (id) => {
        setCurrentPage(id);
    }

    return (
        <div className="bottomButtonsContainer">
            <img 
                src={currentButton === 1 ? foodToggledButton : foodButton}
                alt="food"
                onClick={() => handleClick(1)}/>
            <img 
                src={currentButton === 2 ? sleepToggledButton : sleepButton}
                alt="sleep" 
                onClick={() => handleClick(2)}/>
            <img 
                src={currentButton === 3 ? gamesToggledButton : gamesButton}
                alt="games" 
                onClick={() => handleClick(3)}/>
            <img 
                src={currentButton === 4 ? shopToggledButton : shopButton}
                alt="shop"  
                onClick={() => handleClick(4)}/>
        </div>
    );
}