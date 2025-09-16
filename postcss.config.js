const banner = `
Theme Name: Edilberto Learns Hub
Theme URI: https://github.com/AlejandroArdo/edilberto-learns-hub
Author: Jules for Lovable
Author URI: https://lovable.dev
Description: A custom WordPress theme for the Edilberto Learns Hub website, migrated from a React application.
Version: 1.0.0
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: custom-theme, tailwindcss
Text Domain: edilberto-hub
`;

module.exports = {
  plugins: {
    'postcss-banner': {
      banner: banner,
    },
    tailwindcss: {},
    autoprefixer: {},
  },
}
