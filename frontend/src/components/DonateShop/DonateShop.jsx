import './style.css'
import useGameStore from "../../store";
import React from "react";
import backButton from '../../assets/status_buttons/back_button.png'
import {DonateShopButton} from "./DonateShopButton/DonateShopButton";
import {DonateShopButtonReversed} from "./DonateShopButtonReversed/DonateShopButtonReversed";

export function DonateShop({setAppState}) {

    const setCurrentPage = useGameStore(state => state.setCurrentPage);
    const handleBackButtonClick = () => {
        setCurrentPage(1);
    };
    return (
        <div className="donateShopContainer">
            <div className="buttonsDonateShop">
                <DonateShopButton price="10$"/>
                <DonateShopButtonReversed price="1000$"/>
                <DonateShopButton price="10000$"/>
            </div>
            <div className="donateShopBackButton">
                <img className="donate" src={backButton} alt="backButton" onClick={handleBackButtonClick}/>
            </div>
        </div>
    );
}