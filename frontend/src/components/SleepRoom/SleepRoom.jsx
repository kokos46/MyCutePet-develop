import backgroundSleepRoom from "../../assets/backgrounds/sleepRoom.png";

import sleepPet from "../../assets/pets/letadlaSpit.png";
import "./style.css";
import React from "react";
import useGameStore from "../../store";
import api from "../../api";

export function SleepRoom() {
    const userId = useGameStore((store) => store.user.id);
    const petId = useGameStore((store) => store.pet.id);
    const petSleep = useGameStore((store) => store.pet.sleep);
    const setSleep = useGameStore((store) => store.setSleep);
    const skin = useGameStore((store) => store.petSkins.bonemaster);

    const handleWakeUp = async () => {
        try {
            await api.get(`/pets/wakeup/${userId}/${petId}`);
            setSleep(false);
        } catch (error) {
            console.error("Ошибка при пробуждении питомца:", error.response?.data || error.message);
        }
    };

    const handleSleep = async () => {
        try{
            await api.get(`/pets/sleep/${userId}/${petId}`);
            setSleep(true);
        } catch (error) {
            console.error(error);
        }
    }

    return (
        <div
            className="SleepRoomContainer"
            style={{ backgroundImage: `url(${backgroundSleepRoom})`}}
        >
            <div className="sleepingPet">
                {petSleep && <img src={sleepPet} alt="спящий питомец"/>}
            </div>

            <div className="notSleepingPet">
                {!petSleep && <img src={skin} alt="petskin"/>}
            </div>

            {/* Невидимая кнопка */}
            <button
                onClick={petSleep ? handleWakeUp : handleSleep}
                style={{
                    position: "absolute",
                    top: "50%",
                    left: "50%",
                    transform: "translate(-50%, -50%)",
                    width: "100px",
                    height: "100px",
                    opacity: 0,
                    cursor: "pointer",
                    zIndex: 10,
                }}
                aria-label="Разбудить питомца"
            />
        </div>
    );
}
