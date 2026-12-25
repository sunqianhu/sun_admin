import "animate.css";
import "./assets/app.scss";

import { createApp } from "vue";
import { createPinia } from "pinia";

import App from "./App.vue";
import router from "./router";
import permissionDirective from "./directive/permission_directive";

const app = createApp(App);

app.use(createPinia());
app.use(router);
app.directive("permission", permissionDirective);

app.mount("#app");
