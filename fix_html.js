const fs = require('fs');
const path = require('path');

const dir = 'C:/Users/welcome/sudarshanraotrust';
const files = fs.readdirSync(dir).filter(f => f.endsWith('.html'));

const fontLink = `<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">`;

files.forEach(file => {
  const filePath = path.join(dir, file);
  let content = fs.readFileSync(filePath, 'utf8');

  // Replace mojibake patterns
  content = content.replace(/ðŸ[^\s<"]*/g, ''); 
  content = content.replace(/â€”/g, '&mdash;');
  content = content.replace(/â€“/g, '&ndash;');
  content = content.replace(/â€"/g, '"');
  content = content.replace(/â€™/g, "'");
  content = content.replace(/\?/g, '&mdash;'); 
  content = content.replace(/â•/g, '=');

  // Insert Google Fonts if missing
  if (!content.includes('fonts.googleapis.com/css2')) {
    content = content.replace('<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>', fontLink);
  }

  fs.writeFileSync(filePath, content, 'utf8');
});

console.log('Successfully fixed encoding and fonts for ' + files.length + ' files.');
