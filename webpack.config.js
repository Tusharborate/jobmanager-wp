const defaultConfig = require("@wordpress/scripts/config/webpack.config");

module.exports = {
  ...defaultConfig,
  entry: {
    index: "./src/index.js", // Admin App
    frontend: "./src/frontend.js", // Public App
  },
};
