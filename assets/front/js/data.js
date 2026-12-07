/* ============================================================
   data.js — كل البيانات ديال الموقع (bmodu washed f blassa wahda)
   هادي "ذاكرة" مؤقتة: حتى لما ما كاينش serveur, الموقع كيخدم.
   ============================================================ */

/* الـ6 parkings اللي جات فالـPDF */
const PARKINGS = [
  { id: 'habib-bourguiba', name: 'Parking Habib Bourguiba', short: 'Habib Bourguiba', address: 'Avenue Habib Bourguiba, Tunis', lat: 36.8008, lng: 10.1815, distance: '350 m', free: 38, total: 120, price: 2.0, status: 'Disponible', covered: true, ev: true, open24: true, guarded: true, color: '#38e8d0' },
  { id: 'lafayette', name: 'Parking Lafayette', short: 'Lafayette', address: 'Rue de Lafayette, Tunis', lat: 36.8095, lng: 10.1810, distance: '1,5 km', free: 12, total: 60, price: 1.5, status: 'Presque complet', covered: true, ev: true, open24: false, guarded: true, color: '#c6f24e' },
  { id: 'centre-urbain', name: 'Parking Centre Urbain', short: 'Centre Urbain', address: 'Centre Urbain Nord, Ariana', lat: 36.8380, lng: 10.1970, distance: '5,2 km', free: 0, total: 150, price: 1.0, status: 'Complet', covered: false, ev: false, open24: true, guarded: true, color: '#ff6b6b' },
  { id: 'berges-du-lac', name: 'Parking Berges du Lac', short: 'Berges du Lac', address: 'Berges du Lac 1, Tunis', lat: 36.8385, lng: 10.2660, distance: '6 km', free: 54, total: 200, price: 2.5, status: 'Disponible', covered: true, ev: true, open24: true, guarded: true, color: '#8b7cff' },
  { id: 'gare-de-tunis', name: 'Parking Gare de Tunis', short: 'Gare de Tunis', address: 'Place de Barcelone, Tunis', lat: 36.7950, lng: 10.1810, distance: '700 m', free: 21, total: 90, price: 1.8, status: 'Presque complet', covered: false, ev: false, open24: true, guarded: false, color: '#ffb84d' },
  { id: 'la-marsa', name: 'Parking La Marsa', short: 'La Marsa', address: 'Avenue Habib Bourguiba, La Marsa', lat: 36.8780, lng: 10.3240, distance: '14 km', free: 77, total: 130, price: 1.2, status: 'Disponible', covered: false, ev: false, open24: true, guarded: true, color: '#4da3ff' },
];

/* خطط الاشتراك — Module Abonnement */
const PLANS = [
  { id: 'mensuel', name: 'Mensuel', price: 120, period: '/ mois', tag: 'Flexible', color: '#38e8d0', perks: ['–20 % sur les réservations', 'Réservation prioritaire', 'Place garantie 24 h', 'Support prioritaire'] },
  { id: 'trimestriel', name: 'Trimestriel', price: 320, period: '/ 3 mois', tag: 'Populaire', color: '#c6f24e', popular: true, perks: ['–25 % sur les réservations', 'Réservation prioritaire', '2 annulations gratuites', 'Accès salon Premium'] },
  { id: 'annuel', name: 'Annuel', price: 990, period: '/ an', tag: 'Meilleur prix', color: '#8b7cff', perks: ['–30 % sur les réservations', 'Réservation prioritaire', 'Services –15 %', 'Facture annuelle groupée'] },
];

/* الخدمات الإضافية — Module Services Complémentaires
   Le catalogue vient de la table service_records (injecté par services.php
   via window.SMARTPARK_SERVICES). Repli statique si aucune donnée serveur. */
const SERVICES = (window.SMARTPARK_SERVICES && window.SMARTPARK_SERVICES.length)
  ? window.SMARTPARK_SERVICES
  : [
    { id: 'lavage', name: 'Lavage véhicule', icon: '✨', price: 12, duration: '30 min', color: '#38e8d0', category: 'Entretien', desc: 'Lavage extérieur et intérieur pendant votre stationnement.' },
    { id: 'maintenance', name: 'Maintenance véhicule', icon: '🔧', price: 25, duration: '1 h', color: '#ffb84d', category: 'Entretien', desc: 'Contrôle rapide : pneus, huile, freins et batterie.' },
    { id: 'recharge', name: 'Borne de recharge', icon: '⚡', price: 8, duration: '45 min', color: '#8b7cff', category: 'Énergie', desc: 'Recharge rapide 22 kW compatible CCS et Type 2.' },
    { id: 'detailing', name: 'Detailing premium', icon: '💎', price: 35, duration: '1 h 30', color: '#c6f24e', category: 'Entretien', desc: 'Nettoyage approfondi, cire et traitement des sièges.' },
  ];

const SLOTS = ['08:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
const DURATIONS = ['1 h', '2 h', '4 h', 'Journée'];

/* حجوزات جاهزة باش نعرضوها فالبداية */
const RESERVATIONS_SEED = [
  { id: 'RS-1042', driver: 'Karim Trabelsi', parking: 'Lafayette', spot: 'B04', date: 'Mar. 17 nov. 2026', slot: '14:00 – 16:00', amount: 3.5, payment: 'Payé', status: 'Confirmée' },
  { id: 'RS-1043', driver: 'Karim Trabelsi', parking: 'Habib Bourguiba', spot: 'A07', date: 'Mar. 17 nov. 2026', slot: '14:30 – 17:30', amount: 6.5, payment: 'À régler', status: 'En attente' },
  { id: 'RS-1031', driver: 'Karim Trabelsi', parking: 'Habib Bourguiba', spot: 'A12', date: 'Lun. 9 nov. 2026', slot: '09:00 – 11:00', amount: 4.5, payment: 'Payé', status: 'Terminée' },
  { id: 'RS-1019', driver: 'Karim Trabelsi', parking: 'Berges du Lac', spot: 'D21', date: 'Mer. 4 nov. 2026', slot: '10:00 – 12:00', amount: 5.5, payment: 'Remboursé', status: 'Annulée' },
];

const SERVICES_SEED = [
  { id: 'SR-201', service: 'Lavage véhicule', date: '14 nov. 2026', spot: 'Lafayette · B04', amount: 12, status: 'Terminé' },
  { id: 'SR-198', service: 'Borne de recharge', date: '9 nov. 2026', spot: 'Habib Bourguiba · A12', amount: 8, status: 'Terminé' },
];

const VEHICLES_SEED = [
  { id: 'V-01', plate: '123 TUN 4567', brand: 'Peugeot 308', type: 'Citadine', ev: false, primary: true },
  { id: 'V-02', plate: '456 TUN 8910', brand: 'Tesla Model 3', type: 'Électrique', ev: true, primary: false },
];

const COMPLAINTS_SEED = [
  { id: 'RC-31', subject: 'Éclairage insuffisant niveau 2', parking: 'Lafayette', date: '16 nov. 2026', status: 'À traiter', priority: 'Haute' },
  { id: 'RC-30', subject: 'Borne de recharge indisponible', parking: 'Berges du Lac', date: '15 nov. 2026', status: 'À traiter', priority: 'Haute' },
  { id: 'RC-28', subject: 'Tarif incorrect affiché', parking: 'La Marsa', date: '10 nov. 2026', status: 'Résolu', priority: 'Basse' },
];

/* ولاية 3 ديال معلومات للـadmin */
const KPI = [
  { label: 'Taux d’occupation', value: '68 %', info: '+4 points par rapport à hier', color: '#38e8d0' },
  { label: 'Réservations aujourd’hui', value: '214', info: '+18 par rapport à hier', color: '#c6f24e' },
  { label: 'Revenus du jour', value: '4 860 DT', info: '+12 % par rapport à hier', color: '#8b7cff' },
  { label: 'Réclamations ouvertes', value: '7', info: '2 à traiter en priorité', color: '#ffb84d' },
];

/* نولّدو الـ40 بلاصة ديال parking (A01 … D10) */
function makeSpots(freeCount) {
  const rows = ['A', 'B', 'C', 'D'];
  const list = [];
  let seed = freeCount || 12;
  rows.forEach(function (row) {
    for (let i = 1; i <= 10; i += 1) {
      seed = (seed * 9301 + 49297) % 233280;
      const rand = seed / 233280;
      list.push({ id: row + String(i).padStart(2, '0'), free: rand > 0.55 });
    }
  });
  return list;
}

/* تحويل رقم للـ DT howa khasso ykoun: 2,500 DT */
function dt(n) {
  return Number(n).toFixed(3).replace('.', ',') + ' DT';
}
