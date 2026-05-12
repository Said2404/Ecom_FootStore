import './styles.css';
import './dashboard.css';
import { Application } from '@hotwired/stimulus';

// Import controllers automatically
const application = Application.start();
const context = require.context('./controllers', true, /\.js$/);
context.keys().forEach(key => context(key));
application.load(
  context.keys()
    .map(filename => {
      const match = filename.match(/^\.\/(.+)\.js$/);
      return match ? match[1] : null;
    })
    .filter(Boolean)
    .map(controllerName => {
      const parts = controllerName.split('/');
      const controller = parts[parts.length - 1];
      const path = parts.slice(0, -1).join('--') || '';
      return (path ? path + '--' : '') + controller;
    })
);


