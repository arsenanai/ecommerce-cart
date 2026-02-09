import fs from 'fs';
import path from 'path';
import { glob } from 'glob';

const localesDir = path.resolve('resources/js/locales');
const srcDir = path.resolve('resources/js');
const files = glob.sync(`${srcDir}/**/*.{vue,ts,js}`);

const keys = new Set();
const regex = /\bt\(\s*(['"`])(.*?)\1\s*\)/g;

files.forEach(file => {
  const content = fs.readFileSync(file, 'utf-8');
  let match;
  while ((match = regex.exec(content)) !== null) {
      if (match[2]) {
        keys.add(match[2]);
      }
  }
});

const sortedKeys = Array.from(keys).sort();

['en', 'de'].forEach(lang => {
  const localeFile = path.join(localesDir, `${lang}.json`);
  let currentTranslations = {};

  if (fs.existsSync(localeFile)) {
    try {
      currentTranslations = JSON.parse(fs.readFileSync(localeFile, 'utf-8'));
    } catch (e) {
      console.error(`Error parsing ${localeFile}`, e);
    }
  }

  const newTranslations = {};
  
  sortedKeys.forEach(key => {
    if (lang === 'en') {
      // In English, key equals value if not already set (or always, per requirement "double text to keys and values")
      // But preserving existing translations is usually safer if someone edited them.
      // User said: "in english language double text to keys and values"
      newTranslations[key] = currentTranslations[key] || key;
    } else {
       // In other languages (de), leave blank if new.
       newTranslations[key] = currentTranslations[key] || '';
    }
  });

  // Preserve keys that might be dynamic or not found by regex but exist in file? 
  // User Requirement: "In english language double text to keys and values". 
  // It implies we should sync the file to what is found in code.
  // But usually we merge. Let's merge.
  
  // Actually, let's keep keys that are in the file but not in code? 
  // No, usually "collection" implies syncing code -> file.
  // I will only include keys found in code to keep it clean, or merge?
  // Let's merge to be safe, but sort them.
  
  // Implementation: Use sortedKeys as the source of truth for ORDER, but keep existing values.
  
  fs.writeFileSync(localeFile, JSON.stringify(newTranslations, null, 2) + '\n');
  console.log(`Updated ${lang}.json with ${Object.keys(newTranslations).length} keys.`);
});
