import shopItemImageBackground from "../../../assets/shop/shop_item.png";
import crystalImg from "../../../assets/misc/crystal.png";
import textBackgroundImg from "../../../assets/shop/shop_button.png";
import './style.css'
import React from "react";

export function GameButtonReverse({price, gameIconImg}){
    function Clicked(){
        console.log("Clicked");
    }
    return (
        <div className="gameButtonContainerReversed">
            <div className="name">
                <img className="nameBackground" src={textBackgroundImg} alt=""/>
                <p className="nameText">{price}</p>
            </div>
            <div onClick={Clicked} className="itemImage">
                <img className="gameBackground" src={shopItemImageBackground} alt="shopBackground"/>
                <img className="gameIcon" src={gameIconImg} alt="sdfsdff"/>
            </div>
        </div>
    );
}