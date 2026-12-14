import "./bootstrap";

import Alpine from "alpinejs";
import { initializeConsent } from "./consent";

import { initializeAnalytics } from './analytics';

initializeConsent();
initializeAnalytics();
window.Alpine = Alpine;

Alpine.start();
