'use strict'

const path = require('path')
const glob = require('glob')
const { nodeResolve } = require('@rollup/plugin-node-resolve')

const entry = glob.sync('./src/js/components/*.js').reduce((error, path) => 
  Object.assign(error, {
    [path.replace(/^.*[\\\/]/, '')]: path // [name]: path
  }
), {});

// const entry = glob.sync("./src/js/components/*.js");

const config = {
  mode: 'development',
  entry: entry,
  output: {
    path: path.resolve(__dirname, '../../js/components/'),
    filename: '[name]'
  }
}

module.exports = config;
