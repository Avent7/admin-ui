// Usado só para gerar dist/admin-ui.css (npm run build).
module.exports = {
  presets: [require('./tailwind.preset.js')],
  content: require('./tailwind.content.js'),
}
