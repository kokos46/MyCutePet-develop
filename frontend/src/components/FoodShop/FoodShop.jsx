import { useEffect, useState } from "react";
import React from "react";
import useGameStore from "../../store";
import api from "../../api";
import itemApple from "../../assets/foodShop/shop/itemApple.png";
import itemPumpkin from "../../assets/foodShop/shop/itemPumpkin.png";
import itemMeat from "../../assets/foodShop/shop/itemMeat.png";
import itemMotWorking from "../../assets/foodShop/shop/notWorking.png";
import { FoodShopButton } from "./FoodShopButton/FoodShopButton";
import backgroundFoodShop from "../../assets/foodShop/shop/fdsShop.png";
import crystal from "../../assets/foodShop/shop/crystal25px.png";
import footerButtonDefault from "../../assets/foodShop/shop/shop_buttons.png";
import footerButtonActive from "../../assets/foodShop/shop/togled_shop_buttons.png";
import backButton from "../../assets/status_buttons/back_button.png";
import { DonateShop } from "../DonateShop/DonateShop";
import "./style.css";

export function FoodShop({ userProp, setAppState }) {
  const [selectedItem, setSelectedItem] = useState(null);
  const [activeButton, setActiveButton] = useState(null);

  const setCurrentPage = useGameStore(state => state.setCurrentPage);
  const userId = useGameStore((store) => store.user.id);
  const fetchFood = useGameStore((store) => store.fetchFood);
  const setCoins = useGameStore((store) => store.setCoins);

  const shopItems = [
    { id: 1, image: itemApple, name: "Apple", price: 30, requestData: "apple" },
    { id: 2, image: itemPumpkin, name: "Pumpkin", price: 50, requestData: "pumpkin" },
    { id: 3, image: itemMeat, name: "Meat", price: 70, requestData: "steak" },
    { id: 4, image: itemMotWorking, name: "NotWorking" },
    { id: 5, image: itemMotWorking, name: "NotWorking" },
    { id: 6, image: itemMotWorking, name: "NotWorking" }
  ];

  const handleItemClick = async (itemId) => {
    setSelectedItem(itemId);
    try {
      const response = await api.post("/food/", {
        food_id: itemId,
        user_id: userId
      });
      console.log(response);
      await fetchFood(userId);

      setCoins(response.data.remaining_coins);
    } catch (error) {
      console.error("Ошибка при покупке:", error);
    }
  };

  const handleBackButtonClick = () => {
    setCurrentPage(1);
  };

  const handlePanelButtonClick = (buttonId) => {
    setActiveButton(buttonId === activeButton ? null : buttonId);
  };

  const leftColumnItems = shopItems.slice(0, 3);
  const rightColumnItems = shopItems.slice(3);

  return (
      <div className="shopContainer">
        {activeButton === 1 ? (
            <DonateShop setAppState={setAppState} />
        ) : (
            <div
                className="foodShopContainer"
                style={{ backgroundImage: `url(${backgroundFoodShop})` }}
            >
              <div className="twoColumnsLayout">
                <div className="shopColumn">
                  {leftColumnItems.map((item) => (
                      <div key={item.id} className="shopItemWrapper">
                        <img
                            src={item.image}
                            alt={item.name}
                            className={`shopItem ${selectedItem === item.id ? "selected" : ""}`}
                            onClick={() => handleItemClick(item.id)}
                        />
                        {item.price && (
                            <span className="itemPrice">
                      {item.price}
                              <img src={crystal} alt="" className="crystalIcon" />
                    </span>
                        )}
                        <FoodShopButton
                            item={item}
                            isSelected={selectedItem === item.id}
                            onClick={() => handleItemClick(item.id)}
                        />
                      </div>
                  ))}
                </div>
                <div className="shopColumn">
                  {rightColumnItems.map((item) => (
                      <div key={item.id} className="shopItemWrapper">
                        <img
                            src={item.image}
                            alt={item.name}
                            className={`shopItem ${selectedItem === item.id ? "selected" : ""}`}
                            onClick={() => handleItemClick(item.id)}
                        />
                        <FoodShopButton
                            item={item}
                            isSelected={selectedItem === item.id}
                            onClick={() => handleItemClick(item.id)}
                        />
                      </div>
                  ))}
                </div>
              </div>

              <div className="foodShopBackButton">
                <img
                    className="donate"
                    src={backButton}
                    alt="backButton"
                    onClick={handleBackButtonClick}
                />
              </div>
            </div>
        )}

        <div className="footerPanel">
          <div className="panelButtons">
            <button
                className={`panelButton ${activeButton === 1 ? "active" : ""}`}
                onClick={() => handlePanelButtonClick(1)}
            >
              <img
                  src={activeButton === 1 ? footerButtonActive : footerButtonDefault}
                  alt="Donate"
              />
              <span className="buttonLabel">DONATE SHOP</span>
            </button>

            <button
                className={`panelButton ${activeButton === 2 ? "active" : ""}`}
                onClick={() => handlePanelButtonClick(2)}
            >
              <img
                  src={activeButton === 2 ? footerButtonActive : footerButtonDefault}
                  alt="Food"
              />
              <span className="buttonLabel">CAT SHOP</span>
            </button>
          </div>
        </div>
      </div>
  );
}
