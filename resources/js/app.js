import Alpine from 'alpinejs';
import offerDetails from './components/offer-details';
import offerForm from './components/offer-form';
import offerList from './components/offer-list';
import toast from './components/toast';

// Rejestrujemy komponenty – w HTML używamy ich przez x-data="offerList" itd.
Alpine.data('offerList', offerList);
Alpine.data('offerDetails', offerDetails);
Alpine.data('offerForm', offerForm);
Alpine.data('toast', toast);

window.Alpine = Alpine;
Alpine.start();
