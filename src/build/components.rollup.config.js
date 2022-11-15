'use strict'

const path = require('path')
const { nodeResolve } = require('@rollup/plugin-node-resolve')

const config = {
  entry: '../js/components/test-component.js',
  output: {
    path: path.resolve(__dirname, '../../js/components/'),
    filename: 'test-component.js'
  }
}

module.exports = config;
