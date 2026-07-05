const fs = require('fs');
const files = ['index.html', 'about.html', 'menu.html', 'services.html', 'gallery.html', 'contact.html', 'best-caterer-in-garia.html', 'location-template.html'];
files.forEach(f => {
  const c = fs.readFileSync(f, 'utf8');
  const hasFloat = c.includes('id="location-float-wrapper"');
  const hasNavLoc = c.includes('Locations ▾') || c.includes('dropdown-menu');
  console.log(`${f} | float component: ${hasFloat} | nav dropdown removed: ${!hasNavLoc}`);
});
