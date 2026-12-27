'use strict';
if (window.RafaCharts) {
  window.RafaCharts.monthly('packagePurchaseChart', monthArr, packagePurchaseIncomesArr, { light: '#a87b24', dark: '#c08f35' });
  window.RafaCharts.monthly('userChart', monthArr, totalUsersArr, { light: '#00809a', dark: '#1a9aac' });
}
