import React from 'react';
import {useEffect} from 'react';
import './App.css';
import './appstyle.css'
import useGameStore from './store.js';

import { FoodShop } from "./components/FoodShop/FoodShop.jsx";
import { FeedWindow } from "./components/FeedWindow/FeedWindow.jsx";
import { CrystalCountShow } from './components/CrystalCountShow/CrystalCountShow.jsx';
import { BottomMenuBar } from './components/BottomMenuBar/BottomMenuBar.jsx';
import {Game} from "./components/Game/Game";
import {SleepRoom} from "./components/SleepRoom/SleepRoom";
import {useRealtime} from "./hooks/useRealtime";

// const tg = window.Telegram.WebApp;

function App() {

    const fetchUserData = useGameStore((store) => store.fetchInitialData);
    const loaded = useGameStore((store) => store.isLoaded);
    const currentPage = useGameStore((store) => store.currentPage);

    useEffect(() => {
        fetchUserData(1234);
    }, [fetchUserData]);

    useRealtime();

    if (!loaded) {
        return <div>Загрузка..</div>
    }

  return (
      <div className="main-container">
          <div className="wrapper">

              <div className="content-area">
                  {(currentPage !== 3 && currentPage !== 4) && <CrystalCountShow/>}
                  {currentPage === 1 && <FeedWindow/>}
                  {currentPage === 2 && <SleepRoom/>}
                  {currentPage === 3 && <Game/>}
                  {currentPage === 4 && <FoodShop/>}
              </div>

              <div className="bottomMenuBarContainer">
                  {(currentPage !== 4 && currentPage !== 3) && <BottomMenuBar/>}
              </div>
          </div>

      </div>
  );
}

export default App;