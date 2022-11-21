'use strict'

const path = require('path');
const glob = require('glob');
const webpack = require('webpack');

const entry = glob.sync('./src/js/components/*.js').reduce((error, full_path) => 
	Object.assign(error, {
		[path.parse(full_path).name  ]: full_path // [name]: path
	}
), {});

const config = {
	entry: entry,
	output: {
		path: path.resolve(__dirname, '../../js/components/'),
		filename: '[name]'
	},
	externals: {
		$: "jquery",
		jquery: 'jQuery',
		"window.jQuery": "jquery"
	},
	devtool: "source-map",
	plugins: [new webpack.ProvidePlugin({ 
		$: "jquery",
		jquery: 'jQuery',
		"window.jQuery": "jquery"
	})],
}

module.exports = (env, argv) => {
	
	if (argv.mode === 'development') {
		config.output.filename = '[name].js';
	}

	if (argv.mode === 'production') {
		config.output.filename = '[name].min.js';
	}

	return config;
};
