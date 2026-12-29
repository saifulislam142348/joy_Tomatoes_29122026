import { reactive } from 'vue';
import api from '@/services/api';

const state = reactive({
    loaded: false,
    loading: false,
    settings: {},
    banners: [],
    categories: [],
    products: [],
    videos: [],
    coupons: [],
    blogs: [],
    paymentMethods: [],
    offerModalOpen: false,
    activeVideo: null,
});

export function useStore() {
    async function loadBootstrap(force = false) {
        if (state.loaded && !force) return;
        state.loading = true;
        try {
            const { data } = await api.get('/store/bootstrap');
            state.settings = data.settings || {};
            state.banners = data.banners || [];
            state.categories = data.categories || [];
            state.products = data.products || [];
            state.videos = data.videos || [];
            state.coupons = data.coupons || [];
            state.blogs = data.blogs || [];
            state.paymentMethods = data.payment_methods || [];
            state.loaded = true;
        } finally {
            state.loading = false;
        }
    }

    function openOffers() {
        state.offerModalOpen = true;
    }

    function closeOffers() {
        state.offerModalOpen = false;
    }

    function openVideo(video) {
        state.activeVideo = video;
    }

    function closeVideo() {
        state.activeVideo = null;
    }

    function formatPrice(value) {
        const num = Number(value || 0);
        return '৳' + num.toLocaleString('en-US', {
            minimumFractionDigits: Number.isInteger(num) ? 0 : 2,
            maximumFractionDigits: 2,
        });
    }

    return {
        state,
        loadBootstrap,
        openOffers,
        closeOffers,
        openVideo,
        closeVideo,
        formatPrice,
    };
}
