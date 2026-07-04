import shopItemImageBackground from "../../../assets/shop/shop_item.png";
import crystalImg from "../../../assets/misc/crystal.png";
import textBackgroundImg from "../../../assets/shop/shop_button.png";
import './style.css'
import React from "react";

export function DonateShopButtonReversed({price}){
    function Clicked(){
        console.log("Clicked");
    }
    return (
        <div className="donateButtonContainerReversed">
            <div className="cost">
                <img className="costBackground" src={textBackgroundImg} alt=""/>
                <p className="costText">{price}</p>
            </div>
            <div onClick={Clicked} className="itemImage">
                <img className="shopItemBackground" src={shopItemImageBackground} alt="shopBackground"/>
                <img className="shopItem" src={crystalImg} alt="sdfsdff"/>
            </div>
        </div>
    );
}