const Encore = require('@symfony/webpack-encore');
const path = require('path');

// Manually configure the runtime environment if not already configured yet by the "encore" command.
if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureEnvironment('development');
}

Encore
    .setOutputPath(path.resolve(__dirname, 'public/build'))
    .setPublicPath('/build')
    .addEntry('app', './assets/app.js')
    .addEntry('cart', './assets/cart.css')
    .enableSingleRuntimeChunk()
;

module.exports = Encore.getWebpackConfig();
