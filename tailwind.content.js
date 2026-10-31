const path = require('path')

// Views do pacote para o Tailwind do projeto enxergar as classes usadas nos componentes.
module.exports = [
  path.join(__dirname, 'resources/**/*.blade.php'),
]
