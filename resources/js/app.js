import Alpine from 'alpinejs';
import registerMachineConfigurator from './configuratie.js';

window.Alpine = Alpine;

registerMachineConfigurator(Alpine);
Alpine.start();
