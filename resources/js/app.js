import Alpine from 'alpinejs';
import { initTheme } from './theme';
import { commandPalette } from './palette';
import { initCreativeLayer } from './creative';

window.Alpine = Alpine;
window.commandPalette = commandPalette;

initTheme();
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCreativeLayer);
} else {
    initCreativeLayer();
}
