import { createRouter, createWebHistory } from 'vue-router'
// import HomeView from '../views/HomeView.vue'
// import AboutView from "@/views/AboutView.vue";
import Home from "../views/HomeView.vue";
import Order from "@/views/OrderView.vue";
import Check from "@/views/CheckView.vue";
import Result from "@/views/ResultView.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: Home
    },
    {
      path: '/order',
      name: 'order',
      component: Order
    },
    {
      path: '/check',
      name: 'check',
      component: Check
    },
    {
      path: '/result',
      name: 'result',
      component: Result
    }
  ]
})

export default router
