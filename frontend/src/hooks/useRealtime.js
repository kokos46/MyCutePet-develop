import { useEffect } from 'react';
import useGameStore from '../store';

export const useRealtime = () => {
    const userId = useGameStore((state) => state.user?.id);
    const updateRealtimeStats = useGameStore((state) => state.updateRealtimeStats);

    useEffect(() => {
        if (!userId || !window.Echo) return;

        console.log('🔌 Подписка на private-user.' + userId);

        const channel = window.Echo.channel(`user.${userId}`);

        channel.listen('.stats.updated', (e) => {
            console.log('📡 stats.updated', e);
            updateRealtimeStats(e);
        });

        return () => {
            console.log('❌ Отписка user.' + userId);
            window.Echo.leave(`user.${userId}`);
        };
    }, [userId]);
};
