import {create} from 'zustand';
import api from './api';
import firePetSkin from "./assets/pets/fireSkin.gif"
import lovePetSkin from "./assets/pets/loveSkin.gif"
import purplePetSkin from "./assets/pets/purple.gif"
import forestPetSkin from "./assets/pets/letadlaGif.gif"
import icePetSkin from "./assets/pets/ice.gif"
import bonemasterPetSkin from "./assets/pets/bonemasterSkin.gif"

const useGameStore = create((set, get) => ({
    currentPage: 1,

    user: null,
    pet: null,
    userFood: null,
    foodCount: null,
    isLoaded: false,
    petSkins: {
        "fire": firePetSkin,
        "love": lovePetSkin,
        "purple": purplePetSkin,
        "forest": forestPetSkin,
        "ice": icePetSkin,
        "bonemaster": bonemasterPetSkin,
    },

    setCoins: (coins) => set((state) => ({
        user: {
            ...state.user, // копируем все старые поля пользователя (id, name и т.д.)
            coins: coins   // перезаписываем только поле coins
        }
    })),

    setSleep: (sleepState) => set((state) => ({
        pet: {
            ...state.pet,
            sleep: sleepState,
        }
    })),

    updateRealtimeStats: (incomingData) => {
        console.log('🚀 Zustand получил данные:', incomingData);

        const data = incomingData.payload ?? incomingData;

        set((state) => ({
            user: data.user
                ? { ...state.user, ...data.user }
                : state.user,
            pet: data.pet
                ? { ...state.pet, ...data.pet }
                : state.pet,
        }));
    },

    fetchInitialData: async (userTgId) => {
        try {

            const response = await api.get(`/users/tg/${userTgId}`);
            set({
                user: response.data.user,
                pet: response.data.pet,
                userFood: response.data.food,
                foodCount: response.data.food.length,
                isLoaded: true,
            });
        } catch (error) {
            console.error(error);
            set({isLoaded: false});
        }
    },

    fetchFood : async (userId) => {
        try{
            const response = await api.get(`/food/${userId}`);
            set({
                userFood: response.data,
            });
        } catch (error) {
            console.log(error);
        }
    },

    setCurrentPage: (page) => set({currentPage: page}),
}));

export default useGameStore;
