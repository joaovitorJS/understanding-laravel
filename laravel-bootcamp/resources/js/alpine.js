import Alpine from 'alpinejs'
import reply from './alpine/reply';

window.Alpine = Alpine

Alpine.data('reply', reply);
Alpine.start()
