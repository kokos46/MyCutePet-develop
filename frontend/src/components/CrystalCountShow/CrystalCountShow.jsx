import React from "react"
import crystalBack from "../../assets/status_buttons/crystal_bar.png"
import crystalBar from "../../assets/status_buttons/crystal_bar2.png"
import crystalImg from "../../assets/misc/crystal.png"
import "./style.css"

import useGameStore from "../../store"

export function CrystalCountShow() {
  const crystalCount = useGameStore((store) => store.user?.coins);

  return (
    <div className="crystalCountContainer">
      <div className="crystalImg">
        <img className="crystalBackground" src={crystalBack} alt=""/>
        <img className="crystalImage" src={crystalImg} alt=""/>
      </div>
      <div className="crystalCount">
        <img className="crystalCountBackground" src={crystalBar} alt=""/>
        <p className="crystalCountText">{crystalCount ?? 0}</p>
      </div>
    </div>
  );
}