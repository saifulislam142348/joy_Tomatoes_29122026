<script setup>
import { ShieldCheck, Factory, Award, Truck } from 'lucide-vue-next';
import { useStore } from '@/stores/store';
const store = useStore();
</script>

<template>
    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 40px; align-items: center;">
                <div>
                    <span style="display:block;font-size:12.5px;font-weight:700;color:var(--joy-red);margin-bottom:4px;">আমাদের সম্পর্কে</span>
                    <h1 class="section-title" style="margin-bottom: 16px;">
                        {{ store.state.settings.about_title || 'মানসম্মত স্বাদ, বাংলার প্রতিটি রান্নাঘরে।' }}
                    </h1>
                    <p class="muted" style="font-size: 16px; line-height: 1.8; margin-bottom: 20px;">
                        {{ store.state.settings.about_body }}
                    </p>
                    <div class="badge badge-green" style="padding: 8px 14px; font-size: 13.5px;">
                        <ShieldCheck :size="16" /> {{ store.state.settings.bsti_note || 'BSTI অনুমোদিত · BDS: 512' }}
                    </div>
                </div>
                <div>
                    <img src="/images/joy/banner-hot-sauce.jpg" alt="JOY Hot Tomato Sauce" style="border-radius: 16px; border: 1px solid var(--line); box-shadow: var(--shadow-hover);" />
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:48px;">
                <div class="card-panel">
                    <Factory :size="24" style="color: var(--joy-red); margin-bottom: 10px;" />
                    <h3>প্রস্তুতকারক</h3>
                    <p class="muted" style="font-size: 14px;">{{ store.state.settings.manufacturer || 'লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস' }}</p>
                </div>
                <div class="card-panel">
                    <Award :size="24" style="color: var(--joy-red); margin-bottom: 10px;" />
                    <h3>BSTI মান নিয়ন্ত্রণ</h3>
                    <p class="muted" style="font-size: 14px;">নিরাপদ উপাদান ও আধুনিক স্বাস্থ্যসম্মত প্যাকেজিং।</p>
                </div>
                <div class="card-panel">
                    <Truck :size="24" style="color: var(--joy-red); margin-bottom: 10px;" />
                    <h3>খুচরা ও পাইকারি</h3>
                    <p class="muted" style="font-size: 14px;">একক পরিবার থেকে বড় রেস্টুরেন্ট চেইন—সবার জন্য ডেলিভারি।</p>
                </div>
                <div class="card-panel">
                    <ShieldCheck :size="24" style="color: var(--joy-red); margin-bottom: 10px;" />
                    <h3>ঠিকানা</h3>
                    <p class="muted" style="font-size: 14px;">{{ store.state.settings.address || 'চিতাশাল, পাগলা, ফতুল্লা, নারায়ণগঞ্জ' }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
