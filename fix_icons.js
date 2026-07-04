const fs = require('fs');
const path = require('path');

const dir = 'C:/Users/welcome/sudarshanraotrust';
const files = fs.readdirSync(dir).filter(f => f.endsWith('.html'));

const getIcon = (title) => {
  if (title.includes('Empowerment')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h8a4 4 0 0 0 4-4V3"/><path d="M21 21v-2a4 4 0 0 0-4-4"/></svg>`; // custom
  if (title.includes('Sustainability')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`;
  if (title.includes('Inclusivity') || title.includes('Community') || title.includes('Youth')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`;
  if (title.includes('Education') || title.includes('Skill')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>`;
  if (title.includes('Healthcare') || title.includes('Medical')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>`;
  if (title.includes('Food')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>`;
  if (title.includes('Emergency') || title.includes('Relief')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`;
  if (title.includes('Child')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>`;
  if (title.includes('Senior')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`;
  if (title.includes('Compassion') || title.includes('Care')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`;
  if (title.includes('Integrity')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`;
  if (title.includes('Excellence')) return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`;
  
  return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>`; // default
};

files.forEach(file => {
  const filePath = path.join(dir, file);
  let content = fs.readFileSync(filePath, 'utf8');

  // Fix all remaining garbled text patterns
  content = content.replace(/â†’/g, '&rarr;');
  content = content.replace(/â†/g, '&larr;');
  content = content.replace(/â€ /g, '+'); // e.g., 50+ or 50â€ 
  content = content.replace(/â€"/g, '"');
  content = content.replace(/â€™/g, "'");
  content = content.replace(/â€“/g, '&ndash;');
  content = content.replace(/AA_A,A\?/g, ''); // Fix that specific one
  content = content.replace(/â[^\s<]*/g, ''); // Any other stray `â`

  // Fix icons: find title and inject SVG
  const iconRegex = /(<div class="[^"]*icon[^"]*" aria-hidden="true">).*?(<\/div>\s*<h3 class="[^"]*title">)(.*?)(<\/h3>)/gs;
  content = content.replace(iconRegex, (match, openDiv, closeDivAndTitleStart, title, closeTitle) => {
    return openDiv + getIcon(title) + closeDivAndTitleStart + title + closeTitle;
  });

  fs.writeFileSync(filePath, content, 'utf8');
});

console.log('Successfully injected icons and cleaned remaining characters for ' + files.length + ' files.');
