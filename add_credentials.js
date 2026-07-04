const fs = require('fs');
const path = require('path');

const dir = 'C:/Users/welcome/sudarshanraotrust';
const files = fs.readdirSync(dir).filter(f => f.endsWith('.html'));

const credentialsHtml = `
            <div class="footer__credentials" style="margin-top: 15px; margin-bottom: 20px; font-size: 0.9em; opacity: 0.9; line-height: 1.5;">
              <strong style="color: var(--primary);">Registered Public Charitable Trust</strong><br>
              CSR No: CSR00112699 | PAN: ABOTS4126L<br>
              u/s 332(8) & 354(4) of Income Tax Act
            </div>`;

files.forEach(file => {
  const filePath = path.join(dir, file);
  let content = fs.readFileSync(filePath, 'utf8');

  // Check if already injected
  if (content.includes('footer__credentials')) return;

  // Find footer__brand-text and insert credentials after it
  const brandTextRegex = /(<p class="footer__brand-text">.*?<\/p>)/s;
  content = content.replace(brandTextRegex, `$1\n${credentialsHtml}`);

  fs.writeFileSync(filePath, content, 'utf8');
});

console.log('Successfully injected credentials into ' + files.length + ' files.');
