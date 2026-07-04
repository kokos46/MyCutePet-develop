import './style.css'
import React from "react";

import toggleShopButtonImg from "../../assets/shop/shop_buttons.png";
import {GameButton} from "./GameButton/GameButton";
import {GameButtonReverse} from "./GameButtonReverse/GameButtonReverse";
import backButton from "../../assets/shop/basckgr_shop_buttons.png";
import gameIconImg from "../../assets/foodShop/shop/notWorking.png";
import gayBackground from "../../assets/game/background_games.png"
import useGameStore from "../../store";

export function Game({appState, setAppState}) {

    const setCurrentPage = useGameStore(state => state.setCurrentPage);
    const handleBackButtonClick = () => {
      setCurrentPage(1);
    }
    return (
        <div className="gameContainer" style={{backgroundImage: `url(${gayBackground})`}}>
            <div className="gameStateContainer">
            <GameButton price="На данный момент не доступно" gameIconImg={gameIconImg}/>
            <GameButtonReverse price="На данный момент не доступно" gameIconImg={gameIconImg}/>
            <GameButton price="На данный момент не доступно" gameIconImg={gameIconImg}/>
            </div>
            <div className="togglegameButtons">
                <img src={backButton} alt="" />
                <div className="gameButton"  onClick={handleBackButtonClick}>
                    <img src={toggleShopButtonImg} alt=""/>
                    <p className="gameBackText">Назад</p>
                </div>
            </div>
        </div>
    );
}
