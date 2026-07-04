import shopItemImageBackground from '../../../assets/shop/shop_item.png'
import textBackgroundImg from '../../../assets/shop/shop_button.png'
import './style.css'
import React from "react";

export function GameButton({price, gameIconImg}) {
    function Clicked(){
        console.log("Clicked");
    }
    return (
        <div className="gameButtonContainer">
            <div onClick={Clicked} className="itemImage">
                <img className="gameBackground" src={shopItemImageBackground} alt="gameBackground"/>
                <img className="gameIcon" src={gameIconImg} alt="sdfsdff"/>
            </div>
            <div className="name">
                <img className="nameBackground" src={textBackgroundImg} alt=""/>
                <p className="nameText">{price}</p>
            </div>
        </div>
    );
}