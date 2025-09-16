To Install react follow the step( This in 2nd method):
1. npm init -y
3. npm install @wordpress/scripts --save-dev
4. update your package.json file to match the one you provided
{
    "name": "my-react-plugin",
    "version": "1.0.0",
    "description": "A WordPress plugin with a modern React dashboard.",
    "author": "Your Name",
    "license": "GPL-2.0-or-later",
    "main": "build/index.js",
    "scripts": {
        "packages-update": "wp-scripts packages-update",
        "lint:js": "wp-scripts lint-js",
        "lint:css": "wp-scripts lint-style",
        "format": "wp-scripts format",
        "start": "wp-scripts start --webpack-copy-php",
        "build": "wp-scripts build --webpack-copy-php"
    },
    "devDependencies": {
        "@wordpress/scripts": "^27.9.0"
    },
    "dependencies": {
        "react-router-dom": "^6.20.1"
    }
}
5. Install the new dependencies: npm install
6. npm run start
7. When you are ready to deploy your plugin, run the production build command: npm run build


=======================Additional==========================
--Using the commands provided by @wordpress/scripts like npm run start and npm run build, you do not need to create or manage a webpack.config.js file yourself.

--The @wordpress/scripts package is a wrapper around Webpack, Babel, ESLint, and other tools. It contains a pre-configured, optimized webpack.config.js file internally. When you run npm run build, the script automatically loads this internal configuration, handles all the compilation, and places the final files in your build folder.

--You only need to create a webpack.config.js file if you have a very specific, advanced use case that the default configuration doesn't cover. For all standard React development within a WordPress plugin, the provided scripts are all you need.

webpack.config.js


const { CleanWebpackPlugin } = require('clean-webpack-plugin');
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	plugins: [
		...defaultConfig.plugins,
		new CleanWebpackPlugin(),
	],
};