import './bootstrap';
import { initializeConsent } from './consent';

import { initializeAnalytics } from './analytics';

initializeConsent();
initializeAnalytics();
// Livewire supplies Alpine on the inquiry page.
